<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class PengembalianController extends Controller
{
    // ==========================
    //           ADMIN
    // ==========================

    public function indexAdmin()
    {
        $pengembalians = Pengembalian::with('peminjaman.user', 'peminjaman.barang')
            ->oldest()
            ->paginate(10);


        return view('main.admin.pengembalian.index', compact('pengembalians'));
    }

    public function konfirmasi(Request $request, $id)
    {
        // Ambil data pengembalian beserta relasinya
        $pengembalian = Pengembalian::with('peminjaman.barang.barangDetails', 'peminjaman.user')
            ->findOrFail($id);

        // Validasi input (denda tidak wajib diisi, karena akan dihitung otomatis jika terlambat)
        $request->validate([
            'kondisi_barang' => 'required|in:aman,rusak,hilang',
            'denda'          => 'nullable|numeric|min:0',
            'denda_kondisi'  => 'nullable|numeric|min:0',
            'keterangan'     => 'required|string'
        ]);

        // Hitung denda otomatis jika lewat batas_kembali
        $dendaOtomatis = 0;
        if ($pengembalian->peminjaman->batas_kembali && $pengembalian->tanggal_kembali) {
            $batas = \Carbon\Carbon::parse($pengembalian->peminjaman->batas_kembali);
            $kembali = \Carbon\Carbon::parse($pengembalian->tanggal_kembali);

            if ($kembali->gt($batas)) {
                $selisihHari = $batas->diffInDays($kembali);
                $tarifPerHari = 5000; // bisa kamu ubah sesuai aturan
                $dendaOtomatis = $selisihHari * $tarifPerHari;
            }
        }

        // Jika admin isi denda manual, pakai itu. Kalau tidak, pakai denda otomatis
        $dendaFinal = $request->filled('denda') ? $request->denda : $dendaOtomatis;

        // Update data pengembalian
        $pengembalian->update([
            'status'         => 'approved',
            'kondisi_barang' => $request->kondisi_barang,
            'denda'          => $dendaFinal,
            'denda_kondisi'  => $request->denda_kondisi,
            'keterangan'     => $request->keterangan
        ]);

        // Jika barang aman → ubah status barang jadi tersedia
        if ($request->kondisi_barang === 'aman') {
            $barangDetails = $pengembalian->peminjaman->barang
                ->barangDetails()
                ->where('status', 'Dipinjam')
                ->take($pengembalian->peminjaman->jumlah)
                ->get();

            foreach ($barangDetails as $detail) {
                $detail->update(['status' => 'Tersedia']);
            }
        }

        // Refresh data supaya field terbaru terbaca di PDF
        $pengembalian->refresh()->load('peminjaman.barang', 'peminjaman.user');

        // Generate PDF bukti pengembalian
        $pdf = Pdf::loadView('main.pdf.bukti_pengembalian', [
            'pengembalian' => $pengembalian,
        ]);

        $filename = 'Surat_bukti_pengembalian_' . $pengembalian->peminjaman->kode_peminjaman . '.pdf';
        $path = 'surat/' . $filename;
        $pdf->save(storage_path('app/public/' . $path));

        // Simpan path surat bukti
        $pengembalian->update(['surat_bukti' => $path]);

        // Kirim notifikasi ke user🔔
        Notifikasi::create([
            'user_id' => $pengembalian->peminjaman->user_id,
            'pesan'   => 'Pengembalian barang anda telah divalidasi oleh admin.',
            'link'    => route('pengembalian.user.riwayat'),
        ]);

        return redirect()->route('pengembalian.index')->with('success', 'Pengembalian berhasil divalidasi.');
    }

    public function formValidasi($id)
    {
        $pengembalian = Pengembalian::with('peminjaman.barang', 'peminjaman.user')->findOrFail($id);
        return view('main.admin.pengembalian.validasi', compact('pengembalian'));
    }

    // ==========================
    //           USER
    // ==========================

    // Tampilkan daftar permintaan pengembalian user
    public function indexUser()
    {
        $userId = Auth::id();

        // Ambil request pengembalian yang belum divalidasi
        $pengembalian = Pengembalian::with('peminjaman.barang')
            ->whereHas('peminjaman', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->where('status', 'pending')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('main.user.pengembalian.index', compact('pengembalian'));
    }

    // Tampilkan form untuk memilih kode peminjaman
    public function inputKode()
    {
        $userId = Auth::id();
        $peminjaman = Peminjaman::where('user_id', $userId)
            ->where('status', 'approved')
            ->doesntHave('pengembalian')
            ->get();

        return view('main.user.pengembalian.inputkode', compact('peminjaman'));
    }

    // Proses pengajuan permintaan pengembalian
    public function kirimPengembalian(Request $request)
    {
        $request->validate([
            'peminjaman_id'   => 'required|exists:peminjamans,id',
            'foto_bukti'      => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'kondisi_barang'  => 'required|in:aman,rusak,hilang'
        ]);

        $peminjaman = Peminjaman::findOrFail($request->peminjaman_id);

        if ($peminjaman->pengembalian) {
            $msg = 'Barang ini sudah diajukan pengembalian.';
            return $request->ajax()
                ? response()->json(['status' => 'error', 'message' => $msg])
                : redirect()->back()->with('error', $msg);
        }

        $fotoPath = $request->file('foto_bukti')->store('foto_pengembalian', 'public');

        $pengembalian = Pengembalian::create([
            'peminjaman_id'  => $peminjaman->id,
            'tanggal_kembali' => now(),
            'status'         => 'pending',
            'foto_bukti'     => $fotoPath,
            'kondisi_barang' => $request->kondisi_barang
        ]);

        $adminUsers = \App\Models\User::where('role', 'admin')->get();
        foreach ($adminUsers as $admin) {
            \App\Models\Notifikasi::create([
                'user_id' => $admin->id,
                'pesan'   => 'Permintaan pengembalian dari ' . $peminjaman->user->username . ' untuk barang "' . $peminjaman->barang->nama_barang . '"',
                'link'    => route('pengembalian.index'),
            ]);
        }

        $msg = 'Permintaan pengembalian berhasil dikirim.';
        return $request->ajax()
            ? response()->json(['status' => 'success', 'message' => $msg])
            : redirect()->route('pengembalian.user.index')->with('success', $msg);
    }

    // Menampilkan riwayat pengembalian yang disetujui
    public function riwayat()
    {
        $userId = Auth::id();

        $pengembalians = Pengembalian::with('peminjaman.barang')
            ->whereHas('peminjaman', fn($q) => $q->where('user_id', $userId))
            ->where('status', 'approved')
            ->orderByDesc('tanggal_kembali')
            ->paginate(10);

        return view('main.user.pengembalian.riwayat', compact('pengembalians'));
    }
}
