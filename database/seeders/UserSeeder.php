<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Organisasi;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $organisasis = Organisasi::orderBy('id')->get();

        if ($organisasis->count() < 16) {
            throw new \Exception("Seeder gagal: jumlah organisasi kurang dari 16. Jalankan OrganisasiSeeder terlebih dahulu.");
        }


        $usersData = [
            ['adminsarpras', 'adminsarpras@unipi.test', 'foto/bem.jpg', '085711795092', 'admin', 1],
            ['presma', 'presma@unipi.test',  'foto/bem.jpg', '085700000000', 'presma', 1],
            ['HMSI', 'hmsi@unipi.test', 'foto/hmsi.jpg', '085711795592', 'anggota', 2],
            ['HMM', 'hmm@unipi.test', 'foto/hmm.jpg', '085711715092', 'anggota', 3],
            ['HMAK', 'hmak@unipi.test', 'foto/hmak.jpg', '085721795092', 'anggota', 4],
            ['HMTI', 'hmti@unipi.test', 'foto/hmti.jpg', '089811795092', 'anggota', 5],
            ['HMSE', 'hmse@unipi.test', 'foto/hmse.jpg', '081211795092', 'anggota', 6],
            ['KUAS', 'kuas@unipi.test', 'foto/kuas.jpg', '085711780839', 'anggota', 7],
            ['D_OLIP', 'dolip@unipi.test', 'foto/dolip.jpg', '085712345678', 'anggota', 8],
            ['PEALIP', 'pealip@unipi.test', 'foto/pealip.jpg', '085761795092', 'anggota', 9],
            ['MIM', 'mim@unipi.test', 'foto/mim.jpg', '0898911795092', 'anggota', 10],
            ['LDKARROYAN', 'ldkarroyan@unipi.test', 'foto/ldkarroyan.jpg', '085711005092', 'anggota', 11],
            ['HIMAKIP', 'himakip@unipi.test', 'foto/himakip.jpg', '0812311795092', 'anggota', 12],
            ['COMIT', 'compit@unipi.test', 'foto/comit.jpg', '085711795041', 'anggota', 13],
            ['KWU', 'kwu@unipi.test', 'foto/kwu.jpg', '08381795092', 'anggota', 14],
            ['EC', 'englishclub@unipi.test', 'foto/ec.jpg', '085711090989', 'anggota', 15],
            ['KPUM', 'kpum@unipi.test', 'foto/kpum.jpg', '085713334450', 'anggota', 16],
        ];

        foreach ($usersData as $index => [$username, $email, $foto, $no_wa, $role, $orgIndex]) {
            User::create([
                'username' => $username,
                'npm' => '00000001',
                'email' => $email,
                'password' => bcrypt('password123'),
                'no_wa' => $no_wa,
                'foto' => $foto,
                'role' => $role,
                'kategori_id' => $organisasis[$orgIndex - 1]->kategori_id,
                'id_organisasi' => $organisasis[$orgIndex - 1]->id,
            ]);
        }
    }
}
