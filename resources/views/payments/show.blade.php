@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('orders.index') }}" class="text-amber-600 hover:text-amber-700 flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Daftar Pesanan</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Left Side - Order Details -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-800">Detail Pesanan</h3>
                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">Menunggu Pembayaran</span>
            </div>

            <!-- Order Info -->
            <div class="space-y-3 mb-6">
                <div class="flex justify-between">
                    <span class="text-gray-600">No. Pesanan:</span>
                    <span class="font-semibold text-gray-900">{{ $order->order_number }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Pelanggan:</span>
                    <span class="font-semibold text-gray-900">{{ $order->customer_name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Tipe Pesanan:</span>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $order->order_type == 'dine-in' ? 'bg-purple-100 text-purple-800' : 'bg-orange-100 text-orange-800' }}">
                        {{ $order->order_type == 'dine-in' ? 'Dine In' : 'Takeaway' }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Waktu:</span>
                    <span class="font-semibold text-gray-900">{{ $order->created_at->format('d M Y, H:i') }}</span>
                </div>
            </div>

            <!-- Order Items -->
            <div class="border-t border-gray-200 pt-4">
                <h4 class="font-semibold text-gray-700 mb-3">Item Pesanan</h4>
                <div class="space-y-3">
                    @foreach($order->orderDetails as $detail)
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <p class="font-medium text-gray-800">{{ $detail->menu->name }}</p>
                            <p class="text-sm text-gray-500">{{ $detail->quantity }} x Rp {{ number_format($detail->price, 0, ',', '.') }}</p>
                        </div>
                        <span class="font-semibold text-gray-900">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Summary -->
            <div class="border-t border-gray-200 mt-4 pt-4 space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Subtotal:</span>
                    <span class="font-semibold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                @if($order->tax > 0)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Pajak:</span>
                    <span class="font-semibold">Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
                </div>
                @endif
                @if($order->discount > 0)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Diskon:</span>
                    <span class="font-semibold text-red-600">- Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="flex justify-between text-xl font-bold border-t pt-3">
                    <span>Total:</span>
                    <span class="text-amber-600">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Right Side - Payment -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-6">Pembayaran dengan Midtrans</h3>

            <div class="mb-6">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <h5 class="font-semibold text-blue-800 mb-1">Metode Pembayaran Tersedia</h5>
                            <ul class="text-sm text-blue-700 space-y-1">
                                <li>✓ Transfer Bank (BCA, Mandiri, BNI, BRI, Permata)</li>
                                <li>✓ E-Wallet (GoPay, ShopeePay, OVO)</li>
                                <li>✓ Virtual Account</li>
                                <li>✓ Kartu Kredit/Debit</li>
                                <li>✓ QRIS</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="text-center mb-4">
                    <img src="https://midtrans.com/assets/images/logo/midtrans.svg" alt="Midtrans" class="h-8 mx-auto mb-4">
                    <p class="text-sm text-gray-600">Pembayaran aman dengan teknologi enkripsi Midtrans</p>
                </div>
            </div>

            <button id="pay-button" class="w-full bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white py-4 rounded-lg font-bold text-lg transition shadow-lg flex items-center justify-center space-x-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <span>Bayar Sekarang</span>
            </button>

            <p class="text-xs text-gray-500 text-center mt-4">
                Dengan melanjutkan, Anda menyetujui syarat dan ketentuan Midtrans
            </p>
        </div>
    </div>
</div>

<!-- Midtrans Snap -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script type="text/javascript">
    document.getElementById('pay-button').onclick = function(){
        snap.pay('{{ $snapToken }}', {
            onSuccess: function(result){
                window.location.href = "{{ route('payments.finish') }}?order_id={{ $order->order_number }}";
            },
            onPending: function(result){
                window.location.href = "{{ route('payments.unfinish') }}";
            },
            onError: function(result){
                window.location.href = "{{ route('payments.error') }}";
            },
            onClose: function(){
                alert('Anda menutup popup tanpa menyelesaikan pembayaran');
            }
        });
    };
</script>
@endsection