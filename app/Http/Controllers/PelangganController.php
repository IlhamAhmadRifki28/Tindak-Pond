<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        // PERBAIKAN LOGIKA: Chain (sambung) semua query jadi satu
        $pelanggan = Pelanggan::query()
            ->when($search, function ($query, $search) {
                return $query->where('nama', 'like', "%{$search}%")
                             ->orWhere('alamat', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%")
                             ->orWhere('hp', 'like', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(10) // Gunakan paginate, bukan get()
            ->withQueryString(); // Agar search tidak hilang saat pindah halaman

        return view('pelanggan.index', [
            'title' => 'Data Pelanggan',
            // KUNCI PERBAIKAN: Ubah 'index' menjadi 'pelanggan'
            'pelanggan' => $pelanggan 
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pelanggan.create', [
            'title' => 'Tambah Pelanggan'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|max:255',
            'alamat' => 'required|min:3|max:255',
            'email' => 'required|email:dns|max:255',
            'hp' => 'required|min:10|max:13',
        ]);

        Pelanggan::create($validatedData);

        return redirect('/pelanggan')->with('success', 'Data pelanggan berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id); // Gunakan findOrFail agar 404 jika tidak ketemu
        
        return view('pelanggan.edit', [
            'title' => 'Ubah Pelanggan',
            // Saran: Gunakan nama 'pelanggan' agar konsisten, tapi 'edit' juga boleh asal view menyesuaikan
            'pelanggan' => $pelanggan 
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $rules = [
            'nama' => 'required|max:255',
            'alamat' => 'required|min:3|max:255',
            'email' => 'required|email:dns|max:255',
            'hp' => 'required|min:10|max:13',
        ];

        $validatedData = $request->validate($rules);

        Pelanggan::where('id', $id)->update($validatedData);

        return redirect('/pelanggan')->with('success', 'Data pelanggan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->delete();

        return redirect('/pelanggan')->with('success', 'Data pelanggan berhasil dihapus!');
    }
}