<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\DataBarang;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        $totalData    = 100; // total record peminjaman
        $bulanCount   = 5;   // berapa bulan ke belakang
        $dataPerBulan = intdiv($totalData, $bulanCount);

        // Ambil organisasi yang punya anggota
        $orgIds = User::where('role', 'anggota')
            ->whereNotNull('id_organisasi')
            ->select('id_organisasi')
            ->distinct()
            ->pluck('id_organisasi')
            ->take(10)
            ->toArray();

        // Ambil barang dari BEM (id=1)
        $barangsBEM = DataBarang::where('organisasi_id', 1)->get();
        if ($barangsBEM->isEmpty()) {
            $this->command->warn('Barang dari BEM (id=1) tidak ditemukan. Seeder Peminjaman dilewati.');
            return;
        }

        // Mapping organisasi -> user anggota
        $validOrgs = [];
        foreach ($orgIds as $orgId) {
            $users = User::where('role', 'anggota')->where('id_organisasi', $orgId)->get();
            if ($users->isNotEmpty()) {
                $validOrgs[$orgId] = $users;
            }
        }

        if (empty($validOrgs)) {
            $this->command->warn('Tidak ada organisasi yang memiliki anggota untuk dibuat peminjaman.');
            return;
        }

        $bulanSekarang = Carbon::now();
        $counter       = 1;
        $statusPool    = ['approved', 'approved', 'approved', 'pending', 'cancelled'];

        for ($m = 0; $m < $bulanCount; $m++) {
            $tanggalBulan = $bulanSekarang->copy()->subMonths($m);

            // 1) Minimal 1 peminjaman per organisasi
            foreach ($validOrgs as $orgId => $users) {
                $this->createPeminjamanDanPengembalian(
                    $users->random(),
                    $barangsBEM->random(),
                    $tanggalBulan,
                    $statusPool,
                    $counter
                );
            }

            // 2) Sisa data bulan tersebut
            $sisa = max(0, $dataPerBulan - count($validOrgs));
            for ($i = 0; $i < $sisa; $i++) {
                $orgId = array_rand($validOrgs);
                $user  = $validOrgs[$orgId]->random();
                $barang = $barangsBEM->random();

                $this->createPeminjamanDanPengembalian(
                    $user,
                    $barang,
                    $tanggalBulan,
                    $statusPool,
                    $counter
                );
            }
        }

        $this->command->info("Seeder Peminjaman & Pengembalian selesai: total {$totalData} record dibuat.");
    }

    private function createPeminjamanDanPengembalian($user, $barang, $tanggalBulan, $statusPool, &$counter)
    {
        $tanggalPinjam = $tanggalBulan->copy()->day(rand(1, $tanggalBulan->daysInMonth));
        $status = $statusPool[array_rand($statusPool)];

        // Buat Peminjaman
        $peminjaman = Peminjaman::create([
            'kode_peminjaman' => 'PNJ-' . str_pad($counter++, 4, '0', STR_PAD_LEFT),
            'user_id'         => $user->id,
            'barang_id'       => $barang->id,
            'jumlah'          => rand(1, 5),
            'tanggal_pinjam'  => $tanggalPinjam->format('Y-m-d'),
            'batas_kembali'   => $status === 'approved' ? $tanggalPinjam->copy()->addDays(7)->format('Y-m-d') : null,
            'lampiran'        => 'lampiran/contoh.pdf',
            'status'          => $status,
        ]);

        // Jika status approved → buat Pengembalian
        if ($status === 'approved') {
            // Apakah terlambat?
            $isLate = rand(0, 1) === 1;
            if ($isLate) {
                $tanggalKembali = Carbon::parse($peminjaman->batas_kembali)->addDays(rand(1, 5));
                $selisihHari = $tanggalKembali->diffInDays(Carbon::parse($peminjaman->batas_kembali));
                $denda = $selisihHari * 5000;
            } else {
                $tanggalKembali = Carbon::parse($peminjaman->batas_kembali);
                $denda = null;
            }

            // Status pengembalian acak
            $statusPengembalian = rand(0, 1) ? 'approved' : 'pending';

            // Tentukan kondisi barang
            $kondisi = ['aman', 'rusak', 'hilang'][array_rand([0, 1, 2])];

            // Tentukan denda kondisi & keterangan
            $dendaKondisi = null;
            if ($kondisi === 'rusak') {
                $dendaKondisi = rand(20000, 50000);
                $keterangan = 'Terdapat kerusakan pada bagian tertentu.';
            } elseif ($kondisi === 'hilang') {
                $dendaKondisi = rand(100000, 200000);
                $keterangan = 'Barang hilang, perlu diganti.';
            } else {
                $keterangan = 'Barang dikembalikan dengan baik.';
            }

            Pengembalian::create([
                'peminjaman_id'     => $peminjaman->id,
                'tanggal_kembali'   => $tanggalKembali->format('Y-m-d'),
                'status'            => $statusPengembalian,
                'foto_bukti'        => 'foto_pengembalian/' . Str::random(20) . '.jpg',
                'kondisi_barang'    => $kondisi,
                'kode_pengembalian' => 'PGM-' . str_pad($peminjaman->id, 3, '0', STR_PAD_LEFT),
                'denda'             => $denda,
                'denda_kondisi'     => $dendaKondisi,
                'keterangan'        => $keterangan,
            ]);
        }
    }
}
