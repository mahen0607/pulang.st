<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class PaymentController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    // Halaman list payments (untuk admin)
    public function index()
    {
        $payments = Payment::with('order')->orderBy('created_at', 'desc')->get();
        $totalPendapatan = $payments->where('status', 'paid')->sum('paid_amount');

        return view('payments.index', compact('payments', 'totalPendapatan'));
    }

    // Halaman payment untuk order tertentu
    public function show(Order $order)
    {
        $order->load(['orderDetails.menu', 'payment']);
        
        if ($order->payment && $order->payment->status === 'paid') {
            return redirect()->route('orders.show', $order->id)
                ->with('success', 'Pesanan ini sudah dibayar');
        }
        
        return view('payments.show', compact('order'));
    }

    // BUAT SNAP TOKEN (dipanggil dari AJAX)
    public function createSnapToken($orderId)
    {
        try {
            $order = Order::with(['orderDetails.menu'])->findOrFail($orderId);
            
            // Cek apakah sudah ada payment record
            $payment = Payment::firstOrCreate(
                ['order_id' => $order->id],
                [
                    'payment_number' => 'PAY-' . now()->format('YmdHis'),
                    'amount' => $order->total,
                    'paid_amount' => 0,
                    'change_amount' => 0,
                    'status' => 'pending',
                ]
            );

            // Jika sudah paid, tolak
            if ($payment->status === 'paid') {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan sudah dibayar'
                ], 400);
            }

            // Generate midtrans order ID
            $midtransOrderId = $order->order_number . '-' . time();

            // Params untuk Midtrans
            $params = [
                'transaction_details' => [
                    'order_id' => $midtransOrderId,
                    'gross_amount' => (int) $order->total,
                ],
                'customer_details' => [
                    'first_name' => $order->customer_name,
                    'email' => auth()->user()->email ?? 'customer@example.com',
                ],
                'item_details' => [],
            ];

            // Tambahkan item details
            foreach ($order->orderDetails as $detail) {
                $params['item_details'][] = [
                    'id' => $detail->menu_id,
                    'price' => (int) $detail->price,
                    'quantity' => $detail->quantity,
                    'name' => $detail->menu->name,
                ];
            }

            // Tambahkan pajak
            if ($order->tax > 0) {
                $params['item_details'][] = [
                    'id' => 'TAX',
                    'price' => (int) $order->tax,
                    'quantity' => 1,
                    'name' => 'Pajak',
                ];
            }

            // Tambahkan diskon (jika ada)
            if ($order->discount > 0) {
                $params['item_details'][] = [
                    'id' => 'DISCOUNT',
                    'price' => -(int) $order->discount,
                    'quantity' => 1,
                    'name' => 'Diskon',
                ];
            }

            $snapToken = Snap::getSnapToken($params);

            // Update payment record dengan snap token
            $payment->update([
                'snap_token' => $snapToken,
                'transaction_id' => $midtransOrderId,
            ]);

            return response()->json([
                'success' => true,
                'snap_token' => $snapToken
            ]);

        } catch (\Exception $e) {
            Log::error('Snap Token Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal: ' . $e->getMessage()
            ], 500);
        }
    }

    // CALLBACK dari Midtrans (otomatis dipanggil)
    public function callback(Request $request)
    {
        try {
            $notification = new Notification();
            
            $status = $notification->transaction_status;
            $orderId = $notification->order_id;
            $fraud = $notification->fraud_status ?? 'accept';
            
            Log::info('Midtrans Callback', [
                'order_id' => $orderId,
                'status' => $status,
                'fraud' => $fraud
            ]);

            // Extract order number dari order_id (format: ORD-xxx-timestamp)
            $orderNumber = explode('-', $orderId)[0] . '-' . explode('-', $orderId)[1];
            $order = Order::where('order_number', $orderNumber)->first();

            if (!$order) {
                Log::error('Order not found: ' . $orderNumber);
                return response()->json(['message' => 'Order not found'], 404);
            }

            $payment = Payment::where('order_id', $order->id)->first();
            if (!$payment) {
                Log::error('Payment not found for order: ' . $order->id);
                return response()->json(['message' => 'Payment not found'], 404);
            }

            DB::beginTransaction();
            
            // Update payment record
            $payment->update([
                'transaction_id' => $notification->transaction_id,
                'transaction_status' => $status,
                'payment_method' => $notification->payment_type ?? 'midtrans',
            ]);

            // Handle status
            if (($status == 'capture' && $fraud == 'accept') || $status == 'settlement') {
                // BERHASIL
                $payment->update([
                    'status' => 'paid',
                    'paid_amount' => $notification->gross_amount,
                    'paid_at' => now(),
                ]);
                $order->update(['status' => 'processing']);

                // Kirim notifikasi ke admin
                $this->notifyAdmin($order, 'success');

                Log::info('Payment SUCCESS', ['order_id' => $order->id]);

            } elseif ($status == 'pending') {
                // PENDING
                $payment->update(['status' => 'pending']);

            } elseif (in_array($status, ['deny', 'expire', 'cancel'])) {
                // GAGAL
                $payment->update(['status' => 'failed']);
                $order->update(['status' => 'cancelled']);

                // Kirim notifikasi ke admin
                $this->notifyAdmin($order, 'failed', $status);

                Log::warning('Payment FAILED', ['order_id' => $order->id, 'reason' => $status]);
            }

            DB::commit();
            return response()->json(['message' => 'OK']);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Callback Error: ' . $e->getMessage());
            return response()->json(['message' => 'Error'], 500);
        }
    }

    // Kirim notifikasi ke admin
    private function notifyAdmin($order, $type, $reason = null)
    {
        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            DB::table('notifications')->insert([
                'user_id' => $admin->id,
                'type' => $type == 'success' ? 'payment_success' : 'payment_failed',
                'title' => $type == 'success' ? '✅ Pembayaran Berhasil' : '❌ Pembayaran Gagal',
                'message' => $type == 'success' 
                    ? "Pesanan #{$order->order_number} dibayar Rp " . number_format($order->total, 0, ',', '.')
                    : "Pembayaran pesanan #{$order->order_number} gagal. Alasan: {$reason}",
                'order_id' => $order->id,
                'is_read' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    // Check status (untuk AJAX polling)
    public function checkStatus($orderId)
    {
        $order = Order::with('payment')->find($orderId);
        
        if (!$order) {
            return response()->json(['success' => false], 404);
        }

        return response()->json([
            'success' => true,
            'payment_status' => $order->payment->status ?? 'unpaid',
            'paid_at' => $order->payment->paid_at ?? null,
        ]);
    }

    // Finish redirect
    public function finish(Request $request)
    {
        $order_id = $request->query('order_id');
        
        if ($order_id) {
            $orderNumber = explode('-', $order_id)[0] . '-' . explode('-', $order_id)[1];
            $order = Order::where('order_number', $orderNumber)->first();

            if ($order) {
                return redirect()->route('orders.show', $order->id)
                    ->with('success', 'Pembayaran berhasil!');
            }
        }

        return redirect()->route('orders.index')
            ->with('success', 'Pembayaran selesai');
    }

    public function unfinish(Request $request)
    {
        return redirect()->route('orders.index')
            ->with('error', 'Pembayaran belum selesai');
    }

    public function error(Request $request)
    {
        return redirect()->route('orders.index')
            ->with('error', 'Terjadi kesalahan pembayaran');
    }
}