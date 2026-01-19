@extends('layouts.public')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-7">
            <div class="card p-4">
                <h3 class="fw-bold mb-3">Checkout</h3>
                <form id="checkoutForm" method="post" action="{{ route('orders.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama (optional)</label>
                            <input type="text" name="customer_name" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No HP (optional)</label>
                            <input type="text" name="customer_phone" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tipe</label>
                            <select name="order_type" class="form-select" required>
                                <option value="dinein">Dine-in</option>
                                <option value="takeaway">Takeaway</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No Meja (optional)</label>
                            <input type="text" name="table_no" class="form-control">
                        </div>
                    </div>
                    <input type="hidden" name="cart" id="cartInput">
                    <button type="submit" class="btn btn-accent mt-4">Checkout & Bayar</button>
                </form>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card p-4">
                <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>
                <div id="cartSummary"></div>
                <div class="d-flex justify-content-between mt-3 fw-bold">
                    <span>Total</span>
                    <span id="cartTotal">Rp 0</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function loadCart() {
        const raw = localStorage.getItem('smartpos_cart');
        return raw ? JSON.parse(raw) : [];
    }

    function formatRupiah(value) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
    }

    function renderSummary() {
        const cart = loadCart();
        const summary = document.getElementById('cartSummary');
        const totalEl = document.getElementById('cartTotal');
        summary.innerHTML = '';
        let total = 0;

        if (cart.length === 0) {
            summary.innerHTML = '<p class="text-muted">Keranjang kosong.</p>';
            totalEl.textContent = formatRupiah(0);
            return;
        }

        cart.forEach(item => {
            total += item.price * item.qty;
            summary.insertAdjacentHTML('beforeend', `
                <div class="d-flex justify-content-between mb-2">
                    <span>${item.name} x ${item.qty}</span>
                    <span>${formatRupiah(item.price * item.qty)}</span>
                </div>
            `);
        });

        totalEl.textContent = formatRupiah(total);
    }

    document.getElementById('checkoutForm').addEventListener('submit', function (event) {
        const cart = loadCart();
        if (cart.length === 0) {
            event.preventDefault();
            alert('Keranjang kosong.');
            return;
        }
        document.getElementById('cartInput').value = JSON.stringify(cart.map(item => ({
            product_id: item.product_id,
            qty: item.qty,
        })));
    });

    renderSummary();
</script>
@endpush
