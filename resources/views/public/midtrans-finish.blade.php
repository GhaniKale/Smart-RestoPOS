@extends('layouts.public')

@section('content')
<div class="container">
    <div class="card p-4">
        <h3 class="fw-bold">Menunggu Konfirmasi</h3>
        <p class="text-muted">Pembayaran Anda sedang diproses. Status PAID akan diperbarui setelah webhook Midtrans.</p>
        <a href="{{ route('menu') }}" class="btn btn-accent">Kembali ke Menu</a>
    </div>
</div>
@endsection
