<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    public function index()
    {
        // Ambil promosi yang aktif
        $promotions = Promotion::where('is_active', true)
                              ->whereDate('start_date', '<=', now())
                              ->whereDate('end_date', '>=', now())
                              ->latest()
                              ->get();
        
        return view('promo', compact('promotions'));
    }
}