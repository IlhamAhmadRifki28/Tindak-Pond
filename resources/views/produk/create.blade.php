@extends('layouts.main')

@section('container')
<div class="content">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <h3 class="fw-bold mb-2">Tambah Produk</h3>
    </div>

    {{-- 
        🚨 PERUBAHAN 1: Tambahkan enctype="multipart/form-data" di tag form 
        Tanpa ini, file tidak akan bisa di-upload!
    --}}
    <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data" style="max-width: 700px;">
        @csrf

        {{-- Nama Produk --}}
        <div class="mb-3">
            <label for="nama_produk" class="form-label fw-semibold">Nama Produk</label>
            <input 
                type="text" 
                name="nama_produk" 
                id="nama_produk" 
                class="form-control @error('nama_produk') is-invalid @enderror"
                placeholder="Masukkan Nama Produk"
                value="{{ old('nama_produk') }}"
                required>
            @error('nama_produk')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Kode Produk --}}
        <div class="mb-3">
            <label for="kode_produk" class="form-label fw-semibold">Kode Produk</label>
            <input 
                type="text" 
                name="kode_produk" 
                id="kode_produk" 
                class="form-control @error('kode_produk') is-invalid @enderror"
                placeholder="Masukkan Kode Produk"
                value="{{ old('kode_produk') }}"
                required>
            @error('kode_produk')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Katagori Produk --}}
        <div class="mb-3">
            <label for="katagori_id" class="form-label fw-semibold">Katagori Produk</label>
            <select name="katagori_id" id="katagori_id" class="form-select" required>
                <option value="">-- Pilih Katagori --</option>
                @foreach($katagori as $k)
                    <option value="{{ $k->id }}">{{ $k->nama_katagori }}</option>
                @endforeach
            </select>
        </div>

        {{-- Harga Jual --}}
        <div class="mb-3">
            <label for="harga_jual" class="form-label fw-semibold">Harga Jual</label>
            <input 
                type="number" 
                name="harga_jual" 
                id="harga_jual" 
                class="form-control @error('harga_jual') is-invalid @enderror"
                placeholder="Masukkan Harga"
                value="{{ old('harga_jual') }}"
                required>
            @error('harga_jual')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- 
            🚨 PERUBAHAN 2: Input untuk Upload Gambar
            Ditaruh setelah Harga Jual dan sebelum tombol Simpan
        --}}
        <div class="mb-3">
            <label for="gambar" class="form-label fw-semibold">Gambar Produk</label>
            <input 
                type="file" 
                name="gambar" 
                id="gambar" 
                class="form-control @error('gambar') is-invalid @enderror">
            <small class="text-muted">Format: JPG, JPEG, PNG. Maks: 2MB</small>
            @error('gambar')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- TOMBOL DI KIRI --}}
        <div class="mt-4 text-start">
            <button type="submit" class="btn btn-success px-4 me-2">
                <i class="bi bi-save me-1"></i> Simpan
            </button>
            <a href="{{ route('produk.index') }}" class="btn btn-danger px-4">
                <i class="bi bi-x-circle me-1"></i> Batal
            </a>
        </div>

    </form>
</div>
@endsection