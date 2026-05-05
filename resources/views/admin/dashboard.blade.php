@extends('layouts.admin')
@section('page-title', 'Dashboard')
@section('page-sub', 'Ringkasan Data Toko Hari Ini')
@section('content')

<div class="grid grid-cols-3 gap-6 mb-8">
    <div class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-box text-indigo-600 text-xl"></i>
            </div>
            <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 px-2 py-1 rounded-full">Produk</span>
        </div>
        <p class="text-3xl font-bold text-gray-800">{{ $totalProduk }}</p>
        <p class="text-gray-400 text-sm mt-1">Total Produk Terdaftar</p>
    </div>

    <div class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-bag-shopping text-orange-500 text-xl"></i>
            </div>
            <span class="text-xs font-semibold text-orange-600 bg-orange-50 px-2 py-1 rounded-full">Pesanan</span>
        </div>
        <p class="text-3xl font-bold text-gray-800">{{ $totalPesanan }}</p>
        <p class="text-gray-400 text-sm mt-1">Total Pesanan Masuk</p>
    </div>

    <div class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-money-bill-wave text-green-600 text-xl"></i>
            </div>
            <span class="text-xs font-semibold text-green-600 bg-green-50 px-2 py-1 rounded-full">Pendapatan</span>
        </div>
        <p class="text-2xl font-bold text-gray-800">
            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
        </p>
        <p class="text-gray-400 text-sm mt-1">Total Dari Pesanan Lunas</p>
    </div>
</div>

{{-- Quick links --}}
<div class="grid grid-cols-2 gap-6">
    <a href="{{ route('admin.products.create') }}" class="card-hover bg-gradient-to-br from-indigo-600 to-indigo-500 text-white rounded-2xl p-6 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
            <i class="fa-solid fa-plus text-xl"></i>
        </div>
        <div>
            <p class="font-bold text-lg">Tambah Produk</p>
            <p class="text-indigo-200 text-sm">Tambahkan Barang Baru Ke Toko</p>
        </div>
    </a>
    <a href="{{ route('admin.orders') }}" class="card-hover bg-gradient-to-br from-orange-500 to-orange-400 text-white rounded-2xl p-6 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
            <i class="fa-solid fa-list-check text-xl"></i>
        </div>
        <div>
            <p class="font-bold text-lg">Kelola Pesanan</p>
            <p class="text-orange-100 text-sm">Update Status Pengiriman</p>
        </div>
    </a>
</div>
@endsection