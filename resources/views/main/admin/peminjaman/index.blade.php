@extends('layout.app')
@section('content')
    <style>
        th,
        td {
            vertical-align: middle !important;
        }

        .form-check-input {
            cursor: pointer;
            transform: scale(1.1);
            /* biar lebih jelas */
        }

        #checkAll {
            margin-top: 0;
        }

        .gap-2 {
            gap: 0.4rem;
        }

        .ms-1 {
            margin-left: 0.25rem;
        }
    </style>
    <div class="col-lg-20 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-center">Data Peminjaman</h4>
                <p class="card-title">Data Peminjaman Barang Anggota</p>
                <form action="{{ route('peminjaman.bulkUpdate') }}" method="POST">
                    @csrf
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th class="text-left align-middle">
                                        <p>Pilih</p>
                                        <label
                                            class="form-check-label d-flex align-items-center justify-content-center gap-2">
                                            <input type="checkbox" id="checkAll" class="form-check-input">
                                        </label>
                                    </th>
                                    <th>No</th>
                                    <th>ID-Peminjaman</th>
                                    <th>Nama Peminjam</th>
                                    <th>Gambar Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Jumlah</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Batas Kembali</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($peminjaman as $item)
                                    <tr>
                                        <td class="text-center align-middle">
                                            @if ($item->status === 'pending')
                                                <input type="checkbox" name="ids[]" value="{{ $item->id }}"
                                                    class="form-check-input checkbox-item">
                                            @endif
                                        </td>
                                        <td>{{ $peminjaman->firstItem() + $loop->index }}</td>
                                        <td>{{ $item->kode_peminjaman }}</td>
                                        <td>{{ $item->user->username }}</td>
                                        <td><img src="{{ asset('storage/' . $item->barang->gambar) }}" width="70"></td>
                                        <td>{{ $item->barang->nama_barang }}</td>
                                        <td>{{ $item->jumlah }}</td>
                                        <td>{{ $item->tanggal_pinjam }}</td>
                                        <td>{{ $item->batas_kembali ?? '-' }}</td>
                                        <td>
                                            <span
                                                class="badge badge-{{ $item->status == 'approved' ? 'success' : ($item->status == 'pending' ? 'warning' : 'danger') }}">
                                                {{ ucfirst($item->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="/detail-peminjaman/{{ $item->id }}"
                                                class="btn btn-primary btn-sm">Detail</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-center" colspan="10">Belum ada permintaan peminjaman barang...
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <!-- Tombol dengan trigger SweetAlert -->
                    <div class="mt-4 d-flex justify-content-left">
                        <input type="hidden" name="action" id="aksiValidasi">
                        <div class="mb-3">
                            <button type="button" class="btn btn-success" data-aksi="approved"
                                onclick="konfirmasiValidasi(this)">
                                Approved
                            </button>
                            <button type="button" class="btn btn-danger" data-aksi="cancelled"
                                onclick="konfirmasiValidasi(this)">
                                Cancelled
                            </button>
                        </div>
                    </div>
                </form>

                {{-- Pagination --}}
                <div class="mt-4 d-flex justify-content-center">
                    {{ $peminjaman->links('pagination::bootstrap-5') }}
                </div>

                @if (session('error'))
                    <script>
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: '{{ session('error') }}',
                            confirmButtonColor: '#dc3545'
                        });
                    </script>
                @endif

                {{-- Script Checkbox All --}}
                <script>
                    document.getElementById('checkAll').addEventListener('change', function() {
                        let checkboxes = document.querySelectorAll('.checkbox-item');
                        checkboxes.forEach(cb => cb.checked = this.checked);
                    });
                </script>

                {{-- Sweet Alert konfirmasi --}}
                <script>
                    function konfirmasiValidasi(button) {
                        const aksi = button.getAttribute('data-aksi');
                        const checkboxTerpilih = document.querySelectorAll('.checkbox-item:checked');

                        if (checkboxTerpilih.length === 0) {
                            Swal.fire({
                                icon: 'warning',
                                text: 'Silakan pilih minimal satu peminjaman terlebih dahulu.',
                            });
                            return;
                        }

                        let pesan = aksi === 'approved' ? 'menyetujui' : 'membatalkan';

                        Swal.fire({
                            text: `Yakin ingin ${pesan} semua data yang dipilih?`,
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonText: 'Ya, proses',
                            cancelButtonText: 'Batal',
                            confirmButtonColor: aksi === 'approved' ? '#28a745' : '#dc3545'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                document.getElementById('aksiValidasi').value = aksi;
                                button.closest('form').submit();
                            }
                        });
                    }
                </script>

                {{-- SweetAlert Success & Error --}}
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

                @if (session('success'))
                    <script>
                        Swal.fire({
                            icon: 'success',
                            text: '{{ session('success') }}',
                            confirmButtonColor: '#28a745',
                            timer: 3000
                        });
                    </script>
                @endif

                @if (session('error'))
                    <script>
                        Swal.fire({
                            icon: 'error',
                            text: '{{ session('error') }}',
                            confirmButtonColor: '#dc3545',
                            timer: 3000
                        });
                    </script>
                @endif

                @if (session('info'))
                    <script>
                        Swal.fire({
                            icon: 'info',
                            text: '{{ session('info') }}',
                            confirmButtonColor: '#007bff',
                            timer: 3000
                        });
                    </script>
                @endif

            </div>
        </div>
    </div>
@endsection
