@extends('layouts.main')

@section('container')
<div class="content">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <h3 class="fw-bold mb-2">Produk</h3>

        <div class="d-flex align-items-center gap-2 mb-2">
            {{-- Form pencarian --}}
            <form action="{{ route('produk.index') }}" method="GET" class="d-flex align-items-center">
                <input 
                    type="text" 
                    name="search" 
                    class="form-control form-control-sm me-2 mb-2" 
                    placeholder="Cari Produk"
                    value="{{ request('search') }}"
                    style="width: 180px; height: 32px;">
                <button type="submit" class="btn btn-primary mb-2">
                    <i class="bi bi-search"></i> Cari
                </button>
            </form>

            {{-- Tombol tambah produk --}}
            <a href="{{ route('produk.create') }}" class="btn btn-primary mb-2" >
                <i class="bi bi-plus-circle me-1"></i> Tambah Produk
            </a>
        </div>
    </div>

    {{-- Table container --}}
    <div class="table-responsive mt-3">
        <table class="table table-striped table-bordered align-middle w-100">
            <thead class="table-dark text-center">
                <tr>
                    <th scope="col" style="width: 50px;">No</th>
                    <th style="width: 25%">Nama Produk</th>
                    <th style="width: 15%">Kode Produk</th>
                    <th style="width: 25%">Katagori Produk</th>
                    <th style="width: 20%">Harga Jual</th>
                    <th style="width: 15%">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @forelse ($produk as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->nama_produk }}</td>
                    <td>{{ $p->kode_produk }}</td>
                    <td>{{ $p->katagori ? $p->katagori->nama_katagori : '-' }}</td>
                    <td>Rp{{ number_format($p->harga_jual, 0, ',', '.') }}</td>
                    <td class="text-center">
                        <div class="d-inline-flex">
                            {{-- 🚨 TOMBOL VIEW 🚨 --}}
                            <a href="{{ route('produk.show', $p->id) }}" class="btn btn-sm btn-info me-2 text-white" title="Lihat Detail">
                                <i class="bi bi-eye-fill"></i> View
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-3">Belum ada produk yang terdaftar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-end mt-3">
        {{ $produk->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
