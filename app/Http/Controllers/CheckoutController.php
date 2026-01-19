<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Services\CheckoutService;

class CheckoutController extends Controller
{
    public function store(CheckoutRequest $request, CheckoutService $checkoutService)
    {
        $data = $request->validated();
        $cart = $data['cart'];
        if (is_string($cart)) {
            $cart = json_decode($cart, true) ?: [];
        }

        validator(['cart' => $cart], [
            'cart' => ['required', 'array'],
            'cart.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'cart.*.qty' => ['required', 'integer', 'min:1'],
        ])->validate();

        $order = $checkoutService->createOrderFromCart($cart, [
            'customer_name' => $data['customer_name'] ?? null,
            'customer_phone' => $data['customer_phone'] ?? null,
            'order_type' => $data['order_type'],
            'table_no' => $data['table_no'] ?? null,
            'order_status' => 'SENT_TO_KITCHEN',
            'payment_method' => 'MIDTRANS',
            'payment_status' => 'UNPAID',
        ]);

        return redirect()->route('orders.pay', $order->order_no);
    }

    public function pay(string $orderNo)
    {
        $order = Order::where('order_no', $orderNo)->with('items.product')->firstOrFail();

        return view('public.pay', compact('order'));
    }

    public function status(string $orderNo)
    {
        $order = Order::where('order_no', $orderNo)->firstOrFail();

        return view('public.payment-status', compact('order'));
    }
}
