@extends('layouts.staff')

@section('title', 'Akses Ditolak')

@section('content')
<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm text-center border-0">
                <div class="card-body p-5">
                    <h1 class="display-1 fw-bold text-danger">403</h1>
                    <h2 class="h3 mb-3">Akses Ditolak</h2>
                    <p class="lead mb-4">
                        Anda tidak punya izin untuk membuka halaman ini.
                        Silakan hubungi administrator jika Anda merasa ini adalah sebuah kesalahan.
                    </p>
                    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                        <a href="{{ route('pos.index') }}" class="btn btn-primary btn-lg px-4 gap-3">
                            <i class="bi-arrow-left-circle me-2"></i> Kembali ke POS
                        </a>
                        <a href="#" class="btn btn-outline-secondary btn-lg px-4" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi-box-arrow-right me-2"></i> Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
