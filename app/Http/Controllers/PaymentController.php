<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::orderBy('created_at', 'desc')->get();
        $totalPendapatan = $payments->where('status', 'paid')->sum('paid_amount');

        return view('payments.index', compact('payments', 'totalPendapatan'));
    }

    public function process(Request $request)
{
    \Log::info(' PAYMENT PROCESS CALLED ');
    \Log::info('Request data: ', $request->all());

    \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
    \Midtrans\Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
    \Midtrans\Config::$isSanitized = true;
    \Midtrans\Config::$is3ds = true;

    $orderId = 'ORD-' . time(); 
    $amount = $request->input('gross_amount');

    \Log::info('Order ID: ' . $orderId);
    \Log::info('Gross amount: ' . $amount);

    try {
        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (float) $amount,
            ],
            'customer_details' => [
                'first_name' => 'Test User',
                'email' => 'test@example.com',
            ],
            'callbacks' => [
                'finish' => url('/payments/finish'),
                'unfinish' => url('/payments/unfinish'),
                'error' => url('/payments/error'),
            ],
        ];

        $snapToken = \Midtrans\Snap::getSnapToken($params);
        \Log::info('Snap Token: ' . $snapToken);

        return response()->json(['snap_token' => $snapToken]);
    } catch (\Exception $e) {
        \Log::error('Midtrans error: ' . $e->getMessage());
        return response()->json(['error' => $e->getMessage()], 500);
    }
} 
    public function __construct()
    {
        // Midtrans configuration
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    public function show(Order $order)
    {
        $order->load(['orderDetails.menu', 'payment']);
        
        // Cek apakah sudah dibayar
        if ($order->payment && $order->payment->status === 'paid') {
            return redirect()->route('orders.show', $order->id);
        }
        
        // Generate Snap Token untuk Midtrans jika belum ada
        if (!$order->payment || !$order->payment->snap_token) {
            $snapToken = $this->createSnapToken($order);
        } else {
            $snapToken = $order->payment->snap_token;
        }
        
        return view('payments.show', compact('order', 'snapToken'));
    }

    private function createSnapToken(Order $order)
    {
        // Create payment record first
        $payment = Payment::firstOrCreate(
            ['order_id' => $order->id],
            [
                'payment_method' => 'midtrans',
                'amount' => $order->total,
                'paid_amount' => 0,
                'change_amount' => 0,
                'status' => 'pending',
            ]
        );

        // Prepare transaction details
        $params = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $order->total,
            ],
            'customer_details' => [
                'first_name' => $order->customer_name,
                'email' => auth()->user()->email,
            ],
            'item_details' => [],
        ];

        // Add items
        foreach ($order->orderDetails as $detail) {
            $params['item_details'][] = [
                'id' => $detail->menu_id,
                'price' => (int) $detail->price,
                'quantity' => $detail->quantity,
                'name' => $detail->menu->name,
            ];
        }

        // Add tax if exists
        if ($order->tax > 0) {
            $params['item_details'][] = [
                'id' => 'TAX',
                'price' => (int) $order->tax,
                'quantity' => 1,
                'name' => 'Pajak',
            ];
        }

        // Subtract discount if exists
        if ($order->discount > 0) {
            $params['item_details'][] = [
                'id' => 'DISCOUNT',
                'price' => -(int) $order->discount,
                'quantity' => 1,
                'name' => 'Diskon',
            ];  
        }

        try {
            $snapToken = Snap::getSnapToken($params);
            
            // Update payment with snap token
            $payment->update(['snap_token' => $snapToken]);
            
            return $snapToken;
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal membuat token pembayaran: ' . $e->getMessage());
        }
    }

    public function callback(Request $request)
{
    $serverKey = config('midtrans.server_key');
    $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

    if ($hashed == $request->signature_key) {
        $order = Order::where('order_number', $request->order_id)->first(); // ✅ FIXED: pakai order_number

        if ($order) {
            $payment = Payment::where('order_id', $order->id)->first();

            if ($payment) {
                DB::beginTransaction();
                try {
                    $payment->update([
                        'transaction_id' => $request->transaction_id,
                        'transaction_status' => $request->transaction_status,
                        'payment_method' => $request->payment_type ?? 'midtrans',
                    ]);

                    // ✅ FIXED: ubah status order jadi 'processed' setelah berhasil
                    if ($request->transaction_status == 'capture' || $request->transaction_status == 'settlement') {
                        $payment->update([
                            'status' => 'paid',
                            'paid_amount' => $request->gross_amount,
                            'paid_at' => now(),
                        ]);
                        $order->update(['status' => 'processed']); // ✅ FIXED
                    } elseif ($request->transaction_status == 'pending') {
                        $payment->update(['status' => 'pending']);
                    } elseif (in_array($request->transaction_status, ['deny','expire','cancel'])) {
                        $payment->update(['status' => 'failed']);
                        $order->update(['status' => 'cancelled']);
                    }

                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                    return response()->json(['message' => 'Failed to update payment'], 500);
                }
            }
        }
    }

    return response()->json(['message' => 'OK']);
}

public function finish(Request $request)
{
    $order_id = $request->query('order_id');
    $status = $request->query('transaction_status');

    $order = \App\Models\Order::where('order_number', $order_id)->first();

    if ($order) {
        if (in_array($status, ['capture','settlement']) && $order->status != 'processed') {
            $order->update(['status' => 'processed']);
        }

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Pembayaran berhasil! Pesanan Anda sedang diproses.');
    }

    return redirect()->route('orders.index')
        ->with('error', 'Pesanan tidak ditemukan.');
}




    public function unfinish(Request $request)
    {
        return redirect()->route('orders.index')
            ->with('error', 'Pembayaran dibatalkan atau belum selesai.');
    }

    public function error(Request $request)
    {
        return redirect()->route('orders.index')
            ->with('error', 'Terjadi kesalahan dalam proses pembayaran.');
    }
}