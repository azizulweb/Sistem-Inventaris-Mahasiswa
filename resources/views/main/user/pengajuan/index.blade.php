@extends('layout.app')
@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="mb-3">Data Pengajuan Barang</h4>
                
                @if (session('success'))
                    <script>
                        Swal.fire({
                            title: 'Berhasil!',
                            text: '{{ session('success') }}',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        });
                    </script>
                @endif

                <div class="template-demo mb-3">
                    <a href="{{ route('user.pengajuan.create') }}" class="btn btn-primary mb-3">+ Tambah Pengajuan</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Barang</th>
                                <th>Spesifikasi</th>
                                <th>Quantiti</th>
                                <th>Satuan</th>
                                <th>harga satuan</th>
                                <th>Harga Total</th>
                                <th>Waktu Pengajuan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pengajuan as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->nama_barang }}</td>
                                    <td>{{ Str::limit($item->spesifikasi, 40) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ $item->satuan }}</td>
                                    <td>Rp{{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                    <td>Rp{{ number_format($item->harga_total, 0, ',', '.') }}</td>
                                    <td>{{ $item->created_at->format('d M Y H:i') }}</td>
                                    <td>
                                        @if ($item->status == 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif ($item->status == 'cancelled')
                                            {{-- ✅ PERBAIKAN --}}
                                            <span class="badge badge-danger">Ditolak</span>
                                        @else
                                            <span class="badge badge-success">Disetujui</span>
                                        @endif

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">Belum ada pengajuan</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-3">
                        {{ $pengajuan->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                text: '{{ session('success') }}',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                confirmButtonColor: '#d33',
                confirmButtonText: 'OK'
            });
        @endif
    </script>
@endsection
