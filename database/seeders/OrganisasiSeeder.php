<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Organisasi;

class OrganisasiSeeder extends Seeder
{
    public function run(): void
    {
        $organisasiData = [
            ['Badan Eksekutif Mahasiswa', 1, 'foto/bem.jpg', 'Badan Eksekutif Mahasiswa sebagai organisasi tertinggi...'],
            ['Himpunan Mahasiswa Sistem Informasi', 2, 'foto/hmsi.jpg', 'Himpunan Mahasiswa sistem Informasi adalah organisasi...'],
            ['Himpunan Mahasiswa Manajemen', 2, 'foto/hmm.jpg', 'Organisasi mahasiswa manajemen...'],
            ['Himpunan Mahasiswa Akutansi', 2, 'foto/hmak.jpg', 'Organisasi mahasiswa akutansi...'],
            ['Himpunan Mahasiswa Teknologi Informasi', 2, 'foto/hmti.jpg', 'Organisasi mahasiswa TI...'],
            ['Himpunan Mahasiswa Software Enginering', 2, 'foto/hmse.jpg', 'Organisasi mahasiswa SE...'],
            ['Kumpulan Anak Seni', 3, 'foto/kuas.jpg', 'Kumpulan Anak Seni adalah organisasi seni...'],
            ['Departemen Olahraga Insan Pembangunan', 3, 'foto/dolip.jpg', 'Organisasi olahraga kampus...'],
            ['Pecinta Alam Insan Pembangunan', 3, 'foto/pealip.jpg', 'Organisasi pecinta alam...'],
            ['Media Informasi Mahasiswa', 3, 'foto/mim.jpg', 'Organisasi media kampus...'],
            ['Lembaga Dakwah Kampus Arroyan', 3, 'foto/ldkarroyan.jpg', 'Organisasi dakwah kampus...'],
            ['Himpunan Mahasiswa Kristen dan Katolik', 3, 'foto/himakip.jpg', 'Organisasi kristen & katolik...'],
            ['Comunity Technology of Information', 3, 'foto/comit.jpg', 'Komunitas teknologi informasi...'],
            ['Kewirausahaan Unipi', 3, 'foto/kwu.jpg', 'Komunitas kewirausahaan...'],
            ['English Club', 3, 'foto/ec.jpg', 'Komunitas belajar bahasa Inggris...'],
            ['Komisi Pemilihan Umum Mahasiswa', 3, 'foto/kpum.jpg', 'Penyelenggara pemilu mahasiswa...'],
        ];

        foreach ($organisasiData as [$nama, $kategori_id, $logo, $deskripsi]) {
            Organisasi::firstOrCreate(
                ['nama_organisasi' => $nama],
                ['kategori_id' => $kategori_id, 'logo' => $logo, 'deskripsi' => $deskripsi]
            );
        }
    }
}
