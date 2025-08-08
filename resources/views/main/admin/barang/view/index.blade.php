@extends('layout.app')
@section('content')
    <div class="col-lg-20 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-center">Data Barang Inventaris</h4>
                <p class="card-description text-white">
                    {{ $organisasi ? $organisasi->nama_organisasi : 'Semua Organisasi' }}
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

                <div class="template-demo mb-3">
                    <a href="{{ route('barang.create', ['organisasi_id' => $organisasi->id]) }}"
                        class="btn btn-primary btn-icon-text">
                        <i class="mdi mdi-plus-box btn-icon-prepend"></i>
                        Tambah Barang
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr class="text-light">
                                <th>Kd-Barang</th>
                                <th>Nama Barang</th>
                                <th>Spesifikasi</th> {{-- Tambahkan --}}
                                <th>Gambar Barang</th>
                                <th>Quantity</th>
                                <th>Satuan</th>
                                <th>Harga Satuan</th>
                                <th>Harga Total</th> {{-- Tambahkan --}}
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($barangs as $barang)
                                <tr>
                                    <td>{{ $barang->kode_barang }}</td>
                                    <td>{{ $barang->nama_barang }}</td>
                                    <td >
                                        {{ $barang->spesifikasi }}
                                    </td>
                                    {{-- Tampilkan --}}
                                    <td class="py-1">
                                        @if ($barang->gambar)
                                            <img src="{{ asset('storage/' . $barang->gambar) }}" alt="gambar"
                                                width="80">
                                        @else
                                            Tidak ada
                                        @endif
                                    </td>
                                    <td>{{ $barang->quantity }}</td>
                                    <td>{{ $barang->satuan }}</td>
                                    <td>Rp. {{ number_format($barang->harga_satuan, 0, ',', '.') }}</td>
                                    <td>Rp{{ number_format($barang->harga_total, 0, ',', '.') }}</td> {{-- Tampilkan --}}
                                    <td>
                                        {{-- Button Edit --}}
                                        <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-warning">
                                             <i class="mdi mdi-pencil" title="Edit Barang"></i>
                                        </a>
                                        {{-- Button Delete --}}
                                        <form action="{{ route('barang.destroy', $barang->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger">
                                                <i class="mdi mdi-delete" title="Hapus Data"></i>
                                            </button>
                                        </form>
                                        {{-- Button Detail --}}
                                        <a href="{{ route('detail-barang.show', $barang->id) }}" class="btn btn-primary">
                                            <i class="mdi mdi-code-greater-than" title="Detail Barang"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
