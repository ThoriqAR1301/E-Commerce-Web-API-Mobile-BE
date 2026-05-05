@extends('layouts.admin')
@section('content')
<h1 class="text-2xl font-bold mb-6">Edit Produk</h1>
<form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="bg-white rounded-xl shadow p-6 max-w-lg space-y-4">
    @csrf @method('PUT')
    <div>
        <label class="block text-sm font-medium mb-1">Nama Barang</label>
        <input type="text" name="nama_barang" value="{{ old('nama_barang', $product->nama_barang) }}" class="w-full border rounded-lg px-3 py-2" required>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Deskripsi</label>
        <textarea name="deskripsi" rows="3" class="w-full border rounded-lg px-3 py-2">{{ old('deskripsi', $product->deskripsi) }}</textarea>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1">Harga (Rp)</label>
            <input type="number" name="harga" value="{{ old('harga', $product->harga) }}" class="w-full border rounded-lg px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Stok</label>
            <input type="number" name="stok" value="{{ old('stok', $product->stok) }}" class="w-full border rounded-lg px-3 py-2" required>
        </div>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Jenis Pembayaran</label>
        <select name="jenis_pembayaran" class="w-full border rounded-lg px-3 py-2">
            @foreach(['Keduanya','COD','Transfer'] as $opt)
                <option value="{{ $opt }}" {{ $product->jenis_pembayaran === $opt ? 'selected' : '' }}>
                    {{ $opt === 'Keduanya' ? 'COD & Transfer' : $opt }}
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Gambar Baru (Opsional)</label>
        @if($product->gambar)
            <img src="{{ Storage::url($product->gambar) }}" class="w-20 h-20 object-cover rounded mb-2">
        @endif
        <input type="file" name="gambar" accept="image/*" class="w-full border rounded-lg px-3 py-2">
    </div>
    <div class="flex gap-3">
        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
            Update
        </button>
        <a href="{{ route('admin.products.index') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300">
            Batal
        </a>
    </div>
</form>
@endsection