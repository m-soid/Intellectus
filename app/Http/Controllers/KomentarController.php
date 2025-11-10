<?php

namespace App\Http\Controllers;

use App\Models\buku;
use App\Models\komentar;
use DB;
use Illuminate\Http\Request;

class KomentarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'nama' => 'required|string',
            'komentar' => 'required|integer|min:1',
        ]);

        $buku = buku::findOrFail($data['buku_id']);
        $jumlah = (int) $data['jumlah'];

        // Cek stok dulu
        if ($jumlah > $buku->stok) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia!');
        }

        DB::transaction(function () use ($data, $buku) {
            // Buat order
            komentar::create([
                'user_id' => auth()->user()->id,
                'buku_id' => $buku->id,
                'nama' => $data['nama'],
                'komentar' => $data['komentar'],
            ]);
        });

        return redirect()->route('dashboard.index')->with('success', 'New Comment Added');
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
