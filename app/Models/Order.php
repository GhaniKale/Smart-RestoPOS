<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_no',
        'order_type',
        'table_no',
        'customer_id',
        'customer_name',
        'customer_phone',
        'order_status',
        'payment_status',
        'payment_method',
        'subtotal',
        'discount',
        'tax',
        'grand_total',
        'paid_at',
        'paid_processed_at',
        'midtrans_order_id',
        'midtrans_transaction_id',
        'midtrans_status',
        'snap_token',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'paid_processed_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(PaymentRecord::class);
    }
}
