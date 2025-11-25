@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Proses Pembayaran</h1>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Order Summary -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4">Detail Pesanan</h2>
                
                <div class="mb-4 pb-4 border-b">
                    <p class="text-sm text-gray-600">No. Pesanan</p>
                    <p class="font-bold text-lg">{{ $order->order_number }}</p>
                </div>

                <div class="mb-4">
                    <h3 class="font-semibold mb-2">Item Pesanan:</h3>
                    <div class="space-y-2">
                        @foreach($order->orderDetails as $detail)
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
                        <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span>Pajak (10%):</span>
                        <span>Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-xl font-bold border-t pt-2">
                        <span>Total:</span>
                        <span class="text-blue-600">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Payment Form -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4">Metode Pembayaran</h2>

                <form action="{{ route('payments.store') }}" method="POST" id="paymentForm">
                    @csrf
                    <input type="hidden" name="order_id" value="{{ $order->id }}">

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Metode Pembayaran</label>
                        <select name="payment_method" id="paymentMethod" class="w-full border rounded px-3 py-2 @error('payment_method') border-red-500 @enderror" required onchange="togglePaymentFields()">
                            <option value="">Pilih Metode</option>
                            <option value="cash">Cash / Tunai</option>
                            <option value="midtrans">Midtrans (Online Payment)</option>
                        </select>
                        @error('payment_method')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Total Tagihan</label>
                        <div class="text-3xl font-bold text-blue-600 mb-2">
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </div>
                    </div>

                    <!-- Cash Payment Fields -->
                    <div id="cashFields" style="display: none;">
                        <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Jumlah Dibayar</label>
                        <input type="number" 
                               name="paid_amount" 
                               id="paidAmount"
                               value="{{ old('paid_amount', $order->total) }}" 
                               step="1000"
                               class="w-full border rounded px-3 py-2 text-xl font-bold @error('paid_amount') border-red-500 @enderror" 
                               required
                               oninput="calculateChange()">
                        @error('paid_amount')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        
                        <!-- Quick Amount Buttons -->
                        <div class="grid grid-cols-4 gap-2 mt-3">
                            <button type="button" onclick="setPaidAmount({{ $order->total }})" class="bg-gray-200 hover:bg-gray-300 px-3 py-2 rounded text-sm">
                                Pas
                            </button>
                            <button type="button" onclick="setPaidAmount(50000)" class="bg-gray-200 hover:bg-gray-300 px-3 py-2 rounded text-sm">
                                50K
                            </button>
                            <button type="button" onclick="setPaidAmount(100000)" class="bg-gray-200 hover:bg-gray-300 px-3 py-2 rounded text-sm">
                                100K
                            </button>
                            <button type="button" onclick="setPaidAmount(200000)" class="bg-gray-200 hover:bg-gray-300 px-3 py-2 rounded text-sm">
                                200K
                            </button>
                        </div>
                    </div>

                    <div class="mb-4 p-4 bg-green-50 rounded">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700 font-medium">Kembalian:</span>
                            <span id="changeAmount" class="text-2xl font-bold text-green-600">
                                Rp 0
                            </span>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Catatan (Opsional)</label>
                        <textarea name="notes" rows="2" class="w-full border rounded px-3 py-2">{{ old('notes') }}</textarea>
                    </div>

                    <div class="flex gap-4">
                        <button type="submit" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-bold text-lg">
                            Proses Pembayaran
                        </button>
                        <a href="{{ route('orders.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const totalAmount = {{ $order->total }};

function calculateChange() {
    const paidAmount = parseFloat(document.getElementById('paidAmount').value) || 0;
    const change = paidAmount - totalAmount;
    const changeDisplay = document.getElementById('changeAmount');
    
    if (change >= 0) {
        changeDisplay.textContent = 'Rp ' + change.toLocaleString('id-ID');
        changeDisplay.classList.remove('text-red-600');
        changeDisplay.classList.add('text-green-600');
    } else {
        changeDisplay.textContent = 'Kurang: Rp ' + Math.abs(change).toLocaleString('id-ID');
        changeDisplay.classList.remove('text-green-600');
        changeDisplay.classList.add('text-red-600');
    }
}

function setPaidAmount(amount) {
    document.getElementById('paidAmount').value = amount;
    calculateChange();
}

// Calculate on page load
calculateChange();
</script>
@endsection