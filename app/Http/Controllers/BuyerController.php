<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\OrderUpdate;
use Illuminate\Http\Request;

class BuyerController extends Controller
{
    public function home()
    {
        $products = Product::where('stok', '>', 0)->latest()->get();
        return view('buyer.home', compact('products'));
    }

    public function detail(Product $product)
    {
        return view('buyer.detail', compact('product'));
    }

    public function checkout(Product $product)
    {
        return view('buyer.checkout', compact('product'));
    }

    public function processCheckout(Request $request, Product $product)
    {
        $request->validate([
            'jumlah'           => 'required|integer|min:1|max:' . $product->stok,
            'jenis_pembayaran' => 'required|in:COD,Transfer',
        ]);

        $total = $product->harga * $request->jumlah;

        $transaction = Transaction::create([
            'user_id'           => auth()->id(),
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

        return redirect()->route('buyer.history')->with('success', 'Pesanan Berhasil Dibuat!');
    }

    public function history()
    {
        $orders = Transaction::with(['product', 'orderUpdate'])->where('user_id', auth()->id())->latest()->get();

        return view('buyer.history', compact('orders'));
    }

    public function profile()
    {
        return view('buyer.profile', ['user' => auth()->user()]);
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'no_hp'  => 'nullable|string|max:20',
        ]);

        auth()->user()->update($request->only('name', 'alamat', 'no_hp'));

        return back()->with('success', 'Profil Berhasil Diperbarui');
    }
}