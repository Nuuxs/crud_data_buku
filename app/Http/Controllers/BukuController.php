<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Penerbit;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $allBuku = Buku::all();
        return view('buku.index', compact('allBuku'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $penerbit = Penerbit::all();
        $kategori = Kategori::all();
        return view('buku.create', compact('penerbit', 'kategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi
        $validateData = $request->validate([
            'judul' => 'required|max:255',
            'pengarang' => 'required|max:100',
            'tahun_terbit' => 'required|integer',
            'kategori_id' => 'required',
            'penerbit_id' => 'required',
            'linkbaca' => 'nullable|url',
            'file_cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload file cover langsung ke public/cover
        if ($request->hasFile('file_cover')) {
            $file = $request->file('file_cover');
            $namaFile = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('cover'), $namaFile);
            $validateData['cover'] = $namaFile;
        }

        unset($validateData['file_cover']);

        // Simpan data ke database
        Buku::create($validateData);

        return redirect()->route('buku.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Buku $buku)
    {
        return view('buku.show', compact('buku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Buku $buku)
    {
        $penerbit = Penerbit::all();
        $kategori = Kategori::all();
        return view('buku.edit', compact('buku', 'penerbit', 'kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Buku $buku)
    {
        $validateData = $request->validate([
            'judul' => 'required|max:255',
            'pengarang' => 'required|max:100',
            'tahun_terbit' => 'required|integer',
            'kategori_id' => 'required',
            'penerbit_id' => 'required',
            'linkbaca' => 'nullable|url',
            'file_cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('file_cover')) {
            $file = $request->file('file_cover');
            $namaFile = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('cover'), $namaFile);

            // Hapus cover lama jika ada
            if ($request->cover_lama && file_exists(public_path('cover/' . $request->cover_lama))) {
                unlink(public_path('cover/' . $request->cover_lama));
            }

            $validateData['cover'] = $namaFile;
        }

        unset($validateData['file_cover']);

        $buku->update($validateData);

        return redirect()->route('buku.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Buku $buku)
    {
        if ($buku->cover && file_exists(public_path('cover/' . $buku->cover))) {
            unlink(public_path('cover/' . $buku->cover));
        }

        $buku->delete();

        return redirect()->route('buku.index');
    }
}
