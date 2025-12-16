@extends('layouts.main')

@section('container')
<div class="content">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <h3 class="fw-bold mb-2">Data Katagori</h3>
        <a href="{{ route('katagori.create') }}" class="btn btn-primary mb-2">
            <i class="bi bi-plus-circle me-1"></i> Tambah Katagori
        </a>
    </div>

    {{-- Alert sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Tabel Data --}}
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
                <tr class="text-center">
                    <th style="width: 70px;">No</th>
                    <th>Nama Katagori</th>
                    <th style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($katagori as $index => $k)
                <tr class="text-center">
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $k->nama_katagori }}</td>
                    <td>
                        <a href="{{ route('katagori.edit', $k->id) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <form action="{{ route('katagori.destroy', $k->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus katagori ini?')">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">Belum ada katagori</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
