<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use PDF; // Facade from barryvdh/laravel-dompdf
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TransaksiExport;

class LaporanController extends Controller
{
    public function exportPdf()
    {
        $transaksis = Transaksi::with(['pelanggan', 'paket'])->get();

        $pdf = PDF::loadView('laporan.pdf', compact('transaksis'));
        return $pdf->download('laporan_transaksi.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(new TransaksiExport, 'laporan_transaksi.xlsx');
    }
}
