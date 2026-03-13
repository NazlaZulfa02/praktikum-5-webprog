<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $bukus = Buku::latest()->get();
        $editBuku = null;

        if ($request->filled('edit')) {
            $editBuku = Buku::find($request->query('edit'));
        }

        return view('bukus.index', compact('bukus', 'editBuku'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
        ]);

        Buku::create($validated);

        return redirect()->route('bukus.index')->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function update(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
        ]);

        $buku->update($validated);

        return redirect()->route('bukus.index')->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        $buku->delete();

        return redirect()->route('bukus.index')->with('success', 'Data buku berhasil dihapus.');
    }
}
