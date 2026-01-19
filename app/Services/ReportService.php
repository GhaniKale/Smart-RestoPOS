<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function dailySummary(string $from, string $to): array
    {
        $rows = Order::whereBetween(DB::raw('date(created_at)'), [$from, $to])
            ->where('payment_status', 'PAID')
            ->selectRaw('date(created_at) as date, count(*) as orders, sum(grand_total) as revenue')
            ->groupBy(DB::raw('date(created_at)'))
            ->orderBy('date')
            ->get();

        return $rows->toArray();
    }

    public function topProducts(string $from, string $to, int $limit = 5): array
    {
        return OrderItem::whereHas('order', function ($query) use ($from, $to) {
                $query->whereBetween(DB::raw('date(created_at)'), [$from, $to])
                    ->where('payment_status', 'PAID');
            })
            ->selectRaw('product_id, sum(qty) as qty_sold, sum(line_total) as revenue')
            ->groupBy('product_id')
            ->orderByDesc('qty_sold')
            ->limit($limit)
            ->with('product')
            ->get()
            ->toArray();
    }

    public function lowStock(int $limit = 5): array
    {
        return Product::where('stock_tracked', true)
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->limit($limit)
            ->get()
            ->toArray();
    }
}
