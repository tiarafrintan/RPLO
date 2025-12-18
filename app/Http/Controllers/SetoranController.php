<?php

namespace App\Http\Controllers;

use App\Models\Setoran;
use App\Models\Nasabah;
use Illuminate\Http\Request;

class SetoranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Not used; listing is shown in Nasabah detail page
        return redirect()->route('dashboard');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Nasabah $nasabah)
    {
        return view('setorans.create', compact('nasabah'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Nasabah $nasabah)
    {
        $data = $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:Rak Telur,Botol,Kardus,Minyak Jelantah,Buku',
            'satuan' => 'required|in:Liter,Pcs,Kilogram',
            'harga_per_satuan' => 'required|numeric|min:0',
            'jumlah' => 'required|numeric|min:0',
        ]);
        $data['nasabah_id'] = $nasabah->id;
        $data['saldo'] = (float)$data['harga_per_satuan'] * (float)$data['jumlah'];
        Setoran::create($data);
        return redirect()->route('nasabahs.show', $nasabah)->with('success', 'Setoran berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Setoran $setoran)
    {
        return view('setorans.show', compact('setoran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Setoran $setoran)
    {
        return view('setorans.edit', compact('setoran'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Setoran $setoran)
    {
        $data = $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:Rak Telur,Botol,Kardus,Minyak Jelantah,Buku',
            'satuan' => 'required|in:Liter,Pcs,Kilogram',
            'harga_per_satuan' => 'required|numeric|min:0',
            'jumlah' => 'required|numeric|min:0',
        ]);
        $data['saldo'] = (float)$data['harga_per_satuan'] * (float)$data['jumlah'];
        $setoran->update($data);
        return redirect()->route('nasabahs.show', $setoran->nasabah)->with('success', 'Setoran berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Setoran $setoran)
    {
        $nasabah = $setoran->nasabah;
        $setoran->delete();
        return redirect()->route('nasabahs.show', $nasabah)->with('success', 'Setoran berhasil dihapus');
    }
}

