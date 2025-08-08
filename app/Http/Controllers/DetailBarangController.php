<?php

namespace App\Http\Controllers;

use App\Models\DataBarang;
use App\Models\BarangDetail;
use Illuminate\Http\Request;

class DetailBarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function show($barangId)
    {
        $barang = DataBarang::with('barangDetails')->findOrFail($barangId);
        $organisasi_id = $barang->organisasi_id;

        return view('main.admin.barang.view.detail', compact('barang', 'organisasi_id'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($barangId)
    {
        $barang = DataBarang::findOrFail($barangId);
        $organisasi_id = $barang->organisasi_id;

        return view('main.admin.barang.data.detail.create', compact('barang', 'organisasi_id'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:data_barangs,id',
            'kondisi' => 'required',
        ]);

        BarangDetail::create([
            'barang_id' => $request->barang_id,
            'kondisi' => $request->kondisi,
            'status' => $request->status,
        ]);

        return redirect()->route('detail-barang.show', $request->barang_id)
            ->with('success', 'Quantity barang ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($detail_barang)
    {
        $detail = BarangDetail::findOrFail($detail_barang);
        $organisasi_id = $detail->barang->organisasi_id;

        return view('main.admin.barang.data.detail.edit', compact('detail', 'organisasi_id'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $detail_barang = BarangDetail::findOrFail($id);

        $request->validate([
            'kondisi' => 'required|string'
        ]);

        $detail_barang->update([
            'kondisi' => $request->kondisi,
        ]);


        return redirect()->route('detail-barang.show', $detail_barang->barang_id)
            ->with('success', 'Quantity barang diperbarui.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $detail = BarangDetail::findOrFail($id);
        $detail->delete();

        return redirect()->route('detail-barang.show', [
            'detail_barang' => $detail->barang_id
        ])->with('success', 'Quantity barang berhasil dihapus.');
    }
}
