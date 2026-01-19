<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Http\Requests\MarkPaidRequest;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Services\CheckoutService;
use Illuminate\Http\Request;

class PosController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();

        return view('pos.index', compact('categories', 'products'));
    }

    public function store(Request $request, CheckoutService $checkoutService)
    {
        $data = $request->validate([
            'cart' => ['required', 'array'],
            'cart.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'cart.*.qty' => ['required', 'integer', 'min:1'],
            'customer_name' => ['nullable', 'string', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'order_type' => ['required', 'in:dinein,takeaway'],
            'table_no' => ['nullable', 'string', 'max:50'],
            'payment_method' => ['required', 'in:CASH,TRANSFER'],
        ]);

        $order = $checkoutService->createOrderFromCart($data['cart'], [
            'customer_name' => $data['customer_name'] ?? null,
            'customer_phone' => $data['customer_phone'] ?? null,
            'order_type' => $data['order_type'],
            'table_no' => $data['table_no'] ?? null,
            'order_status' => 'SENT_TO_KITCHEN',
            'payment_method' => $data['payment_method'],
            'payment_status' => 'UNPAID',
        ]);

        return response()->json([
            'order_no' => $order->order_no,
            'order_id' => $order->id,
        ]);
    }

    public function markPaid(MarkPaidRequest $request, Order $order, CheckoutService $checkoutService)
    {
        $checkoutService->markPaidCash($order, (float) $request->input('amount'), $request->user()?->id);

        return redirect()->route('orders.receipt', $order->order_no)->with('success', 'Order marked as paid.');
    }
}
