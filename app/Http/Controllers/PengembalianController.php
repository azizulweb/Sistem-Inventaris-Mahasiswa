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
            ->orderByDesc('created_at')
            ->get();

        return view('main.admin.pengembalian.index', compact('pengembalians'));
    }

    public function konfirmasi($id)
    {
        $pengembalian = Pengembalian::with('peminjaman.barang.barangDetails', 'peminjaman.user')->findOrFail($id);

        // Update status pengembalian menjadi 'approved'
        $pengembalian->update(['status' => 'approved']);

        // Ambil barang detail yang terkait dan ubah statusnya ke 'Tersedia'
        $barang = $pengembalian->peminjaman->barang;

        $barangDetails = $barang->barangDetails()
            ->where('status', 'Dipinjam')
            ->take($pengembalian->peminjaman->jumlah)
            ->get();

        foreach ($barangDetails as $detail) {
            $detail->update(['status' => 'Tersedia']);
        }

        // ✅ Generate surat bukti pengembalian (PDF)
        $pdf = Pdf::loadView('main.pdf.bukti_pengembalian', [
            'pengembalian' => $pengembalian,
        ]);

        $filename = 'Surat_bukti_pengembalian_' . $pengembalian->peminjaman->kode_peminjaman . '.pdf';
        $path = 'surat/' . $filename;
        $pdf->save(storage_path('app/public/' . $path));

        // Simpan path surat ke kolom surat_bukti
        $pengembalian->update(['surat_bukti' => $path]);

        // Kirim notifikasi ke user
        Notifikasi::create([
            'user_id' => $pengembalian->peminjaman->user_id,
            'pesan' => 'Pengembalian barang anda telah divalidasi oleh admin.',
            'link' => route('pengembalian.user.riwayat'),
        ]);

        return redirect()->back()->with('success', 'Pengembalian berhasil divalidasi.');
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
            'peminjaman_id' => 'required|exists:peminjamans,id',
        ]);

        $peminjaman = Peminjaman::findOrFail($request->peminjaman_id);

        if ($peminjaman->pengembalian) {
            return redirect()->back()->with('error', 'Barang ini sudah diajukan pengembalian.');
        }

        $pengembalian = Pengembalian::create([
            'peminjaman_id' => $peminjaman->id,
            'tanggal_kembali' => now(),
            'status' => 'pending',
        ]);

        // ✅ Kirim notifikasi ke semua admin
        $adminUsers = \App\Models\User::where('role', 'admin')->get(); // Pastikan 'role' adalah kolom role admin

        foreach ($adminUsers as $admin) {
            \App\Models\Notifikasi::create([
                'user_id' => $admin->id,
                'pesan'   => 'Permintaan pengembalian dari ' . $peminjaman->user->username . ' untuk barang "' . $peminjaman->barang->nama_barang . '"',
                'link'    => route('pengembalian.index'), // arahkan ke halaman admrin
            ]);
        }

        // (Opsional) Bisa tetap beri notifikasi ke user sendiri juga jika diperlukan
        // \App\Models\Notifikasi::create([
        //     'user_id' => Auth::id(),
        //     'pesan'   => 'Anda telah mengajukan permintaan pengembalian untuk kode ' . $peminjaman->kode_peminjaman,
        //     'link'    => route('pengembalian.user.index'),
        // ]);

        return redirect()->route('pengembalian.user.index')->with('success', 'Permintaan pengembalian berhasil dikirim.');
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
