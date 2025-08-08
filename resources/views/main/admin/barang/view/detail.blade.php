@extends('layout.app')
@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-center">Data Barang Inventaris</h4>
                <p class="card-description text-white">
                    <strong>{{ $barang->nama_barang }}</strong>
                </p>

                @php
                    $message = session('success');
                    $alertClass = 'alert-info';

                    if (Str::contains($message, 'ditambahkan')) {
                        $alertClass = 'alert-success'; // hijau
                    } elseif (Str::contains($message, 'diperbarui')) {
                        $alertClass = 'alert-warning'; // kuning
                    } elseif (Str::contains($message, 'dihapus')) {
                        $alertClass = 'alert-danger'; // merah
                    }
                @endphp

                @if ($message)
                    <div class="alert {{ $alertClass }}">
                        {{ $message }}
                    </div>
                @endif

                {{-- Tombol Tambah Detail Barang --}}
                <div class="template-demo mb-3">
                    <a href="{{ route('detail-barang.create', ['barangId' => $barang->id]) }}"
                        class="btn btn-primary btn-icon-text">
                        <i class="mdi mdi-plus-box btn-icon-prepend"></i>
                        Tambah Quantity
                    </a>
                </div>
                {{-- Tabel Data Detail Barang --}}
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>ID Barang</th>
                                <th>Kondisi Barang</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($barang->barangDetails as $detail)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $barang->id }}</td>
                                    <td>{{ $detail->kondisi }}</td>
                                    <td>
                                        @if ($detail->status === 'Dipinjam')
                                            <label class="badge badge-primary">Dipinjam</label>
                                        @elseif ($detail->status === 'Tersedia')
                                            <label class="badge badge-success">Tersedia</label>
                                        @else
                                            <label class="badge badge-secondary">{{ $detail->status }}</label>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($detail->status === 'Tersedia')
                                            {{-- Tombol Edit --}}
                                            <a href="{{ route('detail-barang.edit', ['detail_barang' => $detail->id]) }}"
                                                class="btn btn-warning">
                                                <i class="mdi mdi-file-check btn-icon-prepend"></i>
                                            </a>

                                            {{-- Tombol Hapus --}}
                                            <form
                                                action="{{ route('detail-barang.destroy', ['detail_barang' => $detail->id]) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" title="Hapus">
                                                    <i class="mdi mdi-delete btn-icon-prepend"></i>
                                                </button>
                                            </form>
                                        @else
                                            {{-- Tombol nonaktif dengan style shadow --}}
                                            <button class="btn btn-warning shadow-sm opacity-50" disabled
                                                title="Barang sedang dipinjam">
                                                <i class="mdi mdi-file-check btn-icon-prepend"></i>
                                            </button>
                                            <button class="btn btn-danger shadow-sm opacity-50" disabled
                                                title="Barang sedang dipinjam">
                                                <i class="mdi mdi-delete btn-icon-prepend"></i>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            {{-- Tambahkan baris dummy jika detail kurang dari quantity --}}
                        </tbody>
                    </table>
                    <a href="{{ route('barang.index', ['organisasi_id' => $organisasi_id]) }}"
                        class="btn btn-secondary mb-5 mt-4">Kembali</a>
                </div>
            </div>
        </div>
    </div>
@endsection
