@extends('layout.app')
@section('content')

@push('styles')
<style>
    .dark-readonly {
        background-color: #2c2e33 !important; /* Warna latar seperti input lain */
        color: #fff !important; /* Font putih */
        border: 1px solid #2c2e33; /* Border sesuai tema */
    }
</style>
@endpush

    <div class="card">
        <div class="card-header">
            <h4>Validasi Pengembalian</h4>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <strong>Nama Peminjam:</strong> {{ $pengembalian->peminjaman->user->username }} <br>
                <strong>Nama Barang:</strong> {{ $pengembalian->peminjaman->barang->nama_barang }} <br>
                <strong>Jumlah:</strong> {{ $pengembalian->peminjaman->jumlah }} <br>
                <strong>Tanggal Kembali:</strong> {{ $pengembalian->tanggal_kembali }}<br>
                <strong>Batas Kembali:</strong> {{ $pengembalian->peminjaman->batas_kembali ?? '-' }}<br>
            </div>

            <div class="mb-3">
                <strong>Bukti Foto Barang:</strong><br>
                <img src="{{ asset('storage/' . $pengembalian->foto_bukti) }}" width="200">
            </div>

            <div class="mb-3">
                <strong>Kondisi Barang:</strong> <span
                    class="badge badge-info">{{ ucfirst($pengembalian->kondisi_barang) }}</span>
            </div>

            <form action="{{ route('pengembalian.konfirmasi', $pengembalian->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Kondisi Barang</label>
                    <select name="kondisi_barang" class="form-control" required>
                        <option value="">-- Pilih Kondisi --</option>
                        <option value="aman">Aman</option>
                        <option value="rusak">Rusak</option>
                        <option value="hilang">Hilang</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Denda Pengembalian</label>
                    <input type="number" name="denda" id="denda" class="form-control dark-readonly" min="0"
                        readonly>
                </div>
                
                <div class="form-group">
                    <label>Denda Kondisi</label>
                    <input type="number" name="denda_kondisi" id="denda_kondisi" class="form-control dark-readonly" min="0">
                </div>

                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Proses Validasi</button>
                <a href="{{ route('pengembalian.index') }}" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const batasKembali = "{{ $pengembalian->peminjaman->batas_kembali }}";
            const tanggalKembali = "{{ $pengembalian->tanggal_kembali }}";
            const dendaInput = document.getElementById('denda');

            if (batasKembali && tanggalKembali) {
                const batas = new Date(batasKembali);
                const kembali = new Date(tanggalKembali);

                if (kembali > batas) {
                    const selisihHari = Math.ceil((kembali - batas) / (1000 * 60 * 60 * 24));
                    const tarifPerHari = 5000;
                    dendaInput.value = selisihHari * tarifPerHari;
                } else {
                    dendaInput.value = 0;
                }
            }
        });
    </script>
@endpush
