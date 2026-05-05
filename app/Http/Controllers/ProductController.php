<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang'      => 'required|string|max:255',
            'deskripsi'        => 'nullable|string',
            'harga'            => 'required|numeric|min:0',
            'stok'             => 'required|integer|min:0',
            'gambar'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'jenis_pembayaran' => 'required|in:COD,Transfer,Keduanya',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk Berhasil Ditambahkan');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nama_barang'      => 'required|string|max:255',
            'deskripsi'        => 'nullable|string',
            'harga'            => 'required|numeric|min:0',
            'stok'             => 'required|integer|min:0',
            'gambar'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'jenis_pembayaran' => 'required|in:COD,Transfer,Keduanya',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            if ($product->gambar) {
                Storage::disk('public')->delete($product->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk Berhasil Diperbarui');
    }

    public function destroy(Product $product)
    {
        if ($product->gambar) {
            Storage::disk('public')->delete($product->gambar);
        }

        $product->delete();

        return back()->with('success', 'Produk Berhasil Dihapus');
    }

    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }
}