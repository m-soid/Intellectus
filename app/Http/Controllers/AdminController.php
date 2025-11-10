<?php

namespace App\Http\Controllers;

use App\Models\buku;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = buku::query();

        // Kalau ada pencarian, filter berdasarkan nama buku
        if ($request->has('search') && $request->search != '') {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        $buku = $query->orderBy('created_at', 'desc')->get();

        return view('admin.index', compact('buku'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.buku.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all()); 
        $ValidatedData = request()->validate([
            'nama' => 'required|string',
            'kategori' => 'required|string|max:16777215',
            'penulis' => 'required|string',
            'bahasa' => 'required|string',
            'asal' => 'required|string',
            'isi' => 'required|string|max:16777215',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|file|mimes:webp,jpeg,png,jpg,giv,svg',
        ]);

        if ($request->hasFile('gambar')) {
            $path = $request -> file('gambar')->store('post-images', 'public');
            $ValidatedData['gambar'] = $path;
        }

        buku::create($ValidatedData);
        return redirect('admin');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $buku = buku::findOrFail($id);
        return view('admin.buku.edit', compact('buku'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $buku = buku::findOrFail($id);

        // dd($request->all()); 
        $ValidatedData = request()->validate([
            'nama' => 'required|string',
            'kategori' => 'required|string',
            'isi' => 'required|string',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|file|mimes:webp,jpeg,png,jpg,giv,svg',
        ]);

        if ($request->hasFile('gambar')) {
            $path = $request -> file('gambar')->store('post-images', 'public');
            $ValidatedData['gambar'] = $path;
        }

        $buku->update($ValidatedData);
        return redirect('admin');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
