@extends('layout.app')
@section('content')
    <div class="row">
        <div class="col-md-12 grid-margin">
            <h4 class="text-dark">Laporan Data Pengajuan Barang</h4>
            <p class="text-muted">Berikut laporan Pengajuan pada Periode waktu tertentu:</p>
            <div class="card">
                <div class="card">
                    <div class="card-body">
                        <form method="GET" action="{{ route('laporan.pengajuan') }}" class="form-inline mb-3">
                            <label class="mr-2">Dari Tanggal:</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}"
                                class="form-control mx-2" required>
                            <label class="mr-2">Sampai Tanggal:</label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}"
                                class="form-control mx-2" required>
                            <button type="submit" class="btn btn-info mr-4">Filter</button>

                            <a href="{{ route('laporan.pengajuan.pdf', request()->query()) }}" class="btn btn-danger">
                                <i class="mdi mdi-file-pdf"></i> Export PDF
                            </a>
                        </form>

                        <div class="card mt-4">
                            <span class="badge text-left">
                                <h5>Data Pengajuan Barang</h5>
                            </span>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead class="bg-light">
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
                                                            <img src="{{ asset('storage/' . $item->gambar) }}"
                                                                width="80" alt="Gambar Barang">
                                                        @else
                                                            <span>-</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $item->quantity }}</td>
                                                    <td>{{ $item->satuan }}</td>
                                                    <td>Rp{{ number_format($item->harga_satuan, 0, '.') }}</td>
                                                    <td>Rp{{ number_format($item->harga_total, 0, '.') }}</td>
                                                    <td>{{ $item->created_at->format('d-m-Y') }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="12" class="text-center">Tidak ada pengajuan barang</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
