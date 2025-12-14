<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('orderDetails.menu')
            ->latest()
            ->paginate(10);
        return view('orders.index', compact('orders'));
    }

    // Untuk admin - create order dari dashboard
    public function create()
    {
        $menus = Menu::where('is_available', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get();
        
        return view('orders.create', compact('menus'));
    }

    // Untuk user biasa - halaman checkout
    public function checkoutPage()
    {
        $menus = Menu::where('is_available', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get();
        
        return view('checkout', compact('menus'));
    }

    // Store dari admin DAN dari checkout (DIGABUNG & DITAMBAHKAN JSON RESPONSE)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'table_number' => 'nullable|string',
            'order_type' => 'required|in:dine_in,takeaway,delivery',
            'payment_method' => 'required|in:cash,transfer',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();
            
            $subtotal = 0;
            
            // Hitung subtotal
            foreach ($validated['items'] as $item) {
                $menu = Menu::find($item['menu_id']);
                $subtotal += $menu->price * $item['quantity'];
            }

            $tax = $subtotal * 0.1; // PPN 10%
            $total = $subtotal + $tax;

            // Buat order
            $order = Order::create([
                'user_id' => auth()->id() ?? null,
                'customer_name' => $validated['customer_name'],
                'table_number' => $validated['table_number'],
                'order_type' => $validated['order_type'],
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'status' => $validated['payment_method'] === 'cash' ? 'completed' : 'pending'
            ]);

            // Buat order details
            foreach ($validated['items'] as $item) {
                $menu = Menu::find($item['menu_id']);
                $itemSubtotal = $menu->price * $item['quantity'];

                $order->orderDetails()->create([
                    'menu_id' => $item['menu_id'],
                    'quantity' => $item['quantity'],
                    'price' => $menu->price,
                    'subtotal' => $itemSubtotal,
                    'notes' => $item['notes'] ?? null
                ]);
            }

            DB::commit();

            // CEK APAKAH REQUEST DARI AJAX (checkout page) ATAU FORM BIASA (admin)
            if ($request->expectsJson() || $request->ajax()) {
                // Response untuk AJAX request (dari halaman checkout)
                return response()->json([
                    'success' => true,
                    'message' => 'Pesanan berhasil dibuat!',
                    'order_id' => $order->id
                ]);
            }

            // Response untuk form submit biasa (dari admin dashboard)
            return redirect()->route('orders.index')
                ->with('success', 'Pesanan berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollBack();

            // CEK APAKAH REQUEST DARI AJAX
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal membuat pesanan: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Gagal membuat pesanan!')
                ->withInput();
        }
    }

    // HAPUS METHOD checkoutStore KARENA SUDAH DIGABUNG KE store()
    // public function checkoutStore(Request $request) { ... }

    public function show(Order $order)
    {
        $order->load('orderDetails.menu');
        return view('orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);

        $order->update(['status' => $validated['status']]);

        return redirect()->back()
            ->with('success', 'Status pesanan berhasil diupdate!');
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil dihapus!');
    }
}