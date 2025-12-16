<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Produk;
use App\Models\Pelanggan;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Pelanggan::create([
            'nama' => 'Ilham',
            'alamat' => 'Kamal',
            'email' => 'ilham@gmail.com',
            'hp' => '0895412993998',
        ]);
        Pelanggan::create([
            'nama' => 'Ewi Sartika Nduru',
            'alamat' => 'Cengkareng',
            'email' => 'ewi@gmail.com',
            'hp' => '087628738273',
        ]);

        Produk::create([
            'nama_produk' => 'Spanduk',
            'kode_produk' => 'SPNDK',
            'kategori_produk' => 'COM POWER SUPPLY',
            'harga_jual' => 59000,
        ]);
    }
}
