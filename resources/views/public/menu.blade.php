@extends('layouts.public')

@section('content')
<div class="container">
    <div class="row align-items-center mb-4">
        <div class="col-lg-6">
            <h1 class="fw-bold">Menu Smart RestoPOS</h1>
            <p class="text-muted">Pilih menu favorit, tambah ke keranjang, lalu checkout.</p>
        </div>
        <div class="col-lg-6">
            <form method="get" class="d-flex gap-2">
                <input type="text" name="q" class="form-control" placeholder="Cari menu" value="{{ $search }}">
                <button class="btn btn-accent" type="submit">Cari</button>
            </form>
        </div>
    </div>

    <div class="mb-4 d-flex flex-wrap gap-2">
        <a class="btn {{ !$categoryId ? 'btn-accent' : 'btn-outline-dark' }}" href="{{ route('menu') }}">Semua</a>
        @foreach($categories as $category)
            <a class="btn {{ (string) $categoryId === (string) $category->id ? 'btn-accent' : 'btn-outline-dark' }}" href="{{ route('menu', ['category' => $category->id]) }}">{{ $category->name }}</a>
        @endforeach
    </div>

    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <img src="{{ $product->image_path ? asset('storage/' . $product->image_path) : 'https://via.placeholder.com/400x260?text=Menu' }}" class="card-img-top" alt="{{ $product->name }}">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="text-muted mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        <button class="btn btn-accent mt-auto" onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }})">Tambah</button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning">Produk belum tersedia.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection

@push('scripts')
<script>
    function loadCart() {
        const raw = localStorage.getItem('smartpos_cart');
        return raw ? JSON.parse(raw) : [];
    }

    function saveCart(cart) {
        localStorage.setItem('smartpos_cart', JSON.stringify(cart));
    }

    function addToCart(productId, name, price) {
        const cart = loadCart();
        const existing = cart.find(item => item.product_id === productId);
        if (existing) {
            existing.qty += 1;
        } else {
            cart.push({ product_id: productId, name: name, price: price, qty: 1 });
        }
        saveCart(cart);
        alert('Ditambahkan ke keranjang.');
    }
</script>
@endpush
