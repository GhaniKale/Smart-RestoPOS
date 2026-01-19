@extends('layouts.staff')

@section('content')
<h2 class="fw-bold mb-3">Reports</h2>
<div class="card p-3 mb-3">
    <form method="get" class="row g-2">
        <div class="col-md-4">
            <input type="date" name="from" class="form-control" value="{{ $from }}">
        </div>
        <div class="col-md-4">
            <input type="date" name="to" class="form-control" value="{{ $to }}">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button class="btn btn-accent" type="submit">Filter</button>
            <a class="btn btn-outline-light" href="{{ route('admin.reports.export', ['from' => $from, 'to' => $to]) }}">Export Excel</a>
        </div>
    </form>
</div>

<div class="card p-3">
    <table class="table">
        <thead>
        <tr>
            <th>Order No</th>
            <th>Customer</th>
            <th>Status</th>
            <th>Total</th>
            <th>Date</th>
        </tr>
        </thead>
        <tbody>
        @foreach($orders as $order)
            <tr>
                <td>{{ $order->order_no }}</td>
                <td>{{ $order->customer_name }}</td>
                <td>{{ $order->payment_status }}</td>
                <td>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                <td>{{ $order->created_at }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
