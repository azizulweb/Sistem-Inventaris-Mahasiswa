<?php

use App\Models\Notifikasi;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DataBarangController;
use App\Http\Controllers\OrganisasiController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\DetailBarangController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\PengajuanBarangController;

// Login
Route::get('/login', [AuthController::class, 'loginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Root redirect ke login
Route::get('/', function () {
    return redirect()->route('login.form');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//Dashboard
Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');

// Tandai notifikasi+ sudah dibaca
Route::get('/notifikasi/baca/{id}', function ($id) {
    $notif = Notifikasi::find($id);
    if ($notif && $notif->user_id === Auth::id()) {
        $notif->update(['dibaca' => true]);
    }
});

// Route untuk menampilkan surat bukti peminjaman
Route::get('/peminjaman/surat/{id}', [PeminjamanController::class, 'lihatSurat'])
    ->name('peminjaman.surat');

// Protected routes for both roles |ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {

    //Data Anggota
    Route::resource('anggota', UserController::class);

    // Organisasi
    Route::resource('organisasi', OrganisasiController::class)->except(['show', 'destroy']);
    Route::delete('/organisasi/{id}', [OrganisasiController::class, 'destroy'])->name('organisasi.destroy');
    Route::get('/organisasi/bem', [OrganisasiController::class, 'bem'])->name('organisasi.bem');
    Route::get('/organisasi/himpunan', [OrganisasiController::class, 'himpunan'])->name('organisasi.himpunan');
    Route::get('/organisasi/ukm', [OrganisasiController::class, 'ukm'])->name('organisasi.ukm');

    // Barang - Custom index
    Route::get('/barang/organisasi/{organisasi_id}', [DataBarangController::class, 'index'])->name('barang.index');
    Route::get('/barang/create', [DataBarangController::class, 'create'])->name('barang.create');
    Route::post('/barang', [DataBarangController::class, 'store'])->name('barang.store');
    Route::get('/barang/{barang}/edit', [DataBarangController::class, 'edit'])->name('barang.edit');
    Route::put('/barang/{barang}', [DataBarangController::class, 'update'])->name('barang.update');
    Route::delete('/barang/{barang}', [DataBarangController::class, 'destroy'])->name('barang.destroy');

    // Detail Barang    
    Route::resource('/detail-barang', DetailBarangController::class)->names('detail-barang')->except(['create']);
    Route::get('/detail-barang/{barangId}/create', [DetailBarangController::class, 'create'])->name('detail-barang.create');
    Route::put('/detail-barang/{detail_barang}', [DetailBarangController::class, 'update'])->name('detail-barang.update');


    // Peminjaman Barang Role Admin
    Route::get('/admin-peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.adminIndex');
    Route::get('/detail-peminjaman/{id}', [PeminjamanController::class, 'show'])->name('peminjaman.detail');
    Route::post('/detail-peminjaman/{id}/status', [PeminjamanController::class, 'updateStatus'])->name('peminjaman.updateStatus');
    Route::post('/peminjaman/bulk-update', [PeminjamanController::class, 'bulkUpdate'])->name('peminjaman.bulkUpdate');

    //Pengembalian Barang Role Admin
    //index
    Route::get('/admin-pengembalian', [PengembalianController::class, 'indexAdmin'])->name('pengembalian.index');
    Route::put('/pengembalian/konfirmasi/{id}', [PengembalianController::class, 'konfirmasi'])->name('pengembalian.konfirmasi');
    Route::get('/pengembalian/{id}/validasi', [PengembalianController::class, 'formValidasi'])->name('pengembalian.formValidasi');
    Route::put('/pengembalian/{id}/validasi', [PengembalianController::class, 'konfirmasi'])->name('pengembalian.konfirmasi');


    //Pengajuan Barang
    Route::get('/pengajuan-barang', [PengajuanBarangController::class, 'index'])->name('pengajuan_barang.index');
    Route::get('/pengajuan-barang/{id}', [PengajuanBarangController::class, 'show'])->name('pengajuan_barang.show');
    Route::post('/pengajuan-barang/update-status/{id}', [PengajuanBarangController::class, 'updateStatus'])->name('pengajuan_barang.update_status');
    Route::get('/pengajuan-barang-cetak', [PengajuanBarangController::class, 'cetakPdf'])->name('pengajuan_barang.cetak_pdf');
});


// Protected routes for both roles |USER (anggota)
Route::middleware(['auth', 'role:anggota'])->group(function () {

    // Peminjaman Barang Role User
    Route::get('/peminjaman-user', [PeminjamanController::class, 'indexUser'])->name('peminjaman.indexUser');
    Route::get('/form-peminjaman', [PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/form-peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/riwayat-peminjaman', [PeminjamanController::class, 'riwayatUser'])->name('peminjaman.riwayat');

    // Pengembalian Barang Role User
    Route::get('/pengembalian-user', [PengembalianController::class, 'indexUser'])->name('pengembalian.user.index');
    Route::get('/input-kode', [PengembalianController::class, 'inputKode'])->name('pengembalian.user.inputkode');
    Route::post('/kirim-pengembalian', [PengembalianController::class, 'kirimPengembalian'])->name('pengembalian.user.kirim');
    Route::get('/riwayat-pengembalian', [PengembalianController::class, 'riwayat'])->name('pengembalian.user.riwayat');

    //Pengajuan Barang
    Route::get('/user-pengajuan', [PengajuanBarangController::class, 'indexUser'])->name('user.pengajuan.index');
    Route::get('/user-pengajuan/create', [PengajuanBarangController::class, 'create'])->name('user.pengajuan.create');
    Route::post('/user-pengajuan/store', [PengajuanBarangController::class, 'store'])->name('user.pengajuan.store');
});


Route::middleware('auth')->group(function () {
    //Laporan
    Route::get('/laporan-barang', [LaporanController::class, 'barang'])->name('laporan.barang');
    Route::get('/laporan-barang/pdf', [LaporanController::class, 'barangPdf'])->name('laporan.barang.pdf');

    Route::get('/laporan/peminjaman-pengembalian', [LaporanController::class, 'peminjamanPengembalian'])
        ->name('laporan.peminjaman_pengembalian');

    Route::get('/laporan/peminjaman-pengembalian/pdf', [LaporanController::class, 'exportPeminjamanPengembalianPdf'])
        ->name('laporan.peminjaman_pengembalian.pdf');

    Route::get('/laporan/pengajuan', [LaporanController::class, 'pengajuan'])->name('laporan.pengajuan');
    Route::get('/laporan/pengajuan/pdf', [LaporanController::class, 'exportPengajuanPdf'])->name('laporan.pengajuan.pdf');
});
