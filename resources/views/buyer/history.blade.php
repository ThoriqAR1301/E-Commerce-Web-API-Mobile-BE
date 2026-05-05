@extends('layouts.buyer')
@section('content')
<h1 class="text-2xl font-bold mb-6">Riwayat Belanja</h1>
<div class="space-y-4">
    @forelse($orders as $order)
    <div class="bg-white rounded-xl shadow p-4 flex justify-between items-center">
        <div class="flex gap-4 items-center">
            @if($order->product->gambar)
                <img src="{{ Storage::url($order->product->gambar) }}" class="w-16 h-16 object-cover rounded">
            @endif
            <div>
                <p class="font-medium">{{ $order->product->nama_barang }}</p>
                <p class="text-sm text-gray-500">{{ $order->jumlah }} pcs ·
                    Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    {{ $order->created_at->format('d M Y') }}
                </p>
            </div>
        </div>
        <span class="px-3 py-1 rounded-full text-sm font-medium
            {{ match($order->orderUpdate?->status) {
                'Selesai'     => 'bg-green-100 text-green-700',
                'Pengantaran' => 'bg-blue-100 text-blue-700',
                'Packing'     => 'bg-yellow-100 text-yellow-700',
                default       => 'bg-gray-100 text-gray-600'
            } }}">
            {{ $order->orderUpdate?->status ?? 'Proses' }}
        </span>
    </div>
    @empty
    <div class="text-center text-gray-400 py-16">Belum Ada Pesanan</div>
    @endforelse
@endsection