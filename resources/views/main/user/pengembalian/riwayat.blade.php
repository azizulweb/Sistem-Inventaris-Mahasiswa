@extends('layout.app')
@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-center">Data Riwayat Pengembalian</h4>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID-Barang</th>
                                <th>Gambar Barang</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Tanggal Kembali</th>
                                <th>Batas Kembali</th> <!-- Tambahan -->
                                <th>Status</th>
                                <th>Surat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pengembalians as $item)
                                <tr>
                                    <td>{{ $pengembalians->firstItem() + $loop->index }}</td>
                                    <td>{{ 'BRG-' . str_pad($item->peminjaman->barang_id, 4, '0', STR_PAD_LEFT) }}</td>
                                    <td>
                                        <img src="{{ asset('storage/' . $item->peminjaman->barang->gambar) }}" width="50">
                                    </td>
                                    <td>{{ $item->peminjaman->barang->nama_barang }}</td>
                                    <td>{{ $item->peminjaman->jumlah }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') }}</td>
                                    <td>{{ $item->peminjaman->batas_kembali ?? '-' }}</td> <!-- Tambahan -->
                                    <td><span class="badge badge-success">Dikembalikan</span></td>
                                    <td>
                                        @if ($item->surat_bukti)
                                            <a href="{{ asset('storage/' . $item->surat_bukti) }}" target="_blank"
                                                class="btn btn-sm btn-info">
                                                <i class="mdi mdi-file-pdf"></i> Lihat Surat
                                            </a>
                                        @else
                                            <span>Belum tersedia</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">Belum ada riwayat pengembalian</td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
                <div class="mt-3 d-flex justify-content-center">
                    {{ $pengembalians->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
@endsection
