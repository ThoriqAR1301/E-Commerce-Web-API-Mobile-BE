@extends('layouts.admin')
@section('content')
<h1 class="text-2xl font-bold mb-6">Daftar Pesanan</h1>
<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-indigo-50 text-indigo-800">
            <tr>
                <th class="px-4 py-3 text-left">Pembeli</th>
                <th class="px-4 py-3 text-left">Produk</th>
                <th class="px-4 py-3 text-left">Jumlah</th>
                <th class="px-4 py-3 text-left">Total</th>
                <th class="px-4 py-3 text-left">Status Kirim</th>
                <th class="px-4 py-3 text-left">Update Status</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($orders as $order)
            <tr>
                <td class="px-4 py-3">{{ $order->user->name }}</td>
                <td class="px-4 py-3">{{ $order->product->nama_barang }}</td>
                <td class="px-4 py-3">{{ $order->jumlah }}</td>
                <td class="px-4 py-3">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                <td class="px-4 py-3">
                    <span class="px-2 py-1 rounded-full text-xs font-medium
                        {{ match($order->orderUpdate?->status) {
                            'Selesai'     => 'bg-green-100 text-green-700',
                            'Pengantaran' => 'bg-blue-100 text-blue-700',
                            'Packing'     => 'bg-yellow-100 text-yellow-700',
                            default       => 'bg-gray-100 text-gray-600'
                        } }}">
                        {{ $order->orderUpdate?->status ?? 'Proses' }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="flex gap-2">
                        @csrf
                        <select name="status" class="border rounded px-2 py-1 text-sm">
                            @foreach(['Proses','Packing','Pengantaran','Selesai'] as $s)
                                <option value="{{ $s }}"
                                    {{ $order->orderUpdate?->status === $s ? 'selected' : '' }}>
                                    {{ $s }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="bg-indigo-600 text-white px-3 py-1 rounded text-sm hover:bg-indigo-700">
                            Simpan
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-4 py-6 text-center text-gray-400">Belum Ada Pesanan</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection