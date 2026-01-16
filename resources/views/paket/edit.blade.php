@extends('layouts.app')

@section('content')
    <div class="header">
        <h1 class="page-title">Edit Paket</h1>
    </div>

    <div class="card">
        <form action="{{ route('paket.update', $paket->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Nama Paket</label>
                <input type="text" name="nama_paket" class="form-control" value="{{ $paket->nama_paket }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Harga per Kg (Rp)</label>
                <input type="number" name="harga_per_kg" class="form-control" value="{{ $paket->harga_per_kg }}" min="0"
                    required>
            </div>

            <div style="margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Update Paket</button>
                <a href="{{ route('paket.index') }}" class="btn"
                    style="background-color: #e2e8f0; margin-left: 1rem;">Batal</a>
            </div>
        </form>
    </div>
@endsection