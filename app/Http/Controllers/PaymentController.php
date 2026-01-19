<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PaymentController extends Controller
{
    public function createSnap(Request $request, MidtransService $midtransService)
    {
        $data = $request->validate([
            'order_no' => ['required', 'string'],
        ]);

        $order = Order::where('order_no', $data['order_no'])->with('items.product')->firstOrFail();
        if ($order->payment_status === 'PAID' && $order->snap_token) {
            return response()->json(['token' => $order->snap_token]);
        }
        $token = $midtransService->createSnap($order);

        return response()->json(['token' => $token]);
    }

    public function notification(Request $request, MidtransService $midtransService)
    {
        $payload = $request->all();
        $midtransService->handleWebhook($payload);

        return response()->json(['status' => 'ok']);
    }

    public function finish(Request $request)
    {
        return view('public.midtrans-finish');
    }
}
