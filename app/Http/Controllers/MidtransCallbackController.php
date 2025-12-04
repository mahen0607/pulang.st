<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Notification;
use App\Models\Order; // sesuaikan dengan model Anda

class MidtransCallbackController extends Controller
{
    public function receive(Request $request)
    {
        // Set konfigurasi Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        try {
            $notification = new Notification();

            $transactionStatus = $notification->transaction_status;
            $fraudStatus = $notification->fraud_status;
            $orderId = $notification->order_id;

            // Cari order berdasarkan order_id
            $order = Order::where('order_id', $orderId)->first();

            if (!$order) {
                return response()->json(['message' => 'Order not found'], 404);
            }

            // Handle status transaksi
            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'accept') {
                    $order->payment_status = 'paid';
                }
            } elseif ($transactionStatus == 'settlement') {
                $order->payment_status = 'paid';
            } elseif ($transactionStatus == 'pending') {
                $order->payment_status = 'pending';
            } elseif ($transactionStatus == 'deny') {
                $order->payment_status = 'failed';
            } elseif ($transactionStatus == 'expire') {
                $order->payment_status = 'expired';
            } elseif ($transactionStatus == 'cancel') {
                $order->payment_status = 'cancelled';
            }

            $order->save();

            return response()->json(['message' => 'Notification received']);

        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
}