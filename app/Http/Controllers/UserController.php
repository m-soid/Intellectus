<?php

namespace App\Http\Controllers;

use App\Models\buku;
use App\Models\komentar;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = buku::query();

        // kalau ada keyword pencarian
        if ($request->filled('search')) {
            $keyword = $request->input('search');
            $query->where('nama', 'like', "%{$keyword}%")
                ->orWhere('kategori', 'like', "%{$keyword}%")
                ->orWhere('deskripsi', 'like', "%{$keyword}%");
        }

        $buku = $query->orderBy('created_at', 'desc')->get();

        return view('dashboard', compact('buku'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'nama' => 'required|string|max:255',
            'komentar' => 'required|string|max:5000',
        ]);

        $buku = Buku::findOrFail($data['buku_id']);

        DB::transaction(function () use ($data, $buku) {
            Komentar::create([
                'user_id' => auth()->id(),
                'buku_id' => $buku->id,
                'nama' => $data['nama'],
                'komentar' => $data['komentar'],
            ]);
        });

        return redirect()->route('dashboard.show', $buku->id)
        ->with('success', 'Komentar berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        $user =     Auth::user();
        $komentar = komentar::with('buku')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
        $buku = buku::findOrFail($id);
        return view('show', compact('buku', 'user', 'komentar'));
    }
}
