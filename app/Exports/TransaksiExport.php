<?php

namespace App\Exports;

use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TransaksiExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Transaksi::with(['pelanggan', 'paket'])->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal Masuk',
            'Nama Pelanggan',
            'Paket Laundry',
            'Berat (Kg)',
            'Total Bayar',
            'Status',
        ];
    }

    public function map($transaksi): array
    {
        return [
            $transaksi->tanggal_masuk,
            $transaksi->pelanggan->nama,
            $transaksi->paket->nama_paket,
            $transaksi->berat_kg,
            $transaksi->total_bayar,
            $transaksi->status,
        ];
    }
}
