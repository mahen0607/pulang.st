<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\Promotion;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $todayOrders = Order::whereDate('created_at', today())->count();
        $todayRevenue = Order::whereDate('created_at', today())
            ->where('status', 'completed')
            ->sum('total');
        
        $totalMenus = Menu::count();
        $activePromotions = Promotion::where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->count();
        
        $topMenus = Menu::withCount(['orderDetails as orders_count' => function($query) {
            $query->whereHas('order', function($q) {
                $q->whereDate('created_at', '>=', now()->subDays(30));
            });
        }])
        ->orderBy('orders_count', 'desc')
        ->take(5)
        ->get();
        
        $recentOrders = Order::with('user')
            ->whereDate('created_at', today())
            ->latest()
            ->take(10)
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