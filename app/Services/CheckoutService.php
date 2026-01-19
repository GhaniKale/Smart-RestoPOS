<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\LoyaltyTransaction;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentRecord;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutService
{
    public function __construct(private SettingService $settingService)
    {
    }

    public function createOrderFromCart(array $cart, array $payload): Order
    {
        $items = collect($cart)->filter(function ($item) {
            return isset($item['product_id'], $item['qty']) && (int) $item['qty'] > 0;
        });

        if ($items->isEmpty()) {
            throw new \InvalidArgumentException('Cart is empty.');
        }

        $productIds = $items->pluck('product_id')->all();
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        $subtotal = 0;
        $orderItems = [];

        foreach ($items as $item) {
            $product = $products->get($item['product_id']);
            if (!$product || !$product->is_active) {
                continue;
            }

            $qty = (int) $item['qty'];
            $lineTotal = $product->price * $qty;
            $subtotal += $lineTotal;

            $orderItems[] = [
                'product_id' => $product->id,
                'qty' => $qty,
                'price' => $product->price,
                'cost' => $product->cost,
                'line_total' => $lineTotal,
                'notes' => Arr::get($item, 'notes'),
            ];
        }

        if (empty($orderItems)) {
            throw new \InvalidArgumentException('No valid items in cart.');
        }

        $discount = 0;
        $taxEnabled = $this->settingService->getBool('tax_enabled', true);
        $taxRate = $this->settingService->getFloat('tax_rate_percent', 10.0);
        $tax = $taxEnabled ? round(($subtotal - $discount) * ($taxRate / 100), 2) : 0;
        $grandTotal = $subtotal - $discount + $tax;

        $customer = null;
        $customerName = Arr::get($payload, 'customer_name');
        $customerPhone = Arr::get($payload, 'customer_phone');

        if ($customerName || $customerPhone) {
            $customer = Customer::firstOrCreate(
                ['phone' => $customerPhone],
                ['name' => $customerName, 'email' => Arr::get($payload, 'customer_email')]
            );
        }

        $orderNo = 'ORD-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4));

        return DB::transaction(function () use ($payload, $orderItems, $subtotal, $discount, $tax, $grandTotal, $customer, $orderNo) {
            $order = Order::create([
                'order_no' => $orderNo,
                'order_type' => Arr::get($payload, 'order_type', 'dinein'),
                'table_no' => Arr::get($payload, 'table_no'),
                'customer_id' => $customer?->id,
                'customer_name' => Arr::get($payload, 'customer_name'),
                'customer_phone' => Arr::get($payload, 'customer_phone'),
                'order_status' => Arr::get($payload, 'order_status', 'SENT_TO_KITCHEN'),
                'payment_status' => Arr::get($payload, 'payment_status', 'UNPAID'),
                'payment_method' => Arr::get($payload, 'payment_method'),
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'grand_total' => $grandTotal,
                'midtrans_order_id' => $orderNo,
            ]);

            foreach ($orderItems as $item) {
                $item['order_id'] = $order->id;
                OrderItem::create($item);
            }

            return $order;
        });
    }

    public function markPaidCash(Order $order, float $amount, ?int $staffId = null): Order
    {
        if ($order->payment_status === 'PAID') {
            return $order->fresh();
        }

        $order->update([
            'payment_status' => 'PAID',
            'payment_method' => 'CASH',
            'paid_at' => now(),
            'order_status' => 'PAID',
        ]);

        PaymentRecord::create([
            'order_id' => $order->id,
            'provider' => 'cash',
            'method' => 'cash',
            'amount' => $amount,
            'status' => 'PAID',
            'provider_ref' => $staffId ? 'staff-' . $staffId : null,
        ]);

        $this->processPaidOrder($order);

        return $order->fresh();
    }

    public function processPaidOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $locked = Order::where('id', $order->id)->lockForUpdate()->first();

            if (!$locked || $locked->paid_processed_at) {
                return;
            }

            foreach ($locked->items()->with('product')->get() as $item) {
                $product = $item->product;

                if (!$product || !$product->stock_tracked) {
                    continue;
                }

                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'OUT',
                    'qty' => $item->qty,
                    'ref_type' => 'order',
                    'ref_id' => $locked->id,
                    'notes' => 'Auto from paid order',
                ]);

                $product->decrement('stock', $item->qty);
            }

            $pointsEnabled = $this->settingService->getBool('points_enabled', true);
            $pointsPerRp = $this->settingService->getInt('points_per_rp', 10000);

            if ($pointsEnabled && $locked->customer_id && $pointsPerRp > 0) {
                $points = (int) floor($locked->grand_total / $pointsPerRp);

                if ($points > 0) {
                    $exists = LoyaltyTransaction::where('customer_id', $locked->customer_id)
                        ->where('order_id', $locked->id)
                        ->where('type', 'EARN')
                        ->exists();

                    if (!$exists) {
                        LoyaltyTransaction::create([
                            'customer_id' => $locked->customer_id,
                            'order_id' => $locked->id,
                            'type' => 'EARN',
                            'points' => $points,
                            'notes' => 'Points from order ' . $locked->order_no,
                        ]);

                        Customer::where('id', $locked->customer_id)->increment('points_balance', $points);
                    }
                }
            }

            $locked->update([
                'paid_processed_at' => now(),
                'order_status' => 'PAID',
            ]);
        });
    }
}
