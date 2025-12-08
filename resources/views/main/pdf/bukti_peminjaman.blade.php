<!DOCTYPE html>
<html>

<head>
    <title>Surat Bukti Peminjaman</title>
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
            text-align: left;
            margin-bottom: 20px;
        }

        .table-peminjaman {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .table-peminjaman th,
        .table-peminjaman td {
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
        <h4>SURAT BUKTI PEMINJAMAN BARANG</h4>
    </div>

    <!-- IDENTITAS -->

    <p><strong>Nama Peminjam: </strong>{{ optional($peminjaman->user)->username ?? '-' }}</p>
    <p><strong>Kode Peminjaman: </strong>{{ $peminjaman->kode_peminjaman ?? '-' }}</p>
    <p><strong>Batas Kembali: </strong>{{ $peminjaman->batas_kembali ?? '-' }}</p> <!-- Tambahan -->

    <!-- TABEL BARANG -->
    <table class="table-peminjaman">
        <thead>
            <tr>
                <th>Tanggal Pinjam</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Spesifikasi</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $peminjaman->tanggal_pinjam ?? '-' }}</td>
                <td>{{ $peminjaman->barang->nama_barang ?? '-' }}</td>
                <td>{{ $peminjaman->jumlah ?? '-' }}</td>
                <td>{{ $peminjaman->barang->spesifikasi ?? '-' }}</td>
            </tr>
        </tbody>
    </table>

    <p>Telah mengajukan permintaan peminjaman dan telah disetujui oleh admin.</p>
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
                <p>Mengajukan,</p>
                <p><strong>{{ optional($peminjaman->user)->username ?? '-' }}</strong></p>
                <div class="signature-space"></div>
                <p>______________________</p>
            </td>
        </tr>
    </table>

</body>

</html>
