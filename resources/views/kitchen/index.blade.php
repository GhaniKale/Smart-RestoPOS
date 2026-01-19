@extends('layouts.staff')

@section('content')
<h2 class="fw-bold mb-3">Kitchen Display</h2>
<div class="row g-3">
    @foreach($orders as $order)
        <div class="col-md-6">
            <div class="card p-3">
                <h5 class="fw-bold">{{ $order->order_no }}</h5>
                <p class="text-muted">Status: {{ $order->order_status }}</p>
                <ul class="list-unstyled">
                    @foreach($order->items as $item)
                        <li>{{ $item->product?->name }} x {{ $item->qty }}</li>
                    @endforeach
                </ul>
                <form method="post" action="{{ route('kitchen.orders.status', $order) }}">
                    @csrf
                    <select name="order_status" class="form-select mb-2">
                        <option value="READY">READY</option>
                        <option value="SERVED">SERVED</option>
                    </select>
                    <button class="btn btn-accent" type="submit">Update Status</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
