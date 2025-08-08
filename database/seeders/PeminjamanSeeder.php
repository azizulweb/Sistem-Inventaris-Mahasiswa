<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\DataBarang;
use App\Models\Peminjaman;
use Carbon\Carbon;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        $totalData = 100;      // total record
        $bulanCount = 5;       // 5 bulan terakhir
        $dataPerBulan = intdiv($totalData, $bulanCount);

        // Ambil semua organisasi yang punya user role=anggota
        $orgIds = User::where('role', 'anggota')
            ->whereNotNull('id_organisasi')
            ->select('id_organisasi')
            ->distinct()
            ->pluck('id_organisasi')
            ->take(10) // ambil 5 organisasi teratas
            ->toArray();

        // Ambil barang hanya dari BEM (id=1)
        $barangsBEM = DataBarang::where('organisasi_id', 1)->get();
        if ($barangsBEM->isEmpty()) {
            $this->command->warn('Barang dari BEM (id=1) tidak ditemukan. Seeder Peminjaman dilewati.');
            return;
        }

        // Map organisasi -> users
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
        $counter = 1;
        $statusPool = ['approved','approved','approved','pending','cancelled'];

        for ($m = 0; $m < $bulanCount; $m++) {
            $tanggalBulan = $bulanSekarang->copy()->subMonths($m);

            // 1) Pastikan setiap organisasi dapat minimal 1 peminjaman di bulan ini
            foreach ($validOrgs as $orgId => $users) {
                $user = $users->random();
                $barang = $barangsBEM->random();

                Peminjaman::create([
                    'kode_peminjaman' => 'PNJ-' . str_pad($counter++, 5, '0', STR_PAD_LEFT),
                    'user_id' => $user->id,
                    'barang_id' => $barang->id, // selalu barang BEM
                    'jumlah' => rand(1, 5),
                    'tanggal_pinjam' => $tanggalBulan->copy()->day(rand(1, $tanggalBulan->daysInMonth))->format('Y-m-d'),
                    'lampiran' => 'lampiran/contoh.pdf',
                    'status' => $statusPool[array_rand($statusPool)],
                ]);
            }

            // 2) Isi sisa data di bulan tersebut
            $sisa = max(0, $dataPerBulan - count($validOrgs));
            for ($i = 0; $i < $sisa; $i++) {
                $orgId = array_rand($validOrgs);
                $user = $validOrgs[$orgId]->random();
                $barang = $barangsBEM->random();

                Peminjaman::create([
                    'kode_peminjaman' => 'PNJ-' . str_pad($counter++, 5, '0', STR_PAD_LEFT),
                    'user_id' => $user->id,
                    'barang_id' => $barang->id,
                    'jumlah' => rand(1, 5),
                    'tanggal_pinjam' => $tanggalBulan->copy()->day(rand(1, $tanggalBulan->daysInMonth))->format('Y-m-d'),
                    'lampiran' => 'lampiran/contoh.pdf',
                    'status' => $statusPool[array_rand($statusPool)],
                ]);
            }
        }

        $this->command->info("Seeder Peminjaman selesai: total {$totalData} record dibuat (barang dari BEM, user dari 5 organisasi teratas).");
    }
}

