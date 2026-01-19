@extends('layouts.staff')

@section('title', 'Point of Sale')

@section('content')
<div class="row g-4">
    {{-- Products Grid --}}
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0">Products</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @forelse($products as $product)
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100">
                                <div class="card-img-top text-center bg-light" style="height: 140px; line-height: 140px;">
                                    <i class="bi-image-alt fs-1 text-secondary"></i> {{-- Placeholder --}}
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h6 class="card-title">{{ $product->name }}</h6>
                                    <p class="card-text fw-bold text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    <div class="mt-auto d-flex justify-content-between align-items-center">
                                        <span class="badge bg-success">In Stock</span>
                                        <button class="btn btn-sm btn-primary" onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }})">
                                            <i class="bi-plus-lg"></i> Tambah
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col">
                            <p class="text-center text-muted">No products available.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Cart & Checkout --}}
    <div class="col-lg-5">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi-cart-fill me-2"></i>Cart</h5>
            </div>
            <div class="card-body" id="posCart" style="min-height: 150px;">
                {{-- Cart items will be rendered here --}}
            </div>
            <div class="card-footer d-flex justify-content-between align-items-center fw-bold fs-5">
                <span>Total</span>
                <span id="posTotal" class="text-primary">Rp 0</span>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0">Checkout</h5>
            </div>
            <div class="card-body">
                <form id="posCheckout">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Customer</label>
                        <input type="text" name="customer_name" class="form-control" placeholder="Optional Customer Name">
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                             <label class="form-label">Order Type</label>
                            <select name="order_type" class="form-select">
                                <option value="dinein">Dine-in</option>
                                <option value="takeaway">Takeaway</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Table No.</label>
                            <input type="text" name="table_no" class="form-control" placeholder="If Dine-in">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Payment</label>
                        <select name="payment_method" class="form-select">
                            <option value="CASH">Cash</option>
                            <option value="QRIS">QRIS</option>
                        </select>
                    </div>
                    <button class="btn btn-primary w-100 fw-bold" type="submit">
                        <i class="bi-check-circle-fill me-2"></i>Create Order
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const cartKey = 'smartpos_staff_cart';

    function loadCart() {
        const raw = localStorage.getItem(cartKey);
        return raw ? JSON.parse(raw) : [];
    }

    function saveCart(cart) {
        localStorage.setItem(cartKey, JSON.stringify(cart));
    }

    function updateCartItem(productId, change) {
        let cart = loadCart();
        const item = cart.find(i => i.product_id === productId);
        if (item) {
            item.qty += change;
            if (item.qty <= 0) {
                cart = cart.filter(i => i.product_id !== productId);
            }
            saveCart(cart);
            renderCart();
        }
    }
    
    function addToCart(id, name, price) {
        const cart = loadCart();
        const existing = cart.find(item => item.product_id === id);
        if (existing) {
            existing.qty += 1;
        } else {
            cart.push({ product_id: id, name: name, price: price, qty: 1 });
        }
        saveCart(cart);
        renderCart();
    }

    function renderCart() {
        const cart = loadCart();
        const container = document.getElementById('posCart');
        const totalEl = document.getElementById('posTotal');
        container.innerHTML = '';
        let total = 0;

        if (cart.length === 0) {
            container.innerHTML = '<p class="text-center text-muted">Cart is empty.</p>';
            totalEl.textContent = 'Rp 0';
            return;
        }

        cart.forEach(item => {
            total += item.price * item.qty;
            container.insertAdjacentHTML('beforeend', `
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <div class="fw-bold">${item.name}</div>
                        <small class="text-muted">Rp ${new Intl.NumberFormat('id-ID').format(item.price)}</small>
                    </div>
                    <div class="d-flex align-items-center">
                        <button class="btn btn-sm btn-outline-secondary" onclick="updateCartItem(${item.product_id}, -1)"><i class="bi-dash"></i></button>
                        <span class="mx-2">${item.qty}</span>
                        <button class="btn btn-sm btn-outline-secondary" onclick="updateCartItem(${item.product_id}, 1)"><i class="bi-plus"></i></button>
                    </div>
                    <div class="fw-bold">Rp ${new Intl.NumberFormat('id-ID').format(item.price * item.qty)}</div>
                </div>
            `);
        });

        totalEl.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
    }

    document.getElementById('posCheckout').addEventListener('submit', function (event) {
        event.preventDefault();
        const cart = loadCart();
        if (cart.length === 0) {
            alert('Cart is empty. Please add products first.');
            return;
        }

        const form = event.target;
        const payload = {
            customer_name: form.customer_name.value,
            order_type: form.order_type.value,
            table_no: form.table_no.value,
            payment_method: form.payment_method.value,
            cart: cart.map(item => ({ product_id: item.product_id, qty: item.qty }))
        };

        fetch('{{ route('pos.orders.store') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if(data.order_no) {
                alert('Order created successfully: ' + data.order_no);
                localStorage.removeItem(cartKey);
                renderCart();
                // Optionally redirect to a success page or receipt
                // window.location.href = '/orders/' + data.order_no + '/receipt';
            } else {
                alert('There was an error creating the order.');
            }
        }).catch(err => {
            console.error(err);
            alert('An unexpected error occurred.');
        });
    });

    // Initial render
    renderCart();
</script>
@endpush