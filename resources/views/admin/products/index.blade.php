@extends('layouts.admin')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Manajemen Produk</h1>
    <a href="{{ route('admin.products.create') }}"
       class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
        + Tambah Produk
    </a>
</div>
<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-indigo-50 text-indigo-800">
            <tr>
                <th class="px-4 py-3 text-left">Gambar</th>
                <th class="px-4 py-3 text-left">Nama Barang</th>
                <th class="px-4 py-3 text-left">Harga</th>
                <th class="px-4 py-3 text-left">Stok</th>
                <th class="px-4 py-3 text-left">Pembayaran</th>
                <th class="px-4 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($products as $product)
            <tr>
                <td class="px-4 py-3">
                    @if($product->gambar)
                        <img src="{{ Storage::url($product->gambar) }}" class="w-12 h-12 object-cover rounded">
                    @else
                        <div class="w-12 h-12 bg-gray-100 rounded"></div>
                    @endif
                </td>
                <td class="px-4 py-3 font-medium">{{ $product->nama_barang }}</td>
                <td class="px-4 py-3">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                <td class="px-4 py-3">{{ $product->stok }}</td>
                <td class="px-4 py-3">{{ $product->jenis_pembayaran }}</td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="{{ route('admin.products.edit', $product) }}" class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500">Edit</a>
                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus Produk Ini?')">
                        @csrf @method('DELETE')
                        <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-4 py-6 text-center text-gray-400">Belum Ada Produk</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">{{ $products->links() }}</div>
</div>
@endsection