<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    public function __construct()
    {
        // Set konfigurasi Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

public function createTransaction(Request $request)
    {
        try {
            // Generate unique order ID
            $orderId = 'ORDER-' . time() . '-' . rand(1000, 9999);
            
            // Format items untuk Midtrans
            $itemDetails = [];
            if ($request->has('items') && is_array($request->items)) {
                foreach ($request->items as $item) {
                    $itemDetails[] = [
                        'id' => $item['id'] ?? 'item-' . rand(1000, 9999),
                        'price' => (int) ($item['price'] ?? 0),
                        'quantity' => (int) ($item['quantity'] ?? 1),
                        'name' => $item['name'] ?? 'Menu Item'
                    ];
                }
            }
            
            // Jika tidak ada items, buat default item
            if (empty($itemDetails)) {
                $itemDetails[] = [
                    'id' => 'default-1',
                    'price' => (int) $request->total,
                    'quantity' => 1,
                    'name' => 'Pesanan'
                ];
            }
            
            $params = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => (int) $request->total,
                ],
                'customer_details' => [
                    'first_name' => $request->customer_name ?? 'Customer',
                    'email' => 'customer@pulangbareng.com',
                    'phone' => '081234567890',
                ],
                'item_details' => $itemDetails,
                // HAPUS atau KOMENTARI bagian enabled_payments
                // Atau gunakan array lengkap seperti di bawah
                'enabled_payments' => [
                    // Bank Transfer / Virtual Account
                    'bca_va',
                    'bni_va', 
                    'bri_va',
                    'permata_va',
                    'other_va',
                    
                    // E-Wallet
                    'gopay',
                    'shopeepay',
                    
                    // Credit/Debit Card
                    'credit_card',
                    
                    // Convenience Store
                    'alfamart',
                    'indomaret',
                    
                    // Cardless Credit
                    'akulaku',
                    'kredivo'
                ],
            ];

            $snapToken = Snap::getSnapToken($params);
            
            return response()->json([
                'snap_token' => $snapToken,
                'order_id' => $orderId,
                'success' => true
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
                'success' => false
            ], 500);
        }
    }
}