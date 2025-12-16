<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Pelanggan;
use App\Models\Katagori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Perlu ini untuk fungsi raw query

class DashboardController extends Controller
{
    public function index()
    {
        // 1. DATA KARTU STATISTIK (Tetap)
        $totalPelanggan = Pelanggan::count();
        $totalProduk = Produk::count();
        $totalKatagori = Katagori::count();

        // 2. DATA GRAFIK DONAT (Stok per Kategori) - (Tetap)
        $kategoriData = Katagori::withCount('produk')->get();
        $labelKategori = $kategoriData->pluck('nama_katagori');
        $jumlahProduk = $kategoriData->pluck('produk_count');

        // 3. DATA GRAFIK BATANG (Pelanggan Baru per Bulan) - BARU!
        $tahunIni = date('Y'); // Ambil tahun saat ini (2025)

        // Query: Hitung pelanggan yang created_at-nya tahun ini, dikelompokkan per bulan
        $pelangganPerBulan = Pelanggan::select(
                DB::raw('MONTH(created_at) as bulan'), 
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('created_at', $tahunIni)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan'); // Hasilnya: [1 => 5, 2 => 10, ...] (Bulan => Jumlah)

        // Siapkan array kosong untuk 12 bulan (Jan-Des)
        $dataPelangganBulanan = [];
        
        // Loop dari bulan 1 sampai 12
        for ($i = 1; $i <= 12; $i++) {
            // Jika bulan $i ada datanya, pakai datanya. Jika tidak, isi 0.
            $dataPelangganBulanan[] = $pelangganPerBulan[$i] ?? 0;
        }

        return view('dashboard.index', [
            'title' => 'Dashboard',
            
            // Variabel Kartu
            'totalProduk' => $totalProduk,
            'totalPelanggan' => $totalPelanggan,
            'totalKatagori' => $totalKatagori,

            // Variabel Grafik Donat
            'labelKategori' => $labelKategori,
            'jumlahProduk' => $jumlahProduk,

            // Variabel Grafik Batang (BARU)
            'dataPelangganBulanan' => $dataPelangganBulanan,
            'tahunIni' => $tahunIni
        ]);
    }
}