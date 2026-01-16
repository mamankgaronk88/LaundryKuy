@extends('layouts.app')

@section('content')
    <div class="header">
        <h1 class="page-title">Edit Data Pelanggan</h1>
    </div>

    <div class="card">
        <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" value="{{ $pelanggan->nama }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Nomor HP / WhatsApp</label>
                <input type="text" name="no_hp" class="form-control" value="{{ $pelanggan->no_hp }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Alamat Lengkap</label>
                <textarea name="alamat" class="form-control" rows="3" required>{{ $pelanggan->alamat }}</textarea>
            </div>

            <div style="margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Update Pelanggan</button>
                <a href="{{ route('pelanggan.index') }}" class="btn"
                    style="background-color: #e2e8f0; margin-left: 1rem;">Batal</a>
            </div>
        </form>
    </div>
@endsection