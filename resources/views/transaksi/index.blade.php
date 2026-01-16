@extends('layouts.app')

@section('content')
    <div class="header">
        <h1 class="page-title">Data Transaksi</h1>
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
            + Buat Transaksi Baru
        </a>
    </div>

    @if(session('success'))
        <div style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Masuk</th>
                        <th>Pelanggan</th>
                        <th>Paket</th>
                        <th>Berat (Kg)</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $transaksi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($transaksi->tanggal_masuk)->format('d M Y') }}</td>
                            <td>{{ $transaksi->pelanggan->nama }}</td>
                            <td>{{ $transaksi->paket->nama_paket }}</td>
                            <td>{{ $transaksi->berat_kg }} kg</td>
                            <td style="font-weight: 600;">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge badge-warning">{{ $transaksi->status }}</span>
                            </td>
                            <td>
                                <!-- Simple Action Logic (Could be expanded) -->
                                <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    @method('PUT')
                                    <!-- Basic toggle or separate form could be better, simplified here -->
                                    <input type="hidden" name="status" value="Selesai">
                                    <button type="submit" class="btn"
                                        style="font-size: 0.8rem; background: #e0f2fe; color: #0284c7;">
                                        Tandai Selesai
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; color: #94a3b8; padding: 2rem;">
                                Belum ada data transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection