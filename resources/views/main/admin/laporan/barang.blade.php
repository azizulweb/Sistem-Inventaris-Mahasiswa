@extends('layout.app')
@section('content')
    <div class="row">
        <div class="col-md-12 grid-margin">
            <h4 class="text-dark">Laporan Data Barang</h4>
            <p class="text-muted">Berikut laporan seluruh data barang berdasarkan organisasi:</p>

            <a href="{{ route('laporan.barang.pdf') }}" class="btn btn-danger mb-3">
                <i class="mdi mdi-file-pdf-box"></i> Export PDF
            </a>

            @foreach ($organisasis as $org)
                <div class="card mt-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">{{ $org->nama_organisasi }}</h5>
                    </div>
                    <div class="card-body">
                        @if ($org->barang->isEmpty())
                            <p class="text-center">Tidak ada data barang.</p>
                        @else
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Kd-Barang</th>
                                            <th>Nama Barang</th>
                                            <th>Spesifikasi</th>
                                            <th>Gambar</th>
                                            <th>Quantity</th>
                                            <th>Satuan</th>
                                            <th>Harga Satuan</th>
                                            <th>Harga Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($org->barang as $barang)
                                            <tr>
                                                <td>{{ $barang->kode_barang }}</td>
                                                <td>{{ $barang->nama_barang }}</td>
                                                <td>{{ $barang->spesifikasi ?? '-' }}</td>
                                                <td>
                                                    @if ($barang->gambar)
                                                        <img src="{{ asset('storage/' . $barang->gambar) }}" width="60">
                                                    @else
                                                        Tidak ada
                                                    @endif
                                                </td>
                                                <td>{{ $barang->quantity }}</td>
                                                <td>{{ $barang->satuan }}</td>
                                                <td>Rp {{ number_format($barang->harga_satuan, 0, ',', '.') }}</td>
                                                <td>Rp {{ number_format($barang->harga_total, 0, ',', '.') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
