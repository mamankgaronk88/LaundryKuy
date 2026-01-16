<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Paket;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['pelanggan', 'paket'])->latest()->get();
        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::all();
        $pakets = Paket::all();
        return view('transaksi.create', compact('pelanggans', 'pakets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'paket_id' => 'required|exists:paket,id',
            'berat_kg' => 'required|numeric|min:1'
        ]);

        $paket = Paket::findOrFail($request->paket_id);
        $total_bayar = $paket->harga_per_kg * $request->berat_kg;

        Transaksi::create([
            'pelanggan_id' => $request->pelanggan_id,
            'paket_id' => $request->paket_id,
            'berat_kg' => $request->berat_kg,
            'total_bayar' => $total_bayar,
            'tanggal_masuk' => Carbon::now(),
            'status' => 'Proses'
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dibuat. Total: Rp ' . number_format($total_bayar));
    }

    // Optional: Update status
    public function update(Request $request, Transaksi $transaksi)
    {
        $transaksi->update($request->only('status'));
        return back()->with('success', 'Status transaksi diperbarui');
    }
}
