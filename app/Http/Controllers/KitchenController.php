<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class KitchenController extends Controller
{
    public function index()
    {
        $orders = Order::whereIn('order_status', ['SENT_TO_KITCHEN', 'READY'])
            ->with('items.product')
            ->orderBy('created_at')
            ->get();

        return view('kitchen.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'order_status' => ['required', 'in:READY,SERVED'],
        ]);

        $order->update(['order_status' => $data['order_status']]);

        return redirect()->route('kitchen.index')->with('success', 'Order updated.');
    }
}
