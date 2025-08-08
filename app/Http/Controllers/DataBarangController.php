<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\DataBarang;
use App\Models\Organisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DataBarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($organisasi_id)
    {
        $organisasi = Organisasi::findOrFail($organisasi_id);
        $barangs = DataBarang::where('organisasi_id', $organisasi_id)->get();

        return view('main.admin.barang.view.index', compact('barangs', 'organisasi'));
    }

    /**
     * Show Data Barang.
     */
    public function create(Request $request)
    {
        $organisasi = Organisasi::findOrFail($request->organisasi_id);
        return view('main.admin.barang.data.create', compact('organisasi'));
    }


    /**
     * Show Data Barang form.*/
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'spesifikasi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'satuan' => 'required|string|in:Buah,Unit,Lusin,Kg,Liter,Pcs,Box,Rim,Set',
            'harga_satuan' => 'required|numeric|min:0',
            'organisasi_id' => 'required|exists:organisasis,id',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('gambar_barang', 'public');
        }

        $validated['quantity'] = 1;
        $validated['harga_total'] = $validated['harga_satuan'] * $validated['quantity'];

        $lastNumber = DataBarang::max('id') ?? 0;
        $nextNumber = $lastNumber + 1;
        $validated['kode_barang'] = 'BRG-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        DataBarang::create($validated);

        return redirect()->route('barang.index', ['organisasi_id' => $request->organisasi_id])
            ->with('success', 'Barang berhasil ditambahkan.');
    }


    public function edit($id)
    {
        $barang = DataBarang::findOrFail($id);
        $organisasi = $barang->organisasi;
        return view('main.admin.barang.data.edit', compact('barang', 'organisasi'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $barang = DataBarang::findOrFail($id);

        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'spesifikasi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'satuan' => 'required|string|in:Buah,Unit,Lusin,Kg,Liter,Pcs,Box,Rim,Set',
            'harga_satuan' => 'required|numeric|min:0',
        ]);

        if ($request->hasFile('gambar')) {
            if ($barang->gambar && Storage::disk('public')->exists($barang->gambar)) {
                Storage::disk('public')->delete($barang->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('gambar_barang', 'public');
        }

        $validated['harga_total'] = $validated['harga_satuan'] * $barang->quantity;

        $barang->update($validated);

        return redirect()->route('barang.index', ['organisasi_id' => $barang->organisasi_id])
            ->with('success', 'Barang berhasil diperbarui.');
    }


    /**
     * Remove the specified resource from storage.
     */

    public function destroy($id)
    {
        $barang = DataBarang::findOrFail($id);
        $organisasi_id = $barang->organisasi_id;
        $barang->delete();

        return redirect()->route('barang.index', ['organisasi_id' => $organisasi_id])
            ->with('success', 'Data barang berhasil dihapus.');
    }
}
