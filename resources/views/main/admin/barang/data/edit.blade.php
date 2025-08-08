@extends('layout.app')
@section('content')
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Edit Barang</h4>
                    <form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="nama_barang">Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control" value="{{ $barang->nama_barang }}"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Spesifikasi Barang</label>
                            <textarea name="spesifikasi" class="form-control">{{ old('spesifikasi', $barang->spesifikasi ?? '') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="gambar">Gambar Barang</label>
                            @if ($barang->gambar)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $barang->gambar) }}" width="100" alt="gambar lama">
                                </div>
                            @endif
                            <input type="file" name="gambar" class="form-control">
                            <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
                        </div>

                        <div class="form-group">
                            <label for="satuan">Satuan</label>
                            <select name="satuan" class="form-control" required>
                                <option value="">-- Pilih Satuan --</option>
                                @foreach (['Buah', 'Unit', 'Lusin', 'Kg', 'Liter', 'Pcs', 'Box', 'Rim', 'Set'] as $satuan)
                                    <option value="{{ $satuan }}"
                                        {{ old('satuan', $barang->satuan) == $satuan ? 'selected' : '' }}>
                                        {{ $satuan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>


                        <div class="form-group">
                            <label for="harga_satuan">Harga Satuan</label>
                            <input type="number" name="harga_satuan" class="form-control"
                                value="{{ $barang->harga_satuan }}" required>
                        </div>

                        <button type="submit" class="btn btn-warning">Update</button>
                        <a href="{{ route('barang.index', ['organisasi_id' => $barang->organisasi_id]) }}"
                            class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
