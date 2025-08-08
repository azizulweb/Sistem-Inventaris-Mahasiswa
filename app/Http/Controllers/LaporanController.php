<?php

namespace App\Http\Controllers;

use App\Models\Organisasi;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use App\Models\PengajuanBarang;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function barang()
    {
        // Ambil semua organisasi beserta barang masing-masing
        $organisasis = Organisasi::with('barang')->get(); // relasi barang harus sudah dibuat

        return view('main.admin.laporan.barang', compact('organisasis'));
    }

    public function barangPdf()
    {
        $organisasis = Organisasi::with('barang')->get();

        $pdf = Pdf::loadView('main.pdf.laporan_barang', compact('organisasis'))->setPaper('A4', 'potrait');

        return $pdf->download('laporan-data-barang.pdf');
    }

    // Tampilkan halaman laporan (filter waktu + tabel)
    public function peminjamanPengembalian(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $peminjaman = Peminjaman::with('user.organisasi', 'barang')
            ->where('status', 'approved') // ✅ hanya approved
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                $query->whereBetween('tanggal_pinjam', [$startDate, $endDate]);
            })
            ->get();

        $pengembalian = Pengembalian::with('peminjaman.user.organisasi', 'peminjaman.barang')
            ->where('status', 'approved') // ✅ hanya approved
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                $query->whereBetween('tanggal_kembali', [$startDate, $endDate]);
            })
            ->get();

        return view('main.admin.laporan.transaksi', compact('peminjaman', 'pengembalian', 'startDate', 'endDate'));
    }

    // Export ke PDF
    public function exportPeminjamanPengembalianPdf(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        // ✅ Filter status approved untuk peminjaman
        $peminjaman = Peminjaman::with('user.organisasi', 'barang')
            ->where('status', 'approved') // ✅ Tambah ini
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                $query->whereBetween('tanggal_pinjam', [$startDate, $endDate]);
            })
            ->get();

        // ✅ Filter status approved untuk pengembalian
        $pengembalian = Pengembalian::with('peminjaman.user.organisasi', 'peminjaman.barang')
            ->where('status', 'approved') // ✅ Tambah ini
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                $query->whereBetween('tanggal_kembali', [$startDate, $endDate]);
            })
            ->get();

        $pdf = Pdf::loadView('main.pdf.laporan_pinjam_kembali', compact('peminjaman', 'pengembalian', 'startDate', 'endDate'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('Laporan_Peminjaman_Pengembalian.pdf');
    }



    // Tampilkan halaman laporan (filter waktu + tabel)
    public function pengajuan(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $query = PengajuanBarang::with('user.organisasi')
            ->where('status', 'approved'); // ✅ Tambah filter status approved

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        $pengajuan = $query->get();

        return view('main.admin.laporan.pengajuan', compact('pengajuan', 'startDate', 'endDate'));
    }

    // Export ke PDF
    public function exportPengajuanPdf(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $query = PengajuanBarang::with('user.organisasi')
            ->where('status', 'approved');

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        $pengajuan = $query->get();

        $pdf = Pdf::loadView('main.pdf.laporan_pengajuan', compact('pengajuan', 'startDate', 'endDate'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('Laporan_Pengajuan.pdf');
    }
}
