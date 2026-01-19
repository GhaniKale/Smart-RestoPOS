@extends('layouts.public')

@section('content')
<div class="container">
    <div class="card p-4">
        <h3 class="fw-bold">Status Pembayaran</h3>
        <p class="text-muted">Order: {{ $order->order_no }}</p>
        <div class="alert {{ $order->payment_status === 'PAID' ? 'alert-success' : 'alert-warning' }}">
            Status: {{ $order->payment_status }}
        </div>
        <p class="mb-0">Jika status masih pending, silakan tunggu konfirmasi webhook Midtrans.</p>
    </div>
</div>
@endsection
