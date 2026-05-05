@extends('layouts.admin')
@section('content')
<h1 class="text-2xl font-bold mb-6">Tambah Produk</h1>
<form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="bg-white rounded-xl shadow p-6 max-w-lg space-y-4">
    @csrf
    <div>
        <label class="block text-sm font-medium mb-1">Nama Barang</label>
        <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" class="w-full border rounded-lg px-3 py-2" required>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Deskripsi</label>
        <textarea name="deskripsi" rows="3" class="w-full border rounded-lg px-3 py-2">{{ old('deskripsi') }}</textarea>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1">Harga (Rp)</label>
            <input type="number" name="harga" value="{{ old('harga') }}" class="w-full border rounded-lg px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Stok</label>
            <input type="number" name="stok" value="{{ old('stok') }}" class="w-full border rounded-lg px-3 py-2" required>
        </div>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Jenis Pembayaran</label>
        <select name="jenis_pembayaran" class="w-full border rounded-lg px-3 py-2">
            <option value="Keduanya">COD & Transfer</option>
            <option value="COD">COD</option>
            <option value="Transfer">Transfer</option>
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Gambar Produk</label>
        <input type="file" name="gambar" accept="image/*" class="w-full border rounded-lg px-3 py-2">
    </div>
    <div class="flex gap-3">
        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
            Simpan
        </button>
        <a href="{{ route('admin.products.index') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300">
            Batal
        </a>
    </div>
</form>
@endsection