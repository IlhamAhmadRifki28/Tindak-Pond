@extends('layouts.main')

@section('container')
<div class="content">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h3 class="fw-bold mb-2">Tambah Katagori</h3>
        <a href="{{ route('katagori.index') }}" class="btn btn-secondary mb-2">
            <i class="bi bi-arrow-left-circle"></i> Kembali
        </a>
    </div>

    {{-- Form Tambah Katagori --}}
    <form action="{{ route('katagori.store') }}" method="POST" style="max-width: 600px;">
        @csrf

        <div class="mb-3">
            <label for="nama_katagori" class="form-label fw-semibold">Nama Katagori</label>
            <input 
                type="text" 
                name="nama_katagori" 
                id="nama_katagori" 
                class="form-control @error('nama_katagori') is-invalid @enderror" 
                placeholder="Masukkan Nama Katagori"
                value="{{ old('nama_katagori') }}"
                required>
            @error('nama_katagori')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Tombol Aksi --}}
        <div class="mt-4 d-flex justify-content-start gap-2">
            <button type="submit" class="btn btn-success px-4">
                <i class="bi bi-save me-1"></i> Simpan
            </button>
            <a href="{{ route('katagori.index') }}" class="btn btn-danger px-4">
                <i class="bi bi-x-circle me-1"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection
