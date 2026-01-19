@extends('layouts.public')

@section('content')
<div class="container" style="max-width: 360px;">
    <div class="card p-3">
        <div class="text-center">
            <h5 class="fw-bold">{{ $store['name'] }}</h5>
            <div class="small">{{ $store['address'] }}</div>
            <div class="small">{{ $store['phone'] }}</div>
        </div>
        <hr>
        <div class="small">Order: {{ $order->order_no }}</div>
        <div class="small">Date: {{ $order->created_at }}</div>
        <div class="small">Payment: {{ $order->payment_method ?? '-' }}</div>
        <hr>
        <ul class="list-unstyled">
            @foreach($order->items as $item)
                <li class="d-flex justify-content-between">
                    <span>{{ $item->product?->name }} x {{ $item->qty }}</span>
                    <span>Rp {{ number_format($item->line_total, 0, ',', '.') }}</span>
                </li>
            @endforeach
        </ul>
        <hr>
        <div class="d-flex justify-content-between">
            <span>Subtotal</span>
            <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Tax</span>
            <span>Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between fw-bold">
            <span>Total</span>
            <span>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Bayar</span>
            <span>Rp {{ number_format($paidAmount, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Kembali</span>
            <span>Rp {{ number_format($change, 0, ',', '.') }}</span>
        </div>
        <div class="text-center mt-3">
            <button class="btn btn-accent" onclick="window.print()">Print</button>
        </div>
    </div>
</div>
@endsection
