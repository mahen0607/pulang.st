@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Detail Pesanan</h1>
            <a href="{{ route('orders.index') }}" class="text bold text-blue-600 hover:text-blue-900 block text-right">
                < Kembali
            </a>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <!-- Header -->
            <div class="bg-gray-50 px-6 py-4 border-b">
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="text-2xl font-bold">{{ $order->order_number }}</h2>
                        <p class="text-gray-600 mt-1">{{ $order->created_at->format('d F Y, H:i') }}</p>
                    </div>
                    <span class="px-4 py-2 rounded-lg text-sm font-medium bg-{{ $order->statusColor }}-100 text-{{ $order->statusColor }}-800">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
            </div>

            <!-- Customer Info -->
            <div class="px-6 py-4 border-b">
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Pelanggan</p>
                        <p class="font-medium">{{ $order->customer_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tipe Pesanan</p>
                        <p class="font-medium">{{ ucfirst(str_replace('_', ' ', $order->order_type)) }}</p>
                    </div>
                    @if($order->table_number)
                    <div>
                        <p class="text-sm text-gray-600">Nomor Meja</p>
                        <p class="font-medium">{{ $order->table_number }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Order Items -->
            <div class="px-6 py-4">
                <h3 class="font-bold mb-3">Item Pesanan</h3>
                <table class="w-full">
                    <thead class="border-b">
                        <tr class="text-left text-sm text-gray-600">
                            <th class="pb-2">Menu</th>
                            <th class="pb-2">Harga</th>
                            <th class="pb-2">Qty</th>
                            <th class="pb-2 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderDetails as $detail)
                        <tr class="border-b">
                            <td class="py-3">
                                <div>{{ $detail->menu->name }}</div>
                                @if($detail->notes)
                                <div class="text-sm text-gray-500 italic">Note: {{ $detail->notes }}</div>
                                @endif
                            </td>
                            <td class="py-3">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                            <td class="py-3">{{ $detail->quantity }}</td>
                            <td class="py-3 text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Totals -->
            <div class="px-6 py-4 bg-gray-50">
                <div class="max-w-xs ml-auto space-y-2">
                    <div class="flex justify-between">
                        <span>Subtotal:</span>
                        <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if($order->discount > 0)
                    <div class="flex justify-between text-red-600">
                        <span>Diskon:</span>
                        <span>- Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between">
                        <span>Pajak (10%):</span>
                        <span>Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-xl font-bold border-t pt-2">
                        <span>Total:</span>
                        <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Payment Status -->
            @if($order->payment)
            <div class="px-6 py-4 border-t bg-blue-50">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-gray-600">Status Pembayaran:</p>
                        <p class="font-bold text-lg" id="payment-status-text">
                            @if($order->payment->status == 'paid')
                                <span class="text-green-600">✅ LUNAS</span>
                            @elseif($order->payment->status == 'pending')
                                <span class="text-yellow-600">⏳ MENUNGGU</span>
                            @else
                                <span class="text-red-600">❌ BELUM BAYAR</span>
                            @endif
                        </p>
                    </div>
                    @if($order->payment->paid_at)
                    <div class="text-right">
                        <p class="text-sm text-gray-600">Dibayar pada:</p>
                        <p class="font-medium">{{ $order->payment->paid_at->format('d M Y, H:i') }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            @if($order->notes)
            <div class="px-6 py-4 border-t">
                <p class="text-sm text-gray-600">Catatan:</p>
                <p class="mt-1">{{ $order->notes }}</p>
            </div>
            @endif
        </div>

        <!-- Actions -->
        <div class="mt-6 flex gap-4">
            <form action="{{ route('orders.updateStatus', $order) }}" method="POST" class="flex gap-2 items-center">
                @csrf
                @method('PATCH')
                <label class="text-sm font-medium">Update Status:</label>
                <select name="status" class="border rounded px-3 py-2">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded font-medium transition">
                    Update
                </button>
            </form>

            <!-- TOMBOL BAYAR - HANYA MUNCUL JIKA BELUM PAID -->
            @if(!$order->payment || $order->payment->status !== 'paid')
            <button type="button" id="pay-button" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded font-medium transition">
                💳 Bayar Sekarang
            </button>
            @endif
        </div>
    </div>
</div>

<!-- MIDTRANS SNAP JS -->
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" 
    data-client-key="{{ config('midtrans.client_key') }}"></script>

<script>
const orderId = {{ $order->id }};
const payButton = document.getElementById('pay-button');

if (payButton) {
    payButton.addEventListener('click', function() {
        payButton.disabled = true;
        payButton.textContent = 'Loading...';
        
        // Request snap token dari server
        fetch(`/payment/snap/${orderId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Buka Pop-up Midtrans
                window.snap.pay(data.snap_token, {
                    onSuccess: function(result) {
                        console.log('Payment success:', result);
                        alert('Pembayaran Berhasil! ✅');
                        window.location.href = '/orders';
                    },
                    onPending: function(result) {
                        console.log('Payment pending:', result);
                        alert('Pembayaran sedang diproses... ⏳');
                        setTimeout(() => location.reload(), 2000);
                    },
                    onError: function(result) {
                        console.log('Payment error:', result);
                        alert('Terjadi kesalahan! ❌');
                        payButton.disabled = false;
                        payButton.textContent = '💳 Bayar Sekarang';
                    },
                    onClose: function() {
                        console.log('Payment popup closed');
                        payButton.disabled = false;
                        payButton.textContent = '💳 Bayar Sekarang';
                        
                        // Auto check status setelah tutup pop-up
                        setTimeout(() => {
                            fetch(`/payment/check/${orderId}`)
                                .then(res => res.json())
                                .then(d => {
                                    if (d.payment_status === 'paid') {
                                        window.location.href = '/orders';
                                    }
                                });
                        }, 2000);
                    }
                });
            } else {
                alert(data.message || 'Gagal membuat token pembayaran');
                payButton.disabled = false;
                payButton.textContent = '💳 Bayar Sekarang';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan, silakan coba lagi.');
            payButton.disabled = false;
            payButton.textContent = '💳 Bayar Sekarang';
        });
    });
}

// Auto refresh status jika pending (setiap 5 detik)
@if($order->payment && $order->payment->status === 'pending')
setInterval(() => {
    fetch(`/payment/check/${orderId}`)
        .then(res => res.json())
        .then(data => {
            if (data.payment_status === 'paid') {
                location.reload();
            }
        });
}, 5000);
@endif
</script>
@endsection