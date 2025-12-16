@extends('layouts.main')

@section('container')
<div class="content">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <h3 class="fw-bold mb-2">Tambah Daftar Pelanggan</h3>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary mb-2">
            <i class="bi bi-arrow-left-circle me-1"></i> Kembali
        </a>
    </div>

    {{-- Form di sisi kiri --}}
    <form action="{{ route('pelanggan.store') }}" method="POST" style="max-width: 550px;">
        @csrf

        {{-- Nama --}}
        <div class="mb-3">
            <label for="nama" class="form-label fw-semibold">Nama</label>
            <input 
                type="text" 
                name="nama" 
                id="nama" 
                class="form-control @error('nama') is-invalid @enderror"
                placeholder="Masukkan nama pelanggan"
                value="{{ old('nama') }}"
                required>
            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Alamat --}}
        <div class="mb-3">
            <label for="alamat" class="form-label fw-semibold">Alamat</label>
            <input 
                type="text" 
                name="alamat" 
                id="alamat" 
                class="form-control @error('alamat') is-invalid @enderror"
                placeholder="Masukkan alamat pelanggan"
                value="{{ old('alamat') }}">
            @error('alamat')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Email --}}
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email</label>
            <input 
                type="email" 
                name="email" 
                id="email" 
                class="form-control @error('email') is-invalid @enderror"
                placeholder="Masukkan email pelanggan"
                value="{{ old('email') }}">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Nomor Telpon --}}
        <div class="mb-3">
            <label for="hp" class="form-label fw-semibold">No. Telpon</label>
            <input 
                type="text" 
                name="hp" 
                id="hp" 
                class="form-control @error('hp') is-invalid @enderror"
                placeholder="Masukkan nomor telpon pelanggan"
                value="{{ old('hp') }}">
            @error('hp')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Tombol Simpan dan Batal --}}
        <div class="mt-4 text-start">
            <button class="btn btn-success px-4 me-2" type="submit">
                <i class="bi bi-save me-1"></i> Simpan
            </button>
            <a href="{{ route('pelanggan.index') }}" class="btn btn-danger px-4">
                <i class="bi bi-x-circle me-1"></i> Batal
            </a>
        </div>
    </form>

</div>
@endsection
