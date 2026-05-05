<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;


class ProductApiController extends Controller
{
    private function formatProduct($product)
    {
        return [
            'id' => $product->id,
            'nama_barang' => $product->nama_barang,
            'deskripsi' => $product->deskripsi,
            'harga' => $product->harga,
            'stok' => $product->stok,
            'jenis_pembayaran' => $product->jenis_pembayaran,
            'gambar_url' => $product->gambar ? url('storage/' . $product->gambar) : null,
        ];
    }

    public function index()
    {
        $products = Product::where('stok', '>', 0)->latest()->get()->map(fn($p) => $this->formatProduct($p));

        return response()->json(['data' => $products]);
    }

    public function show(Product $product)
    {
        return response()->json(['data' => $this->formatProduct($product)]);
    }
}