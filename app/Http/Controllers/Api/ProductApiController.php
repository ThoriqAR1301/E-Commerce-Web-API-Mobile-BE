<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductApiController extends Controller
{
    public function index()
    {
        $products = Product::where('stok', '>', 0)->latest()->get()->map(function ($product) {
            return [
                'id'               => $product->id,
                'nama_barang'      => $product->nama_barang,
                'deskripsi'        => $product->deskripsi,
                'harga'            => $product->harga,
                'stok'             => $product->stok,
                'jenis_pembayaran' => $product->jenis_pembayaran,
                'gambar_url'       => $product->gambar ? Storage::url($product->gambar) : null,
            ];
        });

        return response()->json([
            'data' => $products,
        ]);
    }

    public function show(Product $product)
    {
        return response()->json([
            'data' => [
                'id'               => $product->id,
                'nama_barang'      => $product->nama_barang,
                'deskripsi'        => $product->deskripsi,
                'harga'            => $product->harga,
                'stok'             => $product->stok,
                'jenis_pembayaran' => $product->jenis_pembayaran,
                'gambar_url'       => $product->gambar ? Storage::url($product->gambar) : null,
            ],
        ]);
    }
}