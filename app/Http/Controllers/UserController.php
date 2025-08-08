<?php

namespace App\Http\Controllers;

use App\Models\User;

use Carbon\Carbon;
use App\Models\Kategori;
use App\Models\Organisasi;
use App\Models\Peminjaman;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class   UserController extends Controller
{
    public function index()
    {
        $users = User::with(['kategori', 'organisasi'])->paginate(10);
        // Ambil data relasi kategori
        return view('main.admin.anggota.index', compact('users'));
    }

    public function dashboard(Request $request)
    {
        // pastikan user terautentikasi
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        // === Siapkan 5 bulan terakhir (urut dari yang paling lama ke terbaru) ===
        $months = collect(range(4, 0))->map(function ($i) {
            return Carbon::now()->subMonths($i)->startOfMonth();
        });

        // Labels (misal: "Apr 2025" atau pakai format lain)
        $labels = $months->map(function ($m) {
            return $m->format('M Y'); // contoh: "Aug 2025"
        })->toArray();

        // Rentang tanggal (awal bulan pertama sampai akhir bulan terakhir)
        $start = $months->first()->copy()->startOfMonth()->toDateString();
        $end   = $months->last()->copy()->endOfMonth()->toDateString();

        // Ambil peminjaman APPROVED dalam rentang tersebut
        $peminjaman = Peminjaman::with('user.organisasi')
            ->where('status', 'approved')
            ->whereBetween('tanggal_pinjam', [$start, $end])
            ->get();

        // Hitung total per organisasi, urut descending, ambil top 5
        $totals = $peminjaman
            ->groupBy(function ($p) {
                return $p->user->organisasi->nama_organisasi ?? 'Lainnya';
            })
            ->map->count()
            ->sortDesc();

        $topOrgs = $totals->keys()->take(5);

        // Warna untuk tiap organisasi (bisa tambah jika perlu)
        $colors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b'];

        // Build datasets (untuk Chart.js: array of objects)
        $datasets = [];
        foreach ($topOrgs as $idx => $orgName) {
            $dataPerMonth = $months->map(function ($m) use ($peminjaman, $orgName) {
                $ym = $m->format('Y-m');
                return $peminjaman->filter(function ($p) use ($orgName, $ym) {
                    $org = $p->user->organisasi->nama_organisasi ?? 'Lainnya';
                    return $org === $orgName && Carbon::parse($p->tanggal_pinjam)->format('Y-m') === $ym;
                })->count();
            })->toArray();

            $datasets[] = [
                'label' => $orgName,
                'data' => $dataPerMonth,
                'backgroundColor' => $colors[$idx % count($colors)],
                'borderWidth' => 1,
            ];
        }

        // Ambil histori peminjaman (7 hari terakhir) status approved
        $historiPeminjaman = Peminjaman::with(['barang', 'barang.organisasi'])
            ->where('status', 'approved')
            ->where('tanggal_pinjam', '>=', Carbon::now()->subDays(7))
            ->orderBy('tanggal_pinjam', 'desc')
            ->take(5)
            ->get();

        // Jika tidak ada organisasi (kosong), datasets akan tetap array kosong
        // Kirim ke view (layout.index adalah view dashboard kamu)
        return view('layout.index', compact('historiPeminjaman', 'labels', 'datasets'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        $organisasis = Organisasi::all(); // ✅ Ambil semua organisasi

        return view('main.admin.anggota.create', compact('kategoris', 'organisasis'));
    }

    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username',
            'npm' => 'required|string|max:50|unique:users,npm',
            'email' => 'required|email|unique:users,email',
            'no_wa' => 'required|string|max:20|unique:users,no_wa',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'kategori_id' => 'required|exists:kategoris,id',
            'id_organisasi' => 'required|exists:organisasis,id', // ⬅️ Tambahkan validasi organisasi
            'role' => 'required|string',
        ]);

        // Proses upload foto jika ada
        $foto = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('foto', 'public');
        }

        // Simpan ke DB
        User::create([
            'username' => $request->username,
            'npm' => $request->npm,
            'email' => $request->email,
            'password' => Hash::make('password123'), // Default password
            'no_wa' => $request->no_wa,
            'foto' => $foto,
            'kategori_id' => $request->kategori_id,
            'id_organisasi' => $request->id_organisasi, // ✅ Simpan organisasi
            'role' => $request->role,
        ]);

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = User::findOrFail($id);
        $kategoris = Kategori::all();
        $organisasis = Organisasi::all();
        return view('main.admin.anggota.edit', compact('data', 'kategoris', 'organisasis'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'npm' => 'required|string|unique:users,npm,' . $id,
            'email' => 'required|email|unique:users,email,' . $id,
            'no_wa' => 'required|string|unique:users,no_wa,' . $id,  // Tambahkan validasi unik
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'role' => 'required|in:admin,anggota',
            'kategori_id' => 'required|exists:kategoris,id',
            'id_organisasi' => 'required|exists:organisasis,id', // ✅ Tambahkan ini
        ]);


        // Ambil data user berdasarkan ID
        $data = User::findOrFail($id);

        // Proses upload foto jika ada
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($data->foto && Storage::disk('public')->exists($data->foto)) {
                Storage::disk('public')->delete($data->foto);
            }

            // Simpan foto baru
            $foto = $request->file('foto')->store('foto', 'public');
            $data->foto = $foto;
        }

        // Update data lainnya
        $data->update([
            'username' => $request->username,
            'npm' => $request->npm,
            'email' => $request->email,
            'no_wa' => $request->no_wa,
            'role' => $request->role,
            'kategori_id' => $request->kategori_id,
            'id_organisasi' => $request->id_organisasi, // <-- Tambah ini
            'foto' => $data->foto ?? $data->getOriginal('foto'),
        ]);

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy($id)
    {
        //Proses Hapus Data
        $data = User::findOrFail($id);
        if ($data->foto && Storage::disk('public')->exists($data->foto)) {
            Storage::disk('public')->delete($data->foto);
        }

        //Data dihapus
        $data->delete();

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil dihapus.');
    }
}
