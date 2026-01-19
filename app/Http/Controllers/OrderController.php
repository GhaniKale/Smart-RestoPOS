<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\SettingService;

class OrderController extends Controller
{
    public function receipt(string $orderNo, SettingService $settingService)
    {
        $order = Order::where('order_no', $orderNo)->with(['items.product', 'payments'])->firstOrFail();

        $store = [
            'name' => $settingService->get('store_name', 'Smart RestoPOS'),
            'address' => $settingService->get('store_address', ''),
            'phone' => $settingService->get('store_phone', ''),
        ];

        $payment = $order->payments->sortByDesc('created_at')->first();
        $paidAmount = $payment?->amount ?? $order->grand_total;
        $change = max(0, $paidAmount - $order->grand_total);

        return view('orders.receipt', compact('order', 'store', 'payment', 'paidAmount', 'change'));
    }
}
