<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        return Transaksi::with(['user', 'produk'])->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1'
        ]);

        $data['user_id'] = auth()->id();
        $data['total'] = $data['jumlah'] * $request->produk->harga;

        return Transaksi::create($data);
    }

    public function show(Transaksi $transaksi)
    {
        return $transaksi->load(['user', 'produk']);
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $transaksi->update($request->only('jumlah', 'total'));
        return response()->json(['message' => 'Transaksi diupdate', 'data' => $transaksi]);
    }

    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();
        return response()->json(['message' => 'Transaksi dihapus']);
    }
}
