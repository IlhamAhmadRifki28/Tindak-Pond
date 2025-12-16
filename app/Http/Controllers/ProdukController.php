<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Katagori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    /**
     * Tampilkan daftar produk
     */
    public function index(Request $request)
    {
        // 1. Ambil kata kunci pencarian
        $search = $request->input('search');

        // 2. Query Data dengan Pagination
        $produk = Produk::with('katagori')
            ->when($search, function ($query, $search) {
                return $query->where('nama_produk', 'like', "%{$search}%")
                             ->orWhere('kode_produk', 'like', "%{$search}%");
            })
            ->orderBy('nama_produk', 'asc')
            ->paginate(10) // Batasi 10 produk per halaman
            ->withQueryString(); // Agar search tidak hilang saat pindah halaman

        return view('produk.index', [
            'title' => 'Produk',
            'produk' => $produk
        ]);
    }

    /**
     * Form tambah produk
     */
    public function create()
    {
        $katagori = Katagori::orderBy('nama_katagori', 'asc')->get();

        return view('produk.create', [
            'title' => 'Tambah Produk',
            'katagori' => $katagori
        ]);
    }

    /**
     * Simpan produk baru
     */
    public function store(Request $request)
    {
        // 1. Validasi
        $validatedData = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kode_produk' => 'required|string|max:50|unique:produk',
            'katagori_id' => 'required|exists:katagori,id',
            'harga_jual'  => 'required|numeric|min:0',
            'gambar'      => 'image|file|max:2048', // Maksimal 2MB
        ]);

        // 2. Cek & Simpan Gambar
        if ($request->file('gambar')) {
            // Simpan ke 'storage/app/public/produk-images'
            $validatedData['gambar'] = $request->file('gambar')->store('produk-images', 'public');
        }

        // 3. Simpan ke Database
        Produk::create($validatedData);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Tampilkan Detail Produk
     */
    public function show(Produk $produk)
    {
        $produk->load('katagori');

        return view('produk.show', [
            'title' => 'Detail Produk',
            'produk' => $produk
        ]);
    }

    /**
     * Form edit produk
     */
    public function edit(Produk $produk)
    {
        $katagori = Katagori::orderBy('nama_katagori', 'asc')->get();

        return view('produk.edit', [
            'title' => 'Edit Produk',
            'produk' => $produk,
            'katagori' => $katagori
        ]);
    }

    /**
     * Update produk
     */
    public function update(Request $request, Produk $produk)
    {
        // 1. Validasi
        $rules = [
            'nama_produk' => 'required|string|max:255',
            // Pengecualian unique untuk kode produk milik produk ini sendiri
            'kode_produk' => 'required|string|max:50|unique:produk,kode_produk,' . $produk->id,
            'katagori_id' => 'required|exists:katagori,id',
            'harga_jual'  => 'required|numeric|min:0',
            'gambar'      => 'image|file|max:2048',
        ];

        $validatedData = $request->validate($rules);

        // 2. Cek Upload Gambar Baru
        if ($request->file('gambar')) {
            // Hapus gambar LAMA jika ada
            if ($produk->gambar) {
                Storage::delete($produk->gambar);
            }
            // Simpan gambar BARU
            $validatedData['gambar'] = $request->file('gambar')->store('produk-images', 'public');
        }

        // 3. Update Database
        $produk->update($validatedData);

        return redirect()->route('produk.show', $produk)->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Hapus produk
     */
    public function destroy(Produk $produk)
    {
        // 1. Hapus gambar fisik
        if ($produk->gambar) {
            Storage::delete($produk->gambar);
        }

        // 2. Hapus data di database
        $produk->delete();

        return redirect('/produk')->with('success', 'Produk berhasil dihapus!');
    }
}