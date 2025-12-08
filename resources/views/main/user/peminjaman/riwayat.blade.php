@extends('layout.app')
@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-center">Data Riwayat Peminjaman</h4>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID-Barang</th>
                                <th>Gambar Barang</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Tanggal Pinjam</th>
                                <th>Batas Kembali</th> <!-- Tambahan -->
                                <th>Status</th>
                                <th>Surat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayat as $item)
                                <tr>
                                    <td>{{ $riwayat->firstItem() + $loop->index }}</td>
                                    <td>{{ 'BRG-' . str_pad($item->barang_id, 4, '0', STR_PAD_LEFT) }}</td>
                                    <td class="py-1">
                                        <img src="{{ asset('storage/' . $item->barang->gambar) }}" width="70">
                                    </td>
                                    <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                                    <td>{{ $item->jumlah }}</td>
                                    <td>{{ $item->tanggal_pinjam }}</td>
                                    <td>{{ $item->batas_kembali ?? '-' }}</td> <!-- Tambahan -->
                                    <td>
                                        <label class="badge badge-{{ $item->status === 'approved' ? 'success' : 'danger' }}">
                                            {{ ucfirst($item->status) }}
                                        </label>
                                    </td>
                                    <td>
                                        @if ($item->surat_bukti)
                                            <a href="{{ route('peminjaman.surat', $item->id) }}" class="btn btn-sm btn-info"
                                                target="_blank">
                                                <i class="mdi mdi-file-pdf"></i> Lihat Surat
                                            </a>
                                        @else
                                            <span class="text-muted">Belum Tersedia</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">Anggota belum memiliki Riwayat Peminjaman</td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
                <div class="mt-4 d-flex justify-content-center">
                    {{ $riwayat->links('pagination::bootstrap-5') }} {{-- untuk riwayat --}}
                </div>
            </div>
        </div>
    </div>
@endsection
