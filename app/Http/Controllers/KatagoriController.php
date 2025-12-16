<?php

namespace App\Http\Controllers;

use App\Models\Katagori;
use Illuminate\Http\Request;

class KatagoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $katagori = Katagori::orderBy('nama_katagori', 'asc')->get();
        return view('katagori.index', compact('katagori'), [
            'title' => 'Katagori'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('katagori.create', ['title' => 'Tambah Katagori']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_katagori' => 'required|string|max:255|unique:katagori',
        ]);

        Katagori::create($request->all());
        return redirect()->route('katagori.index')->with('success', 'Katagori berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Katagori $katagori)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Katagori $katagori)
    {
        return view('katagori.edit', [
            'title' => 'Edit Katagori',
            'katagori' => $katagori
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Katagori $katagori)
    {
        $request->validate([
            'nama_katagori' => 'required|string|max:255|unique:katagori,nama_katagori,' . $katagori->id,
        ]);

        $katagori->update($request->all());
        return redirect()->route('katagori.index')->with('success', 'Katagori berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Katagori $katagori)
    {
        $katagori->delete();
        return redirect()->route('katagori.index')->with('success', 'Katagori berhasil dihapus!');
    }
}
