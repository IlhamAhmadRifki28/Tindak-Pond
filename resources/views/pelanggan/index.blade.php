@extends('layouts.main')

@section('container')
<div class="content">

    {{-- HEADER & PENCARIAN --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <h3 class="fw-bold mb-2">Data Pelanggan</h3>
        
        <div class="d-flex gap-2">
            {{-- FORM PENCARIAN PELANGGAN --}}
            <form action="{{ route('pelanggan.index') }}" method="GET" class="d-flex" role="search">
                <div class="input-group">
                    <input 
                        type="text" 
                        name="search" 
                        class="form-control form-control-sm me-2 mb-3" 
                        placeholder="Cari" 
                        value="{{ request('search') }}" 
                        style="width: 180px; height: 32px;">
                    <button class="btn btn-primary mb-2" type="submit">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </form>

            {{-- TOMBOL TAMBAH --}}
            <a href="{{ route('pelanggan.create') }}" class="btn btn-primary mb-2">
                <i class="bi bi-plus-circle me-1"></i> Tambah Pelanggan
            </a>
        </div>
    </div>

    {{-- TABEL DATA PELANGGAN --}}
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle w-100">
            <thead class="table-dark text-center">
                <tr>
                    <th scope="col" style="width: 50px;">No</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Email</th>
                    <th>No. Telpon</th>
                    <th style="width: 15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pelanggan as $p)
                <tr>
                    {{-- Penomoran halaman yang benar --}}
                    <td class="text-center">{{ $pelanggan->firstItem() + $loop->index }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->alamat }}</td>
                    <td>{{ $p->email }}</td>
                    <td>{{ $p->hp }}</td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                            <a href="{{ route('pelanggan.edit', $p->id) }}" class="btn btn-warning btn-sm">Ubah</a>
                            <form action="{{ route('pelanggan.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-3">Data pelanggan tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-end mt-3">
        {{ $pelanggan->links('pagination::bootstrap-5') }}
    </div>

</div>
@endsection