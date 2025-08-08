@extends('layout.app')
@section('content')
    <div class="col-lg-20 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4>Tambah Data Barang</h4>
                <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Barang ID dikirim secara otomatis --}}
                    <input type="hidden" name="organisasi_id" value="{{ $organisasi->id }}">

                    <div class="form-group">
                        <label for="nama_barang">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Spesifikasi Barang</label>
                        <textarea name="spesifikasi" class="form-control">{{ old('spesifikasi', $barang->spesifikasi ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="gambar">Gambar Barang</label>
                        <input type="file" name="gambar" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="satuan">Satuan</label>
                        <select name="satuan" class="form-control" required>
                            <option value="">-- Pilih Satuan --</option>
                            @foreach (['Buah', 'Unit', 'Lusin', 'Kg', 'Liter', 'Pcs', 'Box', 'Rim', 'Set'] as $satuan)
                                <option value="{{ $satuan }}" {{ old('satuan') == $satuan ? 'selected' : '' }}>
                                    {{ $satuan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="harga_satuan">Harga Satuan</label>
                        <input type="number" name="harga_satuan" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('barang.index', ['organisasi_id' => $organisasi->id]) }}"
                        class="btn btn-secondary">Kembali</a>
                </form>

            </div>
        </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.querySelector('.file-upload-default');
            const fileInfo = document.querySelector('.file-upload-info');
            const uploadBtn = document.querySelector('.file-upload-browse');

            uploadBtn.addEventListener('click', function() {
                fileInput.click();
            });

            fileInput.addEventListener('change', function() {
                fileInfo.value = this.files[0].name;
            });
        });
    </script>
@endsection
