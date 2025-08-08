<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\PengajuanBarang;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class PengajuanBarangController extends Controller
{
    //**Admin
    // TAMPILKAN SEMUA PENGAJUAN (UNTUK ADMIN)
    public function index()
    {
        $pengajuanBarang = PengajuanBarang::with('user.organisasi')
            ->oldest() // ✅ Urutkan berdasarkan tanggal paling lama
            ->paginate(10);

        return view('main.admin.pengajuan.index', compact('pengajuanBarang'));
    }


    // TAMPILKAN DETAIL PENGAJUAN UNTUK ADMIN
    public function show($id)
    {
        $pengajuan = PengajuanBarang::with('organisasi')->findOrFail($id);
        return view('main.admin.pengajuan.show', compact('pengajuan'));
    }

    // VALIDASI / PERUBAHAN STATUS PENGAJUAN
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,cancelled',
        ]);

        $pengajuan = PengajuanBarang::findOrFail($id);
        $pengajuan->status = $request->status;
        $pengajuan->save();

        // === Kirim Notifikasi ke User Pemohon ===
        $pengajuan->user->notifikasis()->create([
            'pesan' => 'Pengajuan barang Anda telah ' . ($request->status == 'approved' ? 'disetujui' : 'ditolak'),
            'link' => route('user.pengajuan.index'),
        ]);

        return redirect()->route('pengajuan_barang.index')
            ->with('success', 'Status pengajuan berhasil diperbarui.');
    }


    //**User

    // TAMPILKAN SEMUA PENGAJUAN OLEH USER SENDIRI
    public function indexUser()
    {
        $pengajuan = PengajuanBarang::with('user.organisasi')
            ->where('user_id', Auth::id())
            ->oldest() // ✅ Urutkan dari pengajuan terlama ke terbaru
            ->paginate(10); // ✅ Tambahkan pagination

        return view('main.user.pengajuan.index', compact('pengajuan'));
    }

    // TAMPILKAN FORM BUAT PENGAJUAN BARU
    public function create()
    {
        return view('main.user.pengajuan.create');
    }

    // SIMPAN DATA PENGAJUAN BARU
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png',
            'spesifikasi' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'satuan' => 'required|string',
            'harga_satuan' => 'required|numeric|min:0'
        ]);

        $fileName = null;
        if ($request->hasFile('gambar')) {
            $fileName = $request->file('gambar')->store('pengajuan_barang', 'public');
        }

        $pengajuan = PengajuanBarang::create([
            'user_id' => Auth::id(),
            'nama_barang' => $request->nama_barang,
            'gambar' => $fileName,
            'spesifikasi' => $request->spesifikasi,
            'quantity' => $request->quantity,
            'satuan' => $request->satuan,
            'harga_satuan' => $request->harga_satuan,
            'harga_total' => $request->quantity * $request->harga_satuan,
            'status' => 'pending',
        ]);

        // === Kirim Notifikasi ke Admin Sarpras ===
        $admin = User::where('role', 'admin')->first();
        if ($admin) {
            $admin->notifikasis()->create([
                'pesan' => 'Pengajuan barang baru dari ' . Auth::user()->username,
                'link' => route('pengajuan_barang.show', $pengajuan->id_pengajuan),
            ]);
        }

        return redirect()->route('user.pengajuan.index')->with('success', 'Pengajuan berhasil dikirim.');
    }
}
