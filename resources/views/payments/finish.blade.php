@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto text-center mt-20 bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-4">Transaksi Selesai </h2>
    <p>Order ID: <strong>{{ $order->order_number ?? 'Tidak ditemukan' }}</strong></p>
    <p>Status Pembayaran: <strong class="text-green-600">{{ ucfirst($status) }}</strong></p>

    <a href="{{ route('orders.index') }}" 
       class="inline-block mt-5 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
       Kembali ke Daftar Pesanan
    </a>
</div>
@endsection
