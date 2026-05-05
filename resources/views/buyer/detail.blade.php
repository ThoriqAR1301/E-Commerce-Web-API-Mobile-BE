@extends('layouts.buyer')
@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow p-6">
    @if($product->gambar)
        <img src="{{ Storage::url($product->gambar) }}" class="w-full h-64 object-cover rounded-lg mb-6">
    @endif
    <h1 class="text-2xl font-bold">{{ $product->nama_barang }}</h1>
    <p class="text-orange-500 text-xl font-bold mt-2">
        Rp {{ number_format($product->harga, 0, ',', '.') }}
    </p>
    <p class="text-gray-500 text-sm mt-1">Stok : {{ $product->stok }} · {{ $product->jenis_pembayaran }}</p>
    <p class="text-gray-700 mt-4">{{ $product->deskripsi }}</p>
    <a href="{{ route('buyer.checkout', $product) }}" class="mt-6 block text-center bg-orange-500 text-white py-3 rounded-xl font-bold hover:bg-orange-600">
        Beli Sekarang
    </a>
</div>
@endsection