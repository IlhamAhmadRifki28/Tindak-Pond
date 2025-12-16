@extends('layouts.main')

@section('container')
<div class="content">

    {{-- HEADER --}}
    <div class="text-center mb-5 mt-4">
        <h3 class="fw-bold">Halo, {{ auth()->user()->nama }} 👋</h3>
        <p class="text-muted">Aktivitas apa yang ingin Anda lakukan?</p>
    </div>

    {{-- GRID TOMBOL (QUICK ACTIONS) --}}
    <div class="row g-3 justify-content-center">

        {{-- 1. Tambah Produk --}}
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('produk.create') }}" class="btn btn-light border shadow-sm w-100 p-3 d-flex align-items-center text-start">
                <div class="bg-primary bg-opacity-10 text-primary rounded p-2 me-3">
                    <i class="bi bi-box-seam fs-4"></i>
                </div>
                <div>
                    <span class="fw-bold d-block">Buat Produk Baru</span>
                    <small class="text-muted">Input stok barang</small>
                </div>
            </a>
        </div>

        {{-- 2. Lihat Produk --}}
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('produk.index') }}" class="btn btn-light border shadow-sm w-100 p-3 d-flex align-items-center text-start">
                <div class="bg-success bg-opacity-10 text-success rounded p-2 me-3">
                    <i class="bi bi-list-ul fs-4"></i>
                </div>
                <div>
                    <span class="fw-bold d-block">Daftar Produk</span>
                    <small class="text-muted">Cek stok & harga</small>
                </div>
            </a>
        </div>

        {{-- 3. Tambah Pelanggan --}}
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('pelanggan.create') }}" class="btn btn-light border shadow-sm w-100 p-3 d-flex align-items-center text-start">
                <div class="bg-warning bg-opacity-10 text-warning rounded p-2 me-3">
                    <i class="bi bi-person-plus fs-4"></i>
                </div>
                <div>
                    <span class="fw-bold d-block">Tambah Pelanggan</span>
                    <small class="text-muted">Registrasi mitra</small>
                </div>
            </a>
        </div>

        {{-- 4. Data Pelanggan --}}
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('pelanggan.index') }}" class="btn btn-light border shadow-sm w-100 p-3 d-flex align-items-center text-start">
                <div class="bg-info bg-opacity-10 text-info rounded p-2 me-3">
                    <i class="bi bi-people fs-4"></i>
                </div>
                <div>
                    <span class="fw-bold d-block">Data Pelanggan</span>
                    <small class="text-muted">Kelola data mitra</small>
                </div>
            </a>
        </div>

        {{-- 5. Kategori --}}
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('katagori.index') }}" class="btn btn-light border shadow-sm w-100 p-3 d-flex align-items-center text-start">
                <div class="bg-danger bg-opacity-10 text-danger rounded p-2 me-3">
                    <i class="bi bi-tags fs-4"></i>
                </div>
                <div>
                    <span class="fw-bold d-block">Kategori Produk</span>
                    <small class="text-muted">Atur jenis barang</small>
                </div>
            </a>
        </div>

        {{-- 6. Logout --}}
        <div class="col-md-6 col-lg-4">
            <form action="/logout" method="post">
                @csrf
                <button type="submit" class="btn btn-light border shadow-sm w-100 p-3 d-flex align-items-center text-start">
                    <div class="bg-secondary bg-opacity-10 text-secondary rounded p-2 me-3">
                        <i class="bi bi-box-arrow-right fs-4"></i>
                    </div>
                    <div>
                        <span class="fw-bold d-block">Logout</span>
                        <small class="text-muted">Keluar sistem</small>
                    </div>
                </button>
            </form>
        </div>

    </div>

</div>
@endsection