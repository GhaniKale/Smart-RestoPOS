# Smart RestoPOS

Smart RestoPOS adalah aplikasi POS Laravel untuk resto/cafe dengan menu publik, checkout Midtrans Snap, POS kasir, dan KDS kitchen.

## Requirements
- PHP 8.2+
- Composer
- MySQL/MariaDB
- PHP GD extension (untuk export Excel)
- Node.js (opsional untuk asset build)

## Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
```

Konfigurasi database di `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smartpos
DB_USERNAME=root
DB_PASSWORD=
```

Konfigurasi Midtrans:
```
MIDTRANS_SERVER_KEY=SB-Mid-server-xxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxx
MIDTRANS_IS_PRODUCTION=false
```

Lalu jalankan migrasi dan seeder:
```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

## Demo Accounts
- Admin: `admin@gmail.com` / `Admin123!`
- Cashier: `cashier@gmail.com` / `Cashier123!`
- Kitchen: `kitchen@gmail.com` / `Kitchen123!`

## Cara Test
1. Login staff di `/staff/login`.
2. Buka `/admin/products` untuk tambah produk.
3. Cek menu publik di `/`.
4. Buat order cash di `/pos` lalu klik “Mark Paid”.

## Midtrans Sandbox & Webhook
1. Buat order dari menu publik dan buka halaman `/pay/{order_no}`.
2. Klik “Bayar Sekarang”, gunakan metode pembayaran sandbox Midtrans.
3. Set webhook URL ke:
   `https://<your-domain>/payments/midtrans/notification`
4. Midtrans akan mengirimkan `transaction_status`.
   - `settlement`/`capture` => PAID dan memicu `processPaidOrder()`.
   - `pending` => PENDING.
   - `deny`/`cancel`/`expire` => FAILED.
5. Halaman finish `/payments/midtrans/finish` hanya menampilkan status pending, tidak mengubah PAID.

## Loyalty Points
- Setting default `points_per_rp=10000` (1 poin tiap Rp10.000).
- Rumus: `floor(order.grand_total / points_per_rp)`.
- Poin hanya diberikan saat status benar-benar PAID.
- Idempotent: dicek via `orders.paid_processed_at` dan unique di `loyalty_transactions`.

## Tax
- Setting default `tax_enabled=1`, `tax_rate_percent=10`.
- Pajak dihitung dari subtotal setelah diskon.

## Idempotent Paid Processing
Saat status PAID:
- Membuat payment record.
- Membuat stock movement OUT dan update stok.
- Menambah loyalty points.
- Set `orders.paid_processed_at` agar tidak dobel.

## Receipt
Receipt 80mm tersedia di `/orders/{order_no}/receipt`. Bisa dipakai setelah status PAID (cash atau Midtrans).
