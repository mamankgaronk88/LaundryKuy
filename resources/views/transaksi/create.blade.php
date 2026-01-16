@extends('layouts.app')

@section('content')
    <div class="header">
        <h1 class="page-title">Buat Transaksi Baru</h1>
    </div>

    <div class="card">
        <form action="{{ route('transaksi.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label">Pilih Pelanggan</label>
                <select name="pelanggan_id" class="form-select" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($pelanggans as $pelanggan)
                        <option value="{{ $pelanggan->id }}">{{ $pelanggan->nama }} - {{ $pelanggan->no_hp }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Pilih Paket Laundry</label>
                <select name="paket_id" class="form-select" required>
                    <option value="">-- Pilih Paket --</option>
                    @foreach($pakets as $paket)
                        <option value="{{ $paket->id }}">
                            {{ $paket->nama_paket }} (Rp {{ number_format($paket->harga_per_kg) }} / kg)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Berat Laundry (Kg)</label>
                <input type="number" name="berat_kg" class="form-control" placeholder="Contoh: 3" min="1" step="0.1"
                    required>
            </div>

            <div style="margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
                <a href="{{ route('transaksi.index') }}" class="btn"
                    style="background-color: #e2e8f0; margin-left: 1rem;">Batal</a>
            </div>
        </form>
    </div>
@endsection