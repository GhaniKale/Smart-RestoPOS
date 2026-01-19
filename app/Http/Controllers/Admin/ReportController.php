<?php

namespace App\Http\Controllers\Admin;

use App\Exports\OrdersExport;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\ReportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request, ReportService $reportService)
    {
        $from = $request->query('from', Carbon::now()->subDays(6)->toDateString());
        $to = $request->query('to', Carbon::now()->toDateString());

        $summary = $reportService->dailySummary($from, $to);
        $orders = Order::whereBetween(DB::raw('date(created_at)'), [$from, $to])
            ->orderByDesc('created_at')
            ->get();

        return view('admin.reports.index', compact('from', 'to', 'summary', 'orders'));
    }

    public function export(Request $request)
    {
        $from = $request->query('from');
        $to = $request->query('to');

        return Excel::download(new OrdersExport($from, $to), 'orders-report.xlsx');
    }
}
