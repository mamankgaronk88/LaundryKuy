@extends('layouts.app')

@section('content')
    <div class="header">
        <h1 class="page-title">Tambah Paket Baru</h1>
    </div>

    <div class="card">
        <form action="{{ route('paket.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label">Nama Paket</label>
                <input type="text" name="nama_paket" class="form-control" placeholder="Contoh: Cuci Komplit" required>
            </div>

            <div class="form-group">
                <label class="form-label">Harga per Kg (Rp)</label>
                <input type="number" name="harga_per_kg" class="form-control" placeholder="Contoh: 7000" min="0" required>
            </div>

            <div style="margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Simpan Paket</button>
                <a href="{{ route('paket.index') }}" class="btn"
                    style="background-color: #e2e8f0; margin-left: 1rem;">Batal</a>
            </div>
        </form>
    </div>
@endsection