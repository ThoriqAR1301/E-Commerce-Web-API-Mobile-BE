@extends('layouts.buyer')
@section('content')

{{-- Hero Banner --}}
<div class="bg-gradient-to-r from-orange-500 to-orange-400 rounded-2xl p-8 mb-8 text-white flex items-center justify-between">
    <div>
        <p class="text-orange-100 text-sm font-medium mb-1">Halo, {{ auth()->user()->name }} 👋</p>
        <h1 class="text-3xl font-bold mb-2">Temukan Produk<br>Terbaik Untukmu</h1>
        <p class="text-orange-100 text-sm">Belanja Mudah, Cepat & Aman Bersama TokoKu</p>
    </div>
    <div class="text-8xl opacity-20">🛍️</div>
</div>

<div class="flex items-center justify-between mb-6">
    <h2 class="text-xl font-bold text-gray-800">Semua Produk</h2>
    <span class="text-sm text-gray-400">{{ $products->count() }} Produk Tersedia</span>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    @forelse($products as $product)
    <a href="{{ route('buyer.product.detail', $product) }}" class="product-card bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        @if($product->gambar)
            <img src="{{ Storage::url($product->gambar) }}" class="w-full h-44 object-cover">
        @else
            <div class="w-full h-44 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                <i class="fa-solid fa-image text-gray-300 text-4xl"></i>
            </div>
        @endif
        <div class="p-3">
            <p class="font-semibold text-sm text-gray-800 truncate">{{ $product->nama_barang }}</p>
            <p class="text-orange-500 font-bold text-base mt-1">
                Rp {{ number_format($product->harga, 0, ',', '.') }}
            </p>
            <div class="flex items-center justify-between mt-2">
                <span class="text-xs text-gray-400">Stok {{ $product->stok }}</span>
                <span class="text-xs bg-orange-50 text-orange-600 px-2 py-0.5 rounded-full font-medium">
                    {{ $product->jenis_pembayaran }}
                </span>
            </div>
        </div>
    </a>
    @empty
    <div class="col-span-4 text-center py-20">
        <i class="fa-solid fa-box-open text-gray-200 text-6xl mb-4"></i>
        <p class="text-gray-400">Belum Ada Produk Tersedia</p>
    </div>
    @endforelse
</div>
@endsection