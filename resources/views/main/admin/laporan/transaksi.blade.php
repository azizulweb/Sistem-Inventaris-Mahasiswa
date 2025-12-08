@extends('layout.app')
@section('content')
    <div class="row">
        <div class="col-md-12 grid-margin">
            <h4 class="text-dark">Laporan Data Peminjaman dan Pengembalian Barang</h4>
            <p class="text-muted">Berikut laporan Data Peminjaman dan Pengembalian Barang keseluruhan:</p>
            <div class="card">
                <div class="card-body">
                    {{-- Filter Tanggal --}}
                    <form method="GET" action="{{ route('laporan.peminjaman_pengembalian') }}" class="form-inline mb-3">
                        <label class="mr-2">Dari Tanggal:</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}"
                            class="form-control mr-3" required>

                        <label class="mr-2">Sampai Tanggal:</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control mr-3"
                            required>

                        <button type="submit" class="btn btn-info mr-2">Filter</button>

                        {{-- Export PDF --}}
                        <a href="{{ route('laporan.peminjaman_pengembalian.pdf', request()->query()) }}"
                            class="btn btn-danger">
                            <i class="mdi mdi-file-pdf"></i> Export PDF
                        </a>
                    </form>

                    {{-- ===== TABEL PEMINJAMAN ===== --}}
                    <div class="card mt-4">
                        <span class="badge text-left">
                            <h5>Data Peminjaman Barang</h5>
                        </span>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Kode</th>
                                            <th>Nama Peminjam</th>
                                            <th>Organisasi</th>
                                            <th>Barang</th>
                                            <th>Jumlah</th>
                                            <th>Tanggal Pinjam</th>
                                            {{-- <th>Status</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($peminjaman as $pinjam)
                                            <tr>
                                                <td>{{ $pinjam->kode_peminjaman }}</td>
                                                <td>{{ $pinjam->user->username }}</td>
                                                <td>{{ $pinjam->user->organisasi->nama_organisasi ?? '-' }}</td>
                                                <td>{{ $pinjam->barang->nama_barang ?? '-' }}</td>
                                                <td>{{ $pinjam->jumlah }}</td>
                                                <td>{{ $pinjam->tanggal_pinjam }}</td>
                                                {{-- <td>
                                                <span class="badge 
                                                    {{ $pinjam->status === 'approved' ? 'badge-success' : 
                                                       ($pinjam->status === 'pending' ? 'badge-warning' : 'badge-danger') }}">
                                                    {{ ucfirst($pinjam->status) }}
                                                </span>
                                            </td> --}}
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center">Tidak ada data peminjaman</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                {{-- Pagination --}}
                                <div class="mt-4 d-flex justify-content-center">
                                    {{ $peminjaman->links('pagination::bootstrap-5') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ===== TABEL PENGEMBALIAN ===== --}}
                    <div class="card mt-4">
                        <span class="badge text-left">
                            <h5>Data Pengembalian Barang</h5>
                        </span>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Kode</th>
                                            <th>Nama Peminjam</th>
                                            <th>Organisasi</th>
                                            <th>Barang</th>
                                            <th>Jumlah</th>
                                            <th>Tanggal Kembali</th>
                                            {{-- <th>Status</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($pengembalian as $kembali)
                                            <tr>
                                                <td>{{ $kembali->kode_pengembalian }}</td>
                                                <td>{{ $kembali->peminjaman->user->username }}</td>
                                                <td>{{ $kembali->peminjaman->user->organisasi->nama_organisasi ?? '-' }}
                                                </td>
                                                <td>{{ $kembali->peminjaman->barang->nama_barang ?? '-' }}</td>
                                                <td>{{ $kembali->peminjaman->jumlah }}</td>
                                                <td>{{ $kembali->tanggal_kembali }}</td>
                                                {{-- <td>
                                                <span class="badge 
                                                    {{ $kembali->status === 'approved' ? 'badge-success' : 
                                                       ($kembali->status === 'pending' ? 'badge-warning' : 'badge-danger') }}">
                                                    {{ ucfirst($kembali->status) }}
                                                </span>
                                            </td> --}}
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center">Tidak ada data pengembalian</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                {{-- Pagination --}}
                                <div class="mt-4 d-flex justify-content-center">
                                    {{ $pengembalian->links('pagination::bootstrap-5') }}
                                </div>
                            </div>
                        </div>
                    </div> {{-- End Card Pengembalian --}}
                </div> {{-- End Card Body --}}
            </div> {{-- End Card --}}
        </div> {{-- End Col --}}
    </div> {{-- End Row --}}
@endsection
