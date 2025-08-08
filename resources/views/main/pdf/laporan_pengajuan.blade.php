<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Pengajuan Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 30px;
        }

        .kop-container {
            display: flex;
            align-items: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .kop-logo img {
            width: 70px;
            height: 70px;
        }

        .kop-logo {
            flex: 0 0 80px;
            text-align: left;
        }

        .kop-text {
            flex: 1;
            text-align: center;
            line-height: 1.3;
        }

        .kop-text h2 {
            font-size: 16px;
            margin: 0;
            font-weight: bold;
        }

        .kop-text h3 {
            font-size: 14px;
            margin: 0;
            font-weight: bold;
        }

        .kop-text small {
            font-size: 11px;
        }

        h3.judul-laporan {
            text-align: center;
            margin: 20px 0 10px 0;
        }

        .periode-label {
            font-weight: bold;
            margin-top: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 11px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .ttd {
            margin-top: 60px;
            width: 100%;
        }

        .ttd td {
            text-align: center;
            width: 50%;
            vertical-align: top;
        }
    </style>
</head>

<body>
    {{-- KOP SURAT --}}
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

    <h3 class="judul-laporan">Laporan Pengajuan Barang</h3>

    {{-- Periode Waktu --}}
    @if ($startDate && $endDate)
        <p class="periode-label">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d-m-Y') }} s/d
            {{ \Carbon\Carbon::parse($endDate)->format('d-m-Y') }}</p>
    @endif

    {{-- Tabel Pengajuan --}}
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Organisasi</th>
                <th>Nama Barang</th>
                <th>Spesifikasi</th>
                <th>Gambar</th>
                <th>Qty</th>
                <th>Satuan</th>
                <th>Harga Satuan</th>
                <th>Harga Total</th>
                <th>Tanggal Pengajuan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pengajuan as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->user->organisasi->nama_organisasi ?? '-' }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->spesifikasi }}</td>
                    <td>
                        @if ($item->gambar)
                           <img src="{{ public_path('storage/' . $item->gambar) }}" width="80" alt="Gambar Barang">
                        @else
                            <span>-</span>
                        @endif
                    </td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ $item->satuan }}</td>
                    <td>Rp{{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                    <td>Rp{{ number_format($item->harga_total, 0, ',', '.') }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" align="center">Tidak ada pengajuan barang</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- TANDA TANGAN --}}
    <table class="ttd">
        <tr>
            <td>Mengetahui,<br><b>Sarana Prasarana</b><br><br><br>______________________</td>
            <td>Menyetujui,<br><b>Presiden Mahasiswa</b><br><br><br>______________________</td>
        </tr>
    </table>
</body>

</html>
