<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\OrderUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TransactionApiController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id'       => 'required|exists:products,id',
            'jumlah'           => 'required|integer|min:1',
            'jenis_pembayaran' => 'required|in:COD,Transfer',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stok < $request->jumlah) {
            return response()->json([
                'message' => 'Stok Tidak Mencukupi',
            ], 422);
        }

        $total = $product->harga * $request->jumlah;

        $transaction = Transaction::create([
            'user_id'           => $request->user()->id,
            'product_id'        => $product->id,
            'jumlah'            => $request->jumlah,
            'total_harga'       => $total,
            'status_pembayaran' => 'Pending',
        ]);

        OrderUpdate::create([
            'transaction_id' => $transaction->id,
            'status'         => 'Proses',
        ]);

        $product->decrement('stok', $request->jumlah);

        return response()->json([
            'message'     => 'Pesanan Berhasil Dibuat',
            'transaction' => $transaction,
        ], 201);
    }

    public function history(Request $request)
    {
        $orders = Transaction::with(['product', 'orderUpdate'])->where('user_id', $request->user()->id)->latest()->get()->map(function ($order) {
            return [
                'id' => $order->id,
                'jumlah' => $order->jumlah,
                'total_harga' => $order->total_harga,
                'status_pembayaran' => $order->status_pembayaran,
                'status_pengiriman' => $order->orderUpdate?->status ?? 'Proses',
                'created_at' => $order->created_at->format('d M Y'),
                'product' => [
                    'id'          => $order->product->id,
                    'nama_barang' => $order->product->nama_barang,
                    'harga'       => $order->product->harga,
                    'gambar_url'  => $order->product->gambar ? Storage::url($order->product->gambar) : null,
                ],
            ];
        });

        return response()->json([
            'data' => $orders,
        ]);
    }
}