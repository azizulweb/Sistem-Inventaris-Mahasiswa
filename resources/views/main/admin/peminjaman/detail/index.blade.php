@extends('layout.app')
@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="mb-4">Detail Peminjaman</h4>
                <p class="card-description">Silakan lakukan validasi pada detail peminjaman...!!!</p>

                <form action="{{ route('peminjaman.updateStatus', $data->id) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="gambar_barang" class="form-label">Gambar Barang</label><br>
                        @if ($data->barang && $data->barang->gambar)
                            <img src="{{ asset('storage/' . $data->barang->gambar) }}" alt="Gambar Barang"
                                class="img-thumbnail" width="150">
                        @else
                            <p class="text-muted">Tidak ada gambar</p>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="nama_organisasi" class="form-label">Nama Peminjam</label>
                        <input type="text" class="form-control bg-dark text-light"
                            value="{{ $data->user->username ?? '-' }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="barang" class="form-label">Nama Barang</label>
                        <input type="text" class="form-control bg-dark text-light"
                            value="{{ $data->barang->nama_barang ?? '-' }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="barang" class="form-label">Jumlah</label>
                        <input type="text" class="form-control bg-dark text-light" value="{{ $data->jumlah }}" readonly>
                    </div>

                    <div class="form-group">
                        <label for="spesifikasi">Spesifikasi Barang</label>
                        <textarea class="form-control bg-dark text-light" rows="4" disabled>{{ $data->barang->spesifikasi }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
                        <input type="text" class="form-control bg-dark text-light" value="{{ $data->tanggal_pinjam }}"
                            readonly>
                    </div>

                    <div class="mb-3">
                        <label for="lampiran" class="form-label">Lampiran Surat</label><br>
                        @if ($data->lampiran)
                            <a href="{{ asset('storage/' . $data->lampiran) }}" target="_blank"
                                class="btn btn-sm btn-info">Lihat
                                Lampiran</a>
                        @else
                            <span class="text-muted">Tidak ada lampiran</span>
                        @endif
                    </div>

                    @if ($data->status === 'pending')
                        <button type="submit" name="status" value="approved" class="btn btn-success">Approved</button>
                        <button type="submit" name="status" value="cancelled" class="btn btn-danger">Cancelled</button>
                    @else
                        <div class="alert alert-info mt-3">
                            <strong>Status: {{ ucfirst($data->status) }}</strong><br>
                            Peminjaman Barang sudah {{ $data->status === 'approved' ? 'disetujui' : 'dibatalkan' }}!
                        </div>
                    @endif
                    <a href="/admin-peminjaman" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        @endsection
        @push('scripts')
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

            <style>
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

            <script>
                @if (session('success') === 'Peminjaman barang disetujui!')
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: '{{ session('success') }}',
                        confirmButtonColor: '#28a745',
                        customClass: {
                            popup: 'bg-white'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "{{ route('peminjaman.adminIndex') }}";
                        }
                    });
                @elseif (session('error') === 'Stok barang tidak mencukupi!')
                    Swal.fire({
                        icon: 'info',
                        title: 'Gagal!',
                        text: '{{ session('error') }}',
                        confirmButtonColor: '#007bff',
                        customClass: {
                            popup: 'bg-white'
                        }
                    });
                @elseif (session('error') === 'Peminjaman barang dibatalkan!')
                    Swal.fire({
                        icon: 'error',
                        title: 'Dibatalkan!',
                        text: '{{ session('error') }}',
                        confirmButtonColor: '#dc3545',
                        customClass: {
                            popup: 'bg-white'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "{{ route('peminjaman.adminIndex') }}";
                        }
                    });
                @endif
            </script>
        @endpush
        </div>
    </div>
    
