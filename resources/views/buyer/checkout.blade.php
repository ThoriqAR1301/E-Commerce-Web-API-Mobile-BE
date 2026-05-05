@extends('layouts.buyer')
@section('content')
<div class="max-w-lg mx-auto bg-white rounded-xl shadow p-6">
    <h1 class="text-2xl font-bold mb-6">Checkout</h1>
    <div class="flex gap-4 mb-6 p-4 bg-gray-50 rounded-lg">
        @if($product->gambar)
            <img src="{{ Storage::url($product->gambar) }}" class="w-20 h-20 object-cover rounded">
        @endif
        <div>
            <p class="font-medium">{{ $product->nama_barang }}</p>
            <p class="text-orange-500 font-bold">
                Rp {{ number_format($product->harga, 0, ',', '.') }}
            </p>
            <p class="text-sm text-gray-400">Stok Tersedia : {{ $product->stok }}</p>
        </div>
    </div>
    <form method="POST" action="{{ route('buyer.checkout.process', $product) }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Jumlah</label>
            <input type="number" name="jumlah" value="1" min="1" max="{{ $product->stok }}" class="w-full border rounded-lg px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Metode Pembayaran</label>
            <select name="jenis_pembayaran" class="w-full border rounded-lg px-3 py-2">
                @if(in_array($product->jenis_pembayaran, ['COD','Keduanya']))
                    <option value="COD">COD (Bayar Di Tempat)</option>
                @endif
                @if(in_array($product->jenis_pembayaran, ['Transfer','Keduanya']))
                    <option value="Transfer">Transfer Bank</option>
                @endif
            </select>
        </div>
        <button type="submit" class="w-full bg-orange-500 text-white py-3 rounded-xl font-bold hover:bg-orange-600">
            Pesan Sekarang
        </button>
    </form>
</div>
@endsection