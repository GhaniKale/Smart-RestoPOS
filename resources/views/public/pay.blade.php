@extends('layouts.public')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-7">
            <div class="card p-4">
                <h3 class="fw-bold">Pembayaran Midtrans</h3>
                <p class="text-muted">Klik tombol di bawah untuk membuka Snap dan lakukan pembayaran.</p>
                <button class="btn btn-accent" id="payButton">Bayar Sekarang</button>
                <a href="{{ route('orders.status', $order->order_no) }}" class="btn btn-outline-dark ms-2">Cek Status</a>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card p-4">
                <h5 class="fw-bold">Order {{ $order->order_no }}</h5>
                <ul class="list-unstyled">
                    @foreach($order->items as $item)
                        <li class="d-flex justify-content-between">
                            <span>{{ $item->product?->name }} x {{ $item->qty }}</span>
                            <span>Rp {{ number_format($item->line_total, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="d-flex justify-content-between fw-bold">
                    <span>Total</span>
                    <span>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@php
    $snapUrl = config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js';
@endphp
<script src="{{ $snapUrl }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
    document.getElementById('payButton').addEventListener('click', function () {
        fetch('{{ route('payments.midtrans.create') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ order_no: '{{ $order->order_no }}' })
        })
        .then(response => response.json())
        .then(data => {
            if (!data.token) {
                alert('Gagal membuat pembayaran.');
                return;
            }
            window.snap.pay(data.token, {
                onSuccess: function () {
                    window.location.href = '{{ route('orders.status', $order->order_no) }}';
                },
                onPending: function () {
                    window.location.href = '{{ route('orders.status', $order->order_no) }}';
                },
                onError: function () {
                    alert('Pembayaran gagal.');
                }
            });
        });
    });
</script>
@endpush
