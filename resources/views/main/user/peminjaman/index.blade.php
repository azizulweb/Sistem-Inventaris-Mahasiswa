@extends('layout.app')
@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-center">Data Request Booking</h4>
                <div class="template-demo mb-3">
                    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary btn-icon-text">
                        <i class="mdi mdi-plus-box btn-icon-prepend"></i>
                        Tambah Peminjaman
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID-Peminjaman</th>
                                <th>ID Barang</th>
                                <th>Gambar Barang</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Tanggal Booking</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($peminjaman as $item)
                                <tr>
                                    <td>{{ $peminjaman->firstItem() + $loop->index }}</td>
                                    <td>{{ $item->kode_peminjaman }}</td>
                                    <td>{{ $item->barang->kode_barang }}</td>
                                    <td><img src="{{ asset('storage/' . $item->barang->gambar) }}" width="70"></td>
                                    <td>{{ $item->barang->nama_barang }}</td>
                                    <td>{{ $item->jumlah }}</td>
                                    <td>{{ $item->tanggal_pinjam }}</td>
                                    <td>
                                        <span
                                            class="badge badge-{{ $item->status == 'approved' ? 'success' : ($item->status == 'pending' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">Belum ada request booking</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 d-flex justify-content-center">
                    {{ $peminjaman->links('pagination::bootstrap-5') }} {{-- untuk index --}}
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* Atur ulang posisi icon agar tidak terlalu ke atas */
        .swal2-popup {
            padding-top: 1.5em !important;
        }

        .swal2-icon {
            margin-top: 0.5em !important;
            margin-bottom: 0.5em !important;
        }

        .swal2-title {
            margin-top: 0.5em !important;
            font-size: 1.4rem;
            color: #000 !important;
        }

        .swal2-html-container {
            font-size: 1rem;
            color: #333 !important;
        }
    </style>

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#32CD32',
                customClass: {
                    popup: 'bg-white'
                }
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                confirmButtonColor: '#d33',
                customClass: {
                    popup: 'bg-white'
                }
            });
        </script>
    @endif
@endpush
