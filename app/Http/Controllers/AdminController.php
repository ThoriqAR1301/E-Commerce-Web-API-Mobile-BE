<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use App\Models\OrderUpdate;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalProduk     = Product::count();
        $totalPesanan    = Transaction::count();
        $totalPendapatan = Transaction::where('status_pembayaran', 'Lunas')->sum('total_harga');

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalPesanan',
            'totalPendapatan'
        ));
    }

    public function orders()
    {
        $orders = Transaction::with(['user', 'product', 'orderUpdate'])->latest()->get();

        return view('admin.orders', compact('orders'));
    }

    public function updateStatus(Request $request, Transaction $transaction)
    {
        $request->validate([
            'status' => 'required|in:Proses,Packing,Pengantaran,Selesai',
        ]);

        OrderUpdate::updateOrCreate(
            ['transaction_id' => $transaction->id],
            [
                'status'   => $request->status,
                'catatan'  => $request->catatan ?? null,
            ]
        );

        return back()->with('success', 'Status Pesanan Berhasil Diperbarui');
    }
}