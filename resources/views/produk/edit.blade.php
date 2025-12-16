@extends('layouts.main')

@section('container')
<div class="content">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <h3 class="fw-bold mb-2">Edit Produk</h3>
    </div>

    {{-- 
        🚨 PERUBAHAN 1: Tambahkan enctype="multipart/form-data" 
        Tanpa ini, file gambar tidak akan terkirim ke server saat di-update.
    --}}
    <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data" style="max-width: 700px;">
        @csrf
        @method('PUT')

        {{-- Nama Produk --}}
        <div class="mb-3">
            <label for="nama_produk" class="form-label fw-semibold">Nama Produk</label>
            <input 
                type="text" 
                name="nama_produk" 
                id="nama_produk" 
                class="form-control @error('nama_produk') is-invalid @enderror"
                placeholder="Masukkan nama produk"
                value="{{ old('nama_produk', $produk->nama_produk) }}"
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
                placeholder="Masukkan kode produk"
                value="{{ old('kode_produk', $produk->kode_produk) }}"
                required>
            @error('kode_produk')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Kategori Produk --}}
        <div class="mb-3">
            <label for="kategori_id" class="form-label fw-semibold">Katagori Produk</label>
            <select name="katagori_id" id="katagori_id" class="form-select" required>
                <option value="">-- Pilih Katagori --</option>
                    @foreach($katagori as $k)
                <option value="{{ $k->id }}" 
                    {{ $k->id == $produk->katagori_id ? 'selected' : '' }}>
                    {{ $k->nama_katagori }}
                </option>
                    @endforeach
            </select>
            @error('kategori_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Harga Jual --}}
        <div class="mb-3">
            <label for="harga_jual" class="form-label fw-semibold">Harga Jual</label>
            <input 
                type="number" 
                name="harga_jual" 
                id="harga_jual" 
                class="form-control @error('harga_jual') is-invalid @enderror"
                placeholder="Masukkan harga jual"
                value="{{ old('harga_jual', $produk->harga_jual) }}"
                required>
            @error('harga_jual')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- 
            🚨 PERUBAHAN 2: Input Gambar dengan Preview Gambar Lama 
        --}}
        <div class="mb-3">
            <label for="gambar" class="form-label fw-semibold">Gambar Produk</label>
            
            {{-- Logika: Jika ada gambar lama, tampilkan previewnya --}}
            @if($produk->gambar)
                <div class="mb-2 p-2 border rounded d-inline-block">
                    <small class="d-block text-muted mb-1">Gambar Saat Ini:</small>
                    <img src="{{ asset('storage/' . $produk->gambar) }}" alt="Gambar Lama" class="img-fluid" style="max-height: 150px;">
                </div>
            @endif

            <input 
                type="file" 
                name="gambar" 
                id="gambar" 
                class="form-control @error('gambar') is-invalid @enderror">
            <div class="form-text">Biarkan kosong jika tidak ingin mengganti gambar.</div>
            @error('gambar')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Tombol --}}
        <div class="mt-4 text-start">
            <button type="submit" class="btn btn-success px-4 me-2">
                <i class="bi bi-save me-1"></i> Perbarui
            </button>
            {{-- Pastikan parameter $produk ada di sini --}}
            <a href="{{ route('produk.show', $produk) }}" class="btn btn-danger px-4">
                <i class="bi bi-x-circle me-1"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection