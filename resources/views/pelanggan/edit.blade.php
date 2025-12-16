@extends('layouts.main')

@section('container')
<div class="content">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <h3 class="fw-bold mb-2">Edit Data Pelanggan</h3>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary mb-2">
            <i class="bi bi-arrow-left-circle me-1"></i> Kembali
        </a>
    </div>

    {{-- FORM EDIT PELANGGAN --}}
    <form action="{{ route('pelanggan.update', $edit->id) }}" method="POST" style="max-width: 700px;">
        @csrf
        @method('PUT')

        {{-- NAMA --}}
        <div class="mb-3">
            <label for="nama" class="form-label fw-semibold">Nama</label>
            <input 
                type="text" 
                name="nama" 
                id="nama" 
                class="form-control @error('nama') is-invalid @enderror"
                placeholder="Masukkan nama"
                value="{{ old('nama', $edit->nama) }}"
                required>
            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- ALAMAT --}}
        <div class="mb-3">
            <label for="alamat" class="form-label fw-semibold">Alamat</label>
            <input 
                type="text" 
                name="alamat" 
                id="alamat" 
                class="form-control @error('alamat') is-invalid @enderror"
                placeholder="Masukkan alamat"
                value="{{ old('alamat', $edit->alamat) }}">
            @error('alamat')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- EMAIL --}}
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email</label>
            <input 
                type="email" 
                name="email" 
                id="email" 
                class="form-control @error('email') is-invalid @enderror"
                placeholder="Masukkan email"
                value="{{ old('email', $edit->email) }}">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- NO HP --}}
        <div class="mb-3">
            <label for="hp" class="form-label fw-semibold">No. Telpon</label>
            <input 
                type="text" 
                name="hp" 
                id="hp" 
                class="form-control @error('hp') is-invalid @enderror"
                placeholder="Masukkan nomor telpon"
                value="{{ old('hp', $edit->hp) }}">
            @error('hp')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- TOMBOL AKSI DI KIRI --}}
        <div class="mt-4 text-start">
            <button type="submit" class="btn btn-success px-4 me-2">
                <i class="bi bi-save me-1"></i> Perbarui
            </button>
            <a href="{{ route('pelanggan.index') }}" class="btn btn-danger px-4">
                <i class="bi bi-x-circle me-1"></i> Batal
            </a>
        </div>

    </form>
</div>
@endsection
