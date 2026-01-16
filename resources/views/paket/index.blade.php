@extends('layouts.app')

@section('content')
    <div class="header">
        <h1 class="page-title">Data Paket Laundry</h1>
        <a href="{{ route('paket.create') }}" class="btn btn-primary">
            + Tambah Paket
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
                        <th width="5%">No</th>
                        <th>Nama Paket</th>
                        <th>Harga / Kg</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pakets as $paket)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td style="font-weight: 500;">{{ $paket->nama_paket }}</td>
                            <td>Rp {{ number_format($paket->harga_per_kg, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('paket.edit', $paket->id) }}"
                                    style="color: #3b82f6; text-decoration: none; margin-right: 0.5rem;">
                                    Edit
                                </a>
                                <form action="{{ route('paket.destroy', $paket->id) }}" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background:none; border:none; color: #ef4444; cursor:pointer;">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: #94a3b8; padding: 2rem;">
                                Belum ada data paket.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection