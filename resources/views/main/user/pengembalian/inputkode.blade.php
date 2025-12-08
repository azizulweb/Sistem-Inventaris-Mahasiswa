@extends('layout.app')
@section('content')
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Input Kode Peminjaman</h4>
            <p class="card-description">Masukan kode peminjaman untuk memproses pengembalian barang.</p>

            <form action="{{ route('pengembalian.user.kirim') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="peminjaman_id">Pilih ID Peminjaman</label>
                    <select name="peminjaman_id" class="form-control" required>
                        <option value="">-- ID Peminjaman --</option>
                        @foreach ($peminjaman as $item)
                            <option value="{{ $item->id }}">{{ $item->kode_peminjaman }} -
                                {{ $item->barang->nama_barang }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="foto_bukti">Foto Bukti Barang</label>
                    <input type="file" name="foto_bukti" class="form-control" accept=".jpg,.jpeg,.png" required>
                </div>

                <div class="form-group">
                    <label for="kondisi_barang">Kondisi Barang</label>
                    <select name="kondisi_barang" class="form-control" required>
                        <option value="">-- Pilih Kondisi --</option>
                        <option value="aman">Aman</option>
                        <option value="rusak">Rusak</option>
                        <option value="hilang">Hilang</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary mr-2">Submit</button>
                <a href="{{ route('pengembalian.user.index') }}" class="btn btn-dark">Cancel</a>
            </form>
        </div>
    </div>
@endsection
