@extends('layout.app')
@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h5  class="mb-4">Tambah quantity barang untuk: <strong>{{ $barang->nama_barang }}</strong></h5>
                <form action="{{ route('detail-barang.store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="barang_id" value="{{ $barang->id }}">
                    <input type="hidden" name="organisasi_id" value="{{ $barang->organisasi_id }}">
                    <input type="hidden" name="status" value="Tersedia">


                    <div class="mb-3">
                        <label for="kondisi" class="form-label">Kondisi Barang</label>
                        <select name="kondisi" id="kondisi" class="form-control" required>
                            <option value="">-- Pilih Kondisi --</option>
                            <option value="Aman">Aman</option>
                            <option value="Rusak">Rusak</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">Simpan</button>
                    <a href="{{ route('detail-barang.show', $barang->id) }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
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
