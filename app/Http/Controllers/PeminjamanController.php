<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\DataBarang;
use App\Models\Notifikasi;
use App\Models\Peminjaman;
use App\Models\BarangDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;


class PeminjamanController extends Controller
{
    // Admin
    public function index()
    {
        $peminjaman = Peminjaman::first()->paginate(10);
        return view('main.admin.peminjaman.index', compact('peminjaman'));
    }

    public function show($id)
    {
        $data = Peminjaman::with('user', 'barang')->findOrFail($id);
        return view('main.admin.peminjaman.detail.index', compact('data'));
    }

    //validasi per item
    public function updateStatus(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        // Validasi input status
        $request->validate([
            'status' => 'required|in:approved,cancelled',
        ]);

        $jumlahDipinjam = $peminjaman->jumlah;

        if ($request->status === 'approved') {
            $barang = DataBarang::with(['barangDetails' => function ($query) {
                $query->where('status', 'Tersedia');
            }])->find($peminjaman->barang_id);

            $tersediaDetails = $barang->barangDetails;

            if ($tersediaDetails->count() < $jumlahDipinjam) {
                return back()->with('error', 'Stok barang tidak mencukupi!');
            }

            $detailDipinjam = $tersediaDetails->take($jumlahDipinjam);

            // Update status tiap item
            foreach ($detailDipinjam as $detail) {
                $detail->update(['status' => 'Dipinjam']);
            }

            // ✔️ Generate surat bukti peminjaman (PDF)
            $pdf = Pdf::loadView('main.pdf.bukti_peminjaman', ['peminjaman' => $peminjaman]);
            $filename = 'bukti_peminjaman_' . $peminjaman->kode_peminjaman . '.pdf';
            $pdfPath = 'surat/' . $filename;
            $pdf->save(storage_path('app/public/' . $pdfPath));


            // Update status & simpan surat bukti + ID item
            $peminjaman->update([
                'status' => 'approved',
                'barang_detail_id' => $detailDipinjam->first()->id,
                'surat_bukti' => $pdfPath
            ]);

            // 🔔 Kirim notifikasi ke user
            Notifikasi::create([
                'user_id' => $peminjaman->user_id,
                'pesan' => 'Permintaan peminjaman anda telah dikonfirmasi oleh admin',
                'link' => route('peminjaman.riwayat'),
            ]);

            return back()->with('success', 'Peminjaman barang disetujui!');
        }

        if ($request->status === 'cancelled') {
            $peminjaman->update([
                'status' => 'cancelled'
            ]);

            // 🔔 Kirim notifikasi ke user
            Notifikasi::create([
                'user_id' => $peminjaman->user_id,
                'pesan' => 'Permintaan peminjaman anda telah dibatalkan oleh admin',
                'link' => route('peminjaman.riwayat'),
            ]);

            return back()->with('error', 'Peminjaman barang dibatalkan!');
        }

        return back()->with('error', 'Status tidak valid.');
    }

