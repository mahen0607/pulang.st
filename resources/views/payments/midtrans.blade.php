@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-center">Pembayaran via Midtrans</h1>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Order Summary -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4">Detail Pesanan</h2>
                
                <div class="mb-4 pb-4 border-b">
                    <p class="text-sm text-gray-600">No. Pesanan</p>
                    <p class="font-bold text-lg">{{ $payment->order->order_number }}</p>
                </div>

                <div class="mb-4">
                    <h3 class="font-semibold mb-2">Item Pesanan:</h3>
                    <div class="space-y-2">
                        @foreach($payment->order->orderDetails as $detail)
                        <div class="flex justify-between text-sm">
                            <span>{{ $detail->menu->name }} x{{ $detail->quantity }}</span>
                            <span>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="border-t pt-4 space-y-2">
                    <div class="flex justify-between text-sm">
                        <span>Subtotal:</span>
                        <span>Rp {{ number_format($payment->order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span>Pajak (10%):</span>
                        <span>Rp {{ number_format($payment->order->tax, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-xl font-bold border-t pt-2">
                        <span>Total:</span>
                        <span class="text-blue-600">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Payment Instructions -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow p-6 text-white">
                <h2 class="text-2xl font-bold mb-4">💳 Metode Pembayaran</h2>
                
                <div class="space-y-3 mb-6">
                    <div class="flex items-center gap-3 bg-white bg-opacity-20 rounded p-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                        <span>Credit/Debit Card</span>
                    </div>
                    <div class="flex items-center gap-3 bg-white bg-opacity-20 rounded p-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span>Virtual Account</span>
                    </div>
                    <div class="flex items-center gap-3 bg-white bg-opacity-20 rounded p-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                        <span>E-Wallet & QRIS</span>
                    </div>
                </div>

                <p class="text-sm text-blue-100">
                    Pilih metode pembayaran yang Anda inginkan di halaman berikutnya. Transaksi Anda aman dan terenkripsi.
                </p>
            </div>
        </div>

        <!-- Payment Button -->
        <div class="text-center">
            <button id="pay-button" class="bg-green-500 hover:bg-green-600 text-white px-12 py-4 rounded-lg font-bold text-xl shadow-lg transform transition hover:scale-105">
                Bayar Sekarang
            </button>
            <p class="text-sm text-gray-600 mt-4">Dengan klik tombol ini, Anda akan diarahkan ke halaman pembayaran Midtrans</p>
            
            <a href="{{ route('orders.index') }}" class=" text bold inline-block mt-4 text-gray-600 hover:text-gray-800">
                < Kembali ke Daftar Pesanan
            </a>
        </div>
    </div>
</div>

<!-- Midtrans Snap Script -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script type="text/javascript">
    document.getElementById('pay-button').onclick = function(){
        snap.pay('{{ $payment->snap_token }}', {
            onSuccess: function(result){
                window.location.href = "{{ route('payments.checkStatus', $payment) }}";
            },
            onPending: function(result){
                window.location.href = "{{ route('payments.checkStatus', $payment) }}";
            },
            onError: function(result){
                alert('Pembayaran gagal! Silakan coba lagi.');
                console.log(result);
            },
            onClose: function(){
                alert('Anda menutup popup pembayaran tanpa menyelesaikan transaksi');
            }
        });
    };
</script>
@endsection