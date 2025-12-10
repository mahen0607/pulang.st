<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PendapatanController extends Controller
{
    public function index(Request $request)
    {
        // Get filter parameters
        $startDate = $request->input('start_date', date('Y-m-01')); // Default: awal bulan ini
        $endDate = $request->input('end_date', date('Y-m-d')); // Default: hari ini
        $status = $request->input('status', ''); // Filter status (opsional)
        
        // Build query
        $query = Order::whereBetween('created_at', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay()
        ]);
        
        // Filter by status if provided
        if ($status) {
            $query->where('status', $status);
        } else {
            // Default: exclude cancelled orders
            $query->whereNotIn('status', ['cancelled']);
        }
        
        // Total Revenue
        $totalRevenue = $query->sum('total');
        
        // Total Orders
        $totalOrders = $query->count();
        
        // Average Order
        $averageOrder = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;
        
        // Today's Revenue
        $todayRevenue = Order::whereDate('created_at', today())
            ->whereNotIn('status', ['cancelled'])
            ->sum('total');
        
        // Daily Revenue Breakdown
        $dailyRevenue = DB::table('orders')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('SUM(CASE WHEN payment_method = "cash" THEN total ELSE 0 END) as cash_revenue'),
                DB::raw('SUM(CASE WHEN payment_method = "transfer" THEN total ELSE 0 END) as transfer_revenue'),
                DB::raw('SUM(total) as total_revenue')
            )
            ->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ])
            ->whereNotIn('status', ['cancelled'])
            ->when($status, function($q) use ($status) {
                return $q->where('status', $status);
            })
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get()
            ->map(function($item) {
                $item->date_formatted = Carbon::parse($item->date)->format('d M Y');
                return $item;
            });
        
        // Total Cash & Transfer
        $totalCash = $dailyRevenue->sum('cash_revenue');
        $totalTransfer = $dailyRevenue->sum('transfer_revenue');
        
        return view('pendapatan.index', compact(
            'startDate',
            'endDate',
            'totalRevenue',
            'totalOrders',
            'averageOrder',
            'todayRevenue',
            'dailyRevenue',
            'totalCash',
            'totalTransfer'
        ));
    }
}