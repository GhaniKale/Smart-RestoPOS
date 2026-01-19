@extends('layouts.staff')

@section('content')
<h2 class="fw-bold mb-3">Users</h2>
<div class="card p-3 mb-4">
    <form method="post" action="{{ route('admin.users.store') }}">
        @csrf
        <div class="row g-2">
            <div class="col-md-3">
                <input type="text" name="name" class="form-control" placeholder="Name" required>
            </div>
            <div class="col-md-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="col-md-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <div class="col-md-2">
                <select name="role" class="form-select" required>
                    <option value="admin">Admin</option>
                    <option value="cashier">Cashier</option>
                    <option value="kitchen">Kitchen</option>
                </select>
            </div>
            <div class="col-md-1">
                <button class="btn btn-accent w-100" type="submit">Add</button>
            </div>
        </div>
    </form>
</div>

<div class="card p-3">
    <table class="table">
        <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Roles</th>
        </tr>
        </thead>
        <tbody>
        @foreach($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->roles->pluck('role')->join(', ') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
