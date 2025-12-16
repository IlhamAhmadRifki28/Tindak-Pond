@extends('layouts.main')

@section('container')
<div class="content">
    
    {{-- 1. HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Dashboard</h3>
            <p class="text-muted mb-0">Halo {{ auth()->user()->nama }}, selamat datang kembali!</p>
        </div>
        <div class="text-end">
            <span class="text-muted small">{{ date('l, d M Y') }}</span>
        </div>
    </div>

    {{-- 2. KARTU STATISTIK --}}
    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 bg-primary text-white h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50">Total Pelanggan</h6>
                            <h2 class="fw-bold mb-0">{{ $totalPelanggan }}</h2>
                        </div>
                        <div class="bg-white bg-opacity-25 rounded-circle p-3">
                            <i class="bi bi-people-fill fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 bg-success text-white h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50">Total Produk</h6>
                            <h2 class="fw-bold mb-0">{{ $totalProduk }}</h2>
                        </div>
                        <div class="bg-white bg-opacity-25 rounded-circle p-3">
                            <i class="bi bi-box-seam-fill fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 bg-warning text-dark h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-dark-50">Total Kategori</h6>
                            <h2 class="fw-bold mb-0">{{ $totalKatagori }}</h2>
                        </div>
                        <div class="bg-white bg-opacity-25 rounded-circle p-3">
                            <i class="bi bi-tags-fill fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. BAGIAN DUA GRAFIK --}}
    <div class="row g-4 mb-5">
        
        {{-- GRAFIK 1: DONAT (Kiri) --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pt-4 text-center">
                    <h5 class="fw-bold mb-0">Stok per Kategori</h5>
                </div>
                <div class="card-body" style="height: 300px;">
                    <canvas id="chartDonat"></canvas>
                </div>
            </div>
        </div>

        {{-- GRAFIK 2: BATANG (Kanan) --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pt-4 text-center">
                    <h5 class="fw-bold mb-0">Pelanggan Baru ({{ $tahunIni }})</h5>
                </div>
                <div class="card-body" style="height: 300px;">
                    <canvas id="chartBatang"></canvas>
                </div>
            </div>
        </div>

    </div>

</div>

{{-- SCRIPT JAVASCRIPT --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // --- GRAFIK 1: DONAT (Stok Kategori) ---
    const ctxDonat = document.getElementById('chartDonat');
    new Chart(ctxDonat, {
        type: 'doughnut', 
        data: {
            // Data diambil dari Controller PHP
            labels: {!! json_encode($labelKategori) !!},
            datasets: [{
                data: {!! json_encode($jumlahProduk) !!},
                backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#0dcaf0', '#dc3545'],
                borderWidth: 2,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // --- GRAFIK 2: BATANG (Pelanggan Baru) ---
    const ctxBatang = document.getElementById('chartBatang');
    new Chart(ctxBatang, {
        type: 'bar',
        data: {
            // Label Bulan Statis
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'], 
            datasets: [{
                label: 'Pelanggan Baru',
                // 👇 INI BAGIAN PENTING: Data diambil dari Database via PHP
                data: {!! json_encode($dataPelangganBulanan) !!}, 
                backgroundColor: '#0d6efd',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    ticks: { stepSize: 1 } // Agar sumbu Y angkanya bulat (1, 2, 3) bukan desimal
                } 
            }
        }
    });
</script>

@endsection