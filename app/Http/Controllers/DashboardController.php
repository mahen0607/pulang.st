<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Promotion;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
   public function index()
    {
        // Pesanan hari ini (semua status)
        $todayOrders = Order::whereDate('created_at', today())->count();
        
        // Pendapatan hari ini (hanya yang sudah paid)
        $todayRevenue = Order::whereDate('created_at', today())
            ->whereNotIn('status', ['cancelled'])
            ->sum('total');
        
        // Total menu
        $totalMenus = \App\Models\Menu::count();
        
        // Promosi aktif
        $activePromotions = \App\Models\Promotion::where('is_active', true)->count();
        
        // Menu terlaris (dari order details)
        $topMenus = \App\Models\Menu::withCount(['orderDetails' => function($q) {
            $q->whereHas('order', function($query) {
                $query->whereHas('payment', function($payment) {
                    $payment->where('status', 'paid');
                });
            });
        }])
        ->orderBy('order_details_count', 'desc')
        ->limit(5)
        ->get();
        
        // Pesanan terbaru
        $recentOrders = Order::with('payment')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        return view('dashboard.index', compact(
            'todayOrders',
            'todayRevenue',
            'totalMenus',
            'activePromotions',
            'topMenus',
            'recentOrders'
        ));
    }
}