@extends('layouts.staff')

@section('content')
<h2 class="fw-bold mb-3">Members</h2>
<div class="card p-3">
    <table class="table">
        <thead>
        <tr>
            <th>Name</th>
            <th>Phone</th>
            <th>Points</th>
        </tr>
        </thead>
        <tbody>
        @foreach($customers as $customer)
            <tr>
                <td>{{ $customer->name }}</td>
                <td>{{ $customer->phone }}</td>
                <td>{{ $customer->points_balance }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
