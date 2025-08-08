<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman & Pengembalian Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .kop-container {
            display: flex;
            align-items: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .kop-logo {
            flex: 0 0 20%;
            text-align: left;
        }
        .kop-logo img {
            width: 80px;
            height: auto;
        }
        .kop-text {
            flex: 0 0 80%;
            text-align: center;
        }
        .kop-text h2, .kop-text h3 {
            margin: 0;
            padding: 0;
        }
        .kop-text small {
            font-size: 10px;
        }
        .periode {
            background-color: #ffffff;
            border: 1px solid #000;
            display: inline-block;
            padding: 5px 10px;
            margin: 10px 0 20px 0;
        }
        h5 {
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .ttd {
            margin-top: 50px;
            width: 100%;
        }
        .ttd td {
            text-align: center;
            vertical-align: top;
            padding-top: 20px;
        }
    </style>
</head>
<body>

    {{-- Kop Surat --}}
    <div class="kop-container">
        <div class="kop-logo">
            <img src="{{ public_path('images/logo/logo_unipi (1).jpg') }}" alt="Logo">
        </div>
        <div class="kop-text">
            <h2>BADAN EKSEKUTIF MAHASISWA</h2>
            <h3>UNIVERSITAS INSAN PEMBANGUNAN INDONESIA</h3>
            <small>Sekretariat: BEM Universitas Insan Pembangunan Indonesia</small><br>
            <small>Jl. Raya Serang KM. 10 Bitung - Tangerang Telp. (021) 59492836</small><br>
            <small>Email: bemipofficial@gmail.com</small>
        </div>
    </div>

    <h4 align="center">LAPORAN PEMINJAMAN & PENGEMBALIAN BARANG</h4>

    {{-- Periode --}}
    @if(request('start_date') && request('end_date'))
        <div class="periode">
            Periode: {{ date('d-m-Y', strtotime(request('start_date'))) }} s/d {{ date('d-m-Y', strtotime(request('end_date'))) }}
        </div>
    @endif

    {{-- === Tabel Peminjaman === --}}
    <h5>Data Peminjaman</h5>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Peminjam</th>
                <th>Organisasi</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Tanggal Pinjam</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjaman as $pinjam)
                <tr>
                    <td>{{ $pinjam->kode_peminjaman }}</td>
                    <td>{{ $pinjam->user->username }}</td>
                    <td>{{ $pinjam->user->organisasi->nama_organisasi ?? '-' }}</td>
                    <td>{{ $pinjam->barang->nama_barang ?? '-' }}</td>
                    <td>{{ $pinjam->jumlah }}</td>
                    <td>{{ $pinjam->tanggal_pinjam }}</td>
                </tr>
            @empty
                <tr><td colspan="7" align="center">Tidak ada data peminjaman</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- === Tabel Pengembalian === --}}
    <h5>Data Pengembalian</h5>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Peminjam</th>
                <th>Organisasi</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Tanggal Kembali</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengembalian as $kembali)
                <tr>
                    <td>{{ $kembali->kode_pengembalian }}</td>
                    <td>{{ $kembali->peminjaman->user->username }}</td>
                    <td>{{ $kembali->peminjaman->user->organisasi->nama_organisasi ?? '-' }}</td>
                    <td>{{ $kembali->peminjaman->barang->nama_barang ?? '-' }}</td>
                    <td>{{ $kembali->peminjaman->jumlah }}</td>
                    <td>{{ $kembali->tanggal_kembali }}</td>
                </tr>
            @empty
                <tr><td colspan="7" align="center">Tidak ada data pengembalian</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- Tanda Tangan --}}
    <table class="ttd">
        <tr>
            <td>Mengetahui,<br><b>Sarana Prasarana</b><br><br><br>______________________</td>
            <td>Menyetujui,<br><b>Presiden Mahasiswa</b><br><br><br>______________________</td>
        </tr>
    </table>

</body>
</html>
