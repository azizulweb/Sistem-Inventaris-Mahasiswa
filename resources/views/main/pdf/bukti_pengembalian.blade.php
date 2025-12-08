<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Bukti Pengembalian Barang</title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            font-size: 14px;
        }

        .kop-surat {
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .kop-surat img {
            width: 90px;
        }

        .kop-surat td {
            vertical-align: top;
        }

        .kop-surat .text {
            text-align: center;
            line-height: 1.3;
        }

        .kop-surat .text h3,
        .kop-surat .text h4,
        .kop-surat .text p {
            margin: 0;
        }

        .judul-surat {
            text-align: center;
            margin-top: 20px;
            text-decoration: underline;
            font-weight: bold;
        }

        .nomor-surat {
            text-align: center;
            margin-bottom: 20px;
        }

        .table-pengembalian {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .table-pengembalian th,
        .table-pengembalian td {
            border: 1px solid #000;
            padding: 8px;
        }

        .signature-box {
            width: 100%;
            margin-top: 50px;
        }

        .signature-box td {
            text-align: center;
        }

        .signature-space {
            height: 80px;
        }
    </style>
</head>

<body>

    <!-- KOP SURAT -->
    <table class="kop-surat" width="100%">
        <tr>
            <td width="15%">
                <img src="{{ public_path('images/logo/logo_unipi (1).jpg') }}" alt="Logo">
            </td>
            <td class="text" width="85%">
                <h3>BADAN EKSEKUTIF MAHASISWA</h3>
                <h4>UNIVERSITAS INSAN PEMBANGUNAN INDONESIA</h4>
                <p><strong>Sekretariat:</strong> BEM Universitas Insan Pembangunan Indonesia</p>
                <p>Jl. Raya Serang KM. 10 Bitung - Tangerang Telp. (021) 59492836</p>
                <p>Email: <em>bemipofficial@gmail.com</em></p>
            </td>
        </tr>
    </table>

    <!-- JUDUL -->
    <div class="judul-surat">
        <h4>SURAT BUKTI PENGEMBALIAN BARANG</h4>
    </div>

    <!-- INFORMASI PENGEMBALIAN -->
    <p><strong>Nama Peminjam:</strong> {{ $pengembalian->peminjaman->user->username }}</p>
    <p><strong>Kode Peminjaman:</strong> {{ $pengembalian->kode_pengembalian }}</p>
    <p><strong>Batas Kembali: </strong>{{ $pengembalian->peminjaman->batas_kembali ?? '-' }}</p> <!-- Tambahan -->


    <!-- TABEL -->
    <table class="table-pengembalian">
        <thead>
            <tr>
                <th>Tanggal Kembali</th>
                <th>Nama Barang</th>
                <th>Spesifikasi</th>
                <th>Jumlah</th>
                <th>Kondisi</th>
                <th>Foto Bukti</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ \Carbon\Carbon::parse($pengembalian->tanggal_kembali)->format('d-m-Y') }}</td>
                <td>{{ $pengembalian->peminjaman->barang->nama_barang }}</td>
                <td>{{ $pengembalian->peminjaman->barang->spesifikasi ?? '-' }}</td>
                <td>{{ $pengembalian->peminjaman->jumlah }}</td>
                <td>{{ $pengembalian->kondisi_barang ?? '-' }}</td>
                <td>
                    @if ($pengembalian->foto_bukti)
                        <img src="{{ public_path('storage/' . $pengembalian->foto_bukti) }}" alt="Foto Bukti"
                            width="80">
                    @else
                        -
                    @endif
                </td>
                <td>{{ $pengembalian->keterangan ?? '-' }}</td>
            </tr>
        </tbody>
    </table>

    <table class="table-pengembalian">
        <tbody>
            <tr>
                <th style="text-align: left">Denda Pengembalian</th>
                <td>
                    {{ $pengembalian->denda !== null ? 'Rp ' . number_format($pengembalian->denda, 0, ',', '.') : '-' }}
                </td>
            </tr>
            <tr>
                <th  style="text-align: left">Denda Kondisi</th>
                <td>
                    {{ $pengembalian->denda_kondisi !== null
                        ? 'Rp ' . number_format($pengembalian->denda_kondisi, 0, ',', '.')
                        : '-' }}
                </td>
            </tr>
            <tr>
                <th style="text-align: left">Total Denda</th>
                <td>
                    @php
                        $totalDenda = ($pengembalian->denda ?? 0) + ($pengembalian->denda_kondisi ?? 0);
                    @endphp
                    {{ $totalDenda > 0 ? 'Rp ' . number_format($totalDenda, 0, ',', '.') : '-' }}
                </td>
            </tr>
        </tbody>
    </table>

    <!-- CATATAN -->
    <p>Barang telah diterima kembali dan disetujui oleh admin.</p>
    <p>Yang bertanda tangan di bawah ini:</p>

    <!-- TANDA TANGAN -->
    <table class="signature-box">
        <tr>
            <td width="50%">
                <p>Mengetahui,</p>
                <p><strong>Sarana Prasarana</strong></p>
                <div class="signature-space"></div>
                <p>______________________</p>
            </td>
            <td width="50%">
                <p>Mengembalikan,</p>
                <p><strong>{{ $pengembalian->peminjaman->user->username }}</strong></p>
                <div class="signature-space"></div>
                <p>______________________</p>
            </td>
        </tr>
    </table>

</body>

</html>
