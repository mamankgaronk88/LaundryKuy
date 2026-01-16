@extends('layouts.app')

@section('content')
    <div class="header">
        <h1 class="page-title">Tambah Pelanggan Baru</h1>
    </div>

    <div class="card">
        <form action="{{ route('pelanggan.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Contoh: Budi Santoso" required>
            </div>

            <div class="form-group">
                <label class="form-label">Nomor HP / WhatsApp</label>
                <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 081234567890" required>
            </div>

            <div class="form-group">
                <label class="form-label">Alamat Lengkap</label>
                <textarea name="alamat" class="form-control" rows="3" placeholder="Contoh: Jl. Mawar No. 12"
                    required></textarea>
            </div>

            <div style="margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Simpan Pelanggan</button>
                <a href="{{ route('pelanggan.index') }}" class="btn"
                    style="background-color: #e2e8f0; margin-left: 1rem;">Batal</a>
            </div>
        </form>
    </div>
@endsection