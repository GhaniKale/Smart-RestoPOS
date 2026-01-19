<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PaymentRecord;
use Illuminate\Support\Facades\Log;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;

class MidtransService
{
    public function __construct(private CheckoutService $checkoutService)
    {
    }

    public function createSnap(Order $order): string
    {
        $this->configure();

        $items = $order->items()->with('product')->get()->map(function ($item) {
            return [
                'id' => $item->product_id,
                'price' => (int) $item->price,
                'quantity' => (int) $item->qty,
                'name' => $item->product?->name ?? 'Item',
            ];
        })->all();

        $payload = [
            'transaction_details' => [
                'order_id' => $order->midtrans_order_id ?? $order->order_no,
                'gross_amount' => (int) $order->grand_total,
            ],
            'customer_details' => [
                'first_name' => $order->customer_name ?? 'Customer',
                'phone' => $order->customer_phone,
            ],
            'item_details' => $items,
        ];

        $snapToken = Snap::getSnapToken($payload);

        $order->update([
            'snap_token' => $snapToken,
            'payment_status' => 'PENDING',
            'payment_method' => 'MIDTRANS',
        ]);

        return $snapToken;
    }

    public function verifySignature(array $payload): bool
    {
        if (!isset($payload['order_id'], $payload['status_code'], $payload['gross_amount'], $payload['signature_key'])) {
            return false;
        }

        $serverKey = config('midtrans.server_key');
        $raw = $payload['order_id'] . $payload['status_code'] . $payload['gross_amount'] . $serverKey;
        $signature = hash('sha512', $raw);

        return hash_equals($signature, $payload['signature_key']);
    }

    public function handleWebhook(array $payload): void
    {
        if (!$this->verifySignature($payload)) {
            Log::warning('Midtrans signature verification failed.', $payload);
            return;
        }

        $orderId = $payload['order_id'] ?? null;
        if (!$orderId) {
            return;
        }

        $order = Order::where('midtrans_order_id', $orderId)->first();
        if (!$order) {
            $order = Order::where('order_no', $orderId)->first();
        }

        if (!$order) {
            Log::warning('Midtrans order not found.', ['order_id' => $orderId]);
            return;
        }

        $transactionStatus = $payload['transaction_status'] ?? null;
        $paymentType = $payload['payment_type'] ?? null;
        $transactionId = $payload['transaction_id'] ?? null;

        $order->update([
            'midtrans_transaction_id' => $transactionId,
            'midtrans_status' => $transactionStatus,
        ]);

        PaymentRecord::updateOrCreate(
            [
                'order_id' => $order->id,
                'provider' => 'midtrans',
                'provider_ref' => $transactionId ?? $order->order_no,
            ],
            [
                'method' => $paymentType,
                'amount' => (float) ($payload['gross_amount'] ?? 0),
                'status' => $transactionStatus ?? 'unknown',
                'raw_payload' => $payload,
            ]
        );

        if (in_array($transactionStatus, ['settlement', 'capture'], true)) {
            $order->update([
                'payment_status' => 'PAID',
                'payment_method' => 'MIDTRANS',
                'paid_at' => now(),
            ]);

            $this->checkoutService->processPaidOrder($order);

            return;
        }

        if ($transactionStatus === 'pending') {
            $order->update(['payment_status' => 'PENDING']);
            return;
        }

        if (in_array($transactionStatus, ['cancel', 'expire', 'deny'], true)) {
            $order->update(['payment_status' => 'FAILED']);
        }
    }

    private function configure(): void
    {
        MidtransConfig::$serverKey = config('midtrans.server_key');
        MidtransConfig::$clientKey = config('midtrans.client_key');
        MidtransConfig::$isProduction = (bool) config('midtrans.is_production');
        MidtransConfig::$isSanitized = true;
        MidtransConfig::$is3ds = true;
    }
}
