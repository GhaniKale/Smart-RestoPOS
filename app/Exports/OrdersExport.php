<?php

namespace App\Exports;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class OrdersExport implements FromCollection, WithHeadings
{
    public function __construct(private ?string $from, private ?string $to)
    {
    }

    public function collection()
    {
        $query = Order::query();

        if ($this->from && $this->to) {
            $query->whereBetween(DB::raw('date(created_at)'), [$this->from, $this->to]);
        }

        return $query->orderByDesc('created_at')->get([
            'order_no',
            'order_type',
            'table_no',
            'customer_name',
            'payment_status',
            'payment_method',
            'subtotal',
            'tax',
            'grand_total',
            'created_at',
        ]);
    }

    public function headings(): array
    {
        return [
            'Order No',
            'Order Type',
            'Table No',
            'Customer',
            'Payment Status',
            'Payment Method',
            'Subtotal',
            'Tax',
            'Grand Total',
            'Created At',
        ];
    }
}