    //validasi section
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'action' => 'required|in:approved,cancelled',
        ]);

        $status = $request->action;

        $peminjamans = Peminjaman::whereIn('id', $request->ids)
            ->where('status', 'pending')
            ->get();

        $jumlahBerhasil = 0;

        foreach ($peminjamans as $peminjaman) {
            $updateData = ['status' => $status];

            if ($status === 'approved') {
                $barang = DataBarang::with(['barangDetails' => function ($query) {
                    $query->where('status', 'Tersedia');
                }])->find($peminjaman->barang_id);

                $tersediaDetails = $barang->barangDetails;
                if ($tersediaDetails->count() < $peminjaman->jumlah) {
                    continue;
                }

                $detailDipinjam = $tersediaDetails->take($peminjaman->jumlah);

                // Tandai semua barang detail sebagai 'Dipinjam'
                foreach ($detailDipinjam as $detail) {
                    $detail->update(['status' => 'Dipinjam']);
                }

                // Simpan ID item pertama
                $updateData['barang_detail_id'] = $detailDipinjam->first()->id;

                // ✔️ Generate surat peminjaman PDF
                $pdf = Pdf::loadView('main.pdf.bukti_peminjaman', ['peminjaman' => $peminjaman]);
                $filename = 'bukti_peminjaman_' . $peminjaman->kode_peminjaman . '.pdf';
                $pdf->save(storage_path('app/public/surat/' . $filename));

                // Simpan path surat bukti
                $updateData['surat_bukti'] = 'surat/' . $filename;
            }

            // ✅ Simpan semua update sekaligus
            $peminjaman->update($updateData);
            $jumlahBerhasil++;

            // Kirim notifikasi
            Notifikasi::create([
                'user_id' => $peminjaman->user_id,
                'pesan' => "Permintaan peminjaman anda telah " . ($status === 'approved' ? 'disetujui' : 'dibatalkan') . " oleh admin.",
                'link' => route('peminjaman.riwayat'),
            ]);
        }

        if ($jumlahBerhasil > 0) {
            $pesan = $status === 'approved'
                ? 'Peminjaman barang disetujui!'
                : 'Peminjaman barang dibatalkan!';

            $alertType = $status === 'approved' ? 'success' : 'error';
            return back()->with($alertType, $pesan);
        }

        // Jika semua gagal karena stok tidak mencukupi
        return back()->with('info', 'Stok barang tidak mencukupi!');
    }

    //lihat lampiran peminjaman
    public function lihatSurat($id)
    {
        $peminjaman = Peminjaman::with(['user', 'barang'])->findOrFail($id);

        // Cek apakah surat_bukti tersedia
        if (!$peminjaman->surat_bukti || !file_exists(storage_path('app/public/' . $peminjaman->surat_bukti))) {
            return redirect()->back()->with('error', 'Surat bukti peminjaman belum tersedia.');
        }

        // Tampilkan preview PDF di browser
        $pdf = Pdf::loadView('main.pdf.bukti_peminjaman', ['peminjaman' => $peminjaman]);
        return $pdf->stream('Surat_Bukti_Peminjaman_' . $peminjaman->kode_peminjaman . '.pdf');
    }

    //User
    public function indexUser()
    {
        $userId = Auth::id();

        $peminjaman = Peminjaman::with('barang')
            ->where('user_id', $userId)
            ->where('status', 'pending')
            ->orderBy('kode_peminjaman', 'asc')
            ->paginate(10); // ✅ Tambahkan pagination

        return view('main.user.peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        if (Auth::user()->role !== 'anggota') {
            abort(403, 'Hanya anggota yang dapat mengajukan peminjaman.');
        }

        $barangs = DataBarang::where('organisasi_id', 1)->get();
        return view('main.user.peminjaman.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'anggota') {
            abort(403, 'Hanya anggota yang dapat mengajukan peminjaman.');
        }

        $request->validate([
            'barang_id' => 'required|exists:data_barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'lampiran' => 'required|mimes:pdf,doc,docx|max:2048',
        ]);

        // Simpan lampiran
        $lampiranPath = $request->file('lampiran')->store('lampiran', 'public');

        // Cek stok
        $jumlahTersedia = BarangDetail::where('barang_id', $request->barang_id)
            ->where('status', 'Tersedia')
            ->count();

        if ($jumlahTersedia < $request->jumlah) {
            return redirect()->route('peminjaman.indexUser')
                ->with('error', 'Pengajuan Peminjaman gagal, stok barang tidak mencukupi!');
        }

        // Generate kode
        $nomorUrut = Peminjaman::count() + 1;
        $kode = str_pad($nomorUrut, 4, '0', STR_PAD_LEFT);
        $kodePeminjaman = 'PNJ-' . $kode;

        // Simpan data
        $peminjaman = Peminjaman::create([
            'kode_peminjaman' => $kodePeminjaman,
            'user_id' => Auth::id(),
            'barang_id' => $request->barang_id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'lampiran' => $lampiranPath,
            'status' => 'pending'
        ]);

        // Kirim notifikasi ke admin
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Notifikasi::create([
                'user_id' => $admin->id,
                'pesan' => Auth::user()->username . ' telah mengirimkan request booking peminjaman pada ' . $request->tanggal_pinjam,
                'link' => route('peminjaman.detail', ['id' => $peminjaman->id]),
            ]);
        }

        return redirect()->route('peminjaman.indexUser')->with('success', 'Permintaan Peminjaman berhasil diajukan!');
    }

    public function riwayatUser()
    {
        $userId = Auth::id();

        $riwayat = Peminjaman::with('barang')
            ->where('user_id', $userId)
            ->whereIn('status', ['approved', 'cancelled'])
            ->orderBy('kode_peminjaman', 'asc')
            ->paginate(10); // ✅ Tambahkan pagination

        return view('main.user.peminjaman.riwayat', compact('riwayat'));
    }
}
