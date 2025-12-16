@extends('layouts.main') 

@section('container')
<div class="content">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">{{ $title }}</h3>
        <a href="{{ route('produk.index') }}" class="btn btn-secondary mb-2">
            <i class="bi bi-arrow-left-circle me-1"></i> Kembali
        </a>
    </div>
    
    {{-- 🚨 TAMBAHAN PENTING: Menampilkan Notifikasi Sukses --}}
    @if(session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Informasi Detail Produk</h5>
        </div>
        <div class="card-body">
            
            {{-- 📸 BAGIAN GAMBAR --}}
            <div class="text-center mb-4">
                @if ($produk->gambar)
                    <img src="{{ asset('storage/' . $produk->gambar) }}" 
                         alt="{{ $produk->nama_produk }}" 
                         class="img-fluid rounded shadow-sm" 
                         style="max-height: 350px; border: 1px solid #ddd; padding: 5px;">
                @else
                    <img src="https://via.placeholder.com/400x200?text=Tidak+Ada+Gambar" 
                         alt="No Image" 
                         class="img-fluid rounded opacity-50"
                         style="max-height: 200px;">
                @endif
            </div>
            
            <hr>

            {{-- Informasi Text --}}
            <dl class="row mt-4">
                <dt class="col-sm-4">Nama Produk</dt>
                <dd class="col-sm-8">: {{ $produk->nama_produk }}</dd>

                <dt class="col-sm-4">Kode Produk</dt>
                <dd class="col-sm-8">: {{ $produk->kode_produk }}</dd>
                
                <dt class="col-sm-4">Kategori</dt>
                <dd class="col-sm-8">: 
                    @if ($produk->katagori)
                        <span class="badge bg-secondary">{{ $produk->katagori->nama_katagori }}</span>
                    @else
                        -
                    @endif
                </dd>

                <dt class="col-sm-4">Harga</dt>
                <dd class="col-sm-8">: Rp{{ number_format($produk->harga_jual, 0, ',', '.') }}</dd>

                @if (isset($produk->deskripsi))
                    <dt class="col-sm-4">Deskripsi</dt>
                    <dd class="col-sm-8">: {{ $produk->deskripsi }}</dd>
                @endif
                
                <dt class="col-sm-4">Tanggal Di Buat</dt>
                <dd class="col-sm-8">: {{ $produk->created_at->format('d M Y, H:i') }}</dd>
            </dl>
        </div>
    </div> 

    {{-- Tombol Aksi --}}
    <div class="d-flex justify-content-end gap-2 mt-3">
        <a href="{{ route('produk.edit', $produk->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil-square"></i> Edit Produk
        </a>

        <form action="{{ route('produk.destroy', $produk->id) }}" method="POST" onsubmit="return confirm('APAKAH ANDA YAKIN INGIN MENGHAPUS PRODUK INI?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash3-fill"></i> Hapus Produk
            </button>
        </form>
    </div>

</div>
@endsection