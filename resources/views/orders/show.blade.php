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
                            <td class="py-3">Rp {{ number_format($detail->price, 0.05, ',', '.') }}</td>
                            <td class="py-3">{{ $detail->quantity }}</td>
                            <td class="py-3 text-right">Rp {{ number_format($detail->subtotal, 0.05, ',', '.') }}</td>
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
                        <span>Rp {{ number_format($order->tax, 0.05, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-xl font-bold border-t pt-2">
                        <span>Total:</span>
                        <span>Rp {{ number_format($order->total, 0.05, ',', '.') }}</span>
                    </div>
                </div>
            </div>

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
                <button type="button" id="pay-button" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded font-medium transition inline-block">
                    Bayar Sekarang
                </button>

                <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
                <script>
                document.getElementById('pay-button').addEventListener('click', function () {
                    fetch('/payments/process', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            order_id: '{{ $order->id }}',
                            gross_amount: {{ $order->total }}
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        window.snap.pay(data.snap_token);
                    });
                });
                </script>
            </form>
        </div>
    </div>
</div>
@endsection