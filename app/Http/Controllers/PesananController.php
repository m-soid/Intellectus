<?php

namespace App\Http\Controllers;

use App\Models\order;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $order = order::with('buku')->get();

        return view('admin.pesanan', compact('order'));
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Ambil order tertentu + relasi produk
        $order = order::with('buku')->findOrFail($id);
        
        return view('admin.show', compact('order'));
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
        $order = Order::findOrFail($id);

        $ValidatedData = request()->validate([
            'status' => 'required|in:Diproses,Dipinjam,Dikembalikan',
        ]);

        $order->update($ValidatedData);
        return redirect('/pesanan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
