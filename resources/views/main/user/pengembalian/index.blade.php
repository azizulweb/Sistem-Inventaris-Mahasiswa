@extends('layout.app')
@section('content')
    <style>
        .swal2-title-custom {
            font-size: 1.4rem !important;
            font-weight: 600 !important;
            margin-top: 0.5rem !important;
            color: #333 !important;
            /* 🔥 ubah jadi hitam pekat dan pakai !important */
        }

        .swal2-popup-custom {
            padding: 1.5rem 1.5rem !important;
        }

        .swal2-icon {
            margin-top: 0.5rem !important;
        }
    </style>


    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-center">Data Request Pengembalian</h4>

                <div class="template-demo mb-3">
                    <a href="{{ route('pengembalian.user.inputkode') }}" class="btn btn-primary btn-icon-text">
                        <i class="mdi mdi-plus-box btn-icon-prepend"></i>
                        Pengembalian Barang
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Pengembalian</th>
                                <th>ID Peminjaman</th>
                                <th>ID Barang</th>
                                <th>Gambar Barang</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pengembalian as $item)
                                @if ($item->status == 'pending')
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->kode_pengembalian }}</td>
                                        <td>{{ $item->peminjaman->kode_peminjaman }}</td>
                                        <td>{{ $item->peminjaman->barang->kode_barang }}</td>
                                        <td><img src="{{ asset('storage/' . $item->peminjaman->barang->gambar) }}"
                                                width="50"></td>
                                        <td>{{ $item->peminjaman->barang->nama_barang }}</td>
                                        <td>{{ $item->peminjaman->jumlah }}</td>
                                        <td>{{ $item->tanggal_kembali }}</td>
                                        <td>
                                            <span class="badge badge-warning">
                                                {{ ucfirst($item->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">Belum ada permintaan pengembalian</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    {{-- sweet alert --}}
    @if (session('success'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire({
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                icon: 'success',
                confirmButtonText: 'OK',
                customClass: {
                    title: 'swal2-title-custom',
                    popup: 'swal2-popup-custom'
                },
                padding: '2em'
            });
        </script>
    @endif
@endsection
