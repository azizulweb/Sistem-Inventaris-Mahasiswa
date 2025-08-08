<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Organisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrganisasiController extends Controller
{
    public function index()
    {
        $organisasis = Organisasi::with('kategori')->get();
        return view('main.admin.barang.view.card', compact('organisasis'));
    }

    public function bem()
    {
        $organisasis = Organisasi::whereHas('kategori', function ($q) {
            $q->where('nama_kategori', 'BEM');
        })->get();

        return view('main.admin.barang.view.card', compact('organisasis'));
    }

    public function himpunan()
    {
        $organisasis = Organisasi::whereHas('kategori', function ($q) {
            $q->where('nama_kategori', 'Himpunan');
        })->get();

        return view('main.admin.barang.view.card', compact('organisasis'));
    }

    public function ukm()
    {
        $organisasis = Organisasi::whereHas('kategori', function ($q) {
            $q->where('nama_kategori', 'UKM');
        })->get();

        return view('main.admin.barang.view.card', compact('organisasis'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('main.admin.barang.data.organisasi.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama_organisasi' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'deskripsi' => 'required|string',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('logo-organisasi', 'public');
        }

        Organisasi::create($validated);

        return redirect()->route('organisasi.index')->with('success', 'Organisasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $organisasi = Organisasi::findOrFail($id);
        $kategoris = Kategori::all();
        return view('main.admin.barang.data.organisasi.edit ', compact('organisasi', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $organisasi = Organisasi::findOrFail($id);

        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama_organisasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only('kategori_id', 'nama_organisasi', 'deskripsi');

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('images', 'public');
            $data['logo'] = $logoPath;
        }

        $organisasi->update($data);

        return redirect()->route('organisasi.index')->with('success', 'Data organisasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $organisasi = Organisasi::findOrFail($id);

        // Hapus file logo dari storage jika ada
        if ($organisasi->logo && Storage::disk('public')->exists($organisasi->logo)) {
            Storage::disk('public')->delete($organisasi->logo);
        }

        $organisasi->delete();

        return redirect()->route('organisasi.index')->with('success', 'Data organisasi berhasil dihapus.');
    }
}
