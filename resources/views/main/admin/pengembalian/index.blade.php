@extends('layout.app')
@section('content')
    <style>
        .swal2-title-custom {
            font-size: 1.4rem !important;
            font-weight: 600 !important;
            margin-top: 0.5rem !important;
            color:#333 !important;
            /* 🔥 ubah jadi hitam pekat dan pakai !important */
        }

        .swal2-popup-custom {
            padding: 1.5rem 1.5rem !important;
        }

        .swal2-icon {
            margin-top: 0.5rem !important;
        }
    </style>

    <div class="col-lg-20 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-center">Data Permintaan Pengembalian Barang</h4>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Id-Pengembalian</th>
                                <th>Nama Peminjam</th>
                                <th>Gambar Barang</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pengembalians as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->kode_pengembalian }}</td>
                                    <td>{{ $item->peminjaman->user->username }}</td>
                                    <td>
                                        <img src="{{ asset('storage/' . $item->peminjaman->barang->gambar) }}" width="60">
                                    </td>
                                    <td>{{ $item->peminjaman->barang->nama_barang }}</td>
                                    <td>{{ $item->peminjaman->jumlah }}</td>
                                    <td>{{ $item->tanggal_kembali }}</td>
                                    <td>
                                        <label
                                            class="badge badge-{{ $item->status == 'approved' ? 'success' : ($item->status == 'cancelled' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($item->status) }}
                                        </label>
                                    </td>
                                    <td>
                                        @if ($item->status == 'pending')
                                            <form action="{{ route('pengembalian.konfirmasi', $item->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-primary btn-md">Validasi</button>
                                            </form>
                                        @else
                                            <span class="badge badge-info">Sudah diproses</span>
                                        @endif
                                    </td>

                                </tr>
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
