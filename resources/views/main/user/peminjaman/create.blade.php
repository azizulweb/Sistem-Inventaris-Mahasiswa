@extends('layout.app')
@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4>Form Peminjaman Barang</h4>

                {{-- Form action mengarah ke controller --}}
                <form action="{{ route('peminjaman.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Nama Barang --}}
                    <div class="mb-3">
                        <label for="barang_id" class="form-label">Nama Barang</label>
                        <select name="barang_id" class="form-control" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach ($barangs as $barang)
                                <option value="{{ $barang->id }}">{{ $barang->nama_barang }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    {{-- Lampiran Surat --}}
                    <div class="form-group">
                        <label for="lampiran" class="form-label">Lampiran Surat Peminjaman</label>
                        <input type="file" name="lampiran" class="form-control" required>
                        <small class="form-text text-muted text-danger">* Harus diisi. Format file: PDF, DOC, atau
                            DOCX</small>
                    </div>

                    {{-- Jumlah --}}
                    <div class="form-group">
                        <label for="jumlah">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" required min="1">
                    </div>

                    {{-- Tanggal Pinjam --}}
                    <div class="form-group">
                        <label for="tanggal_pinjam">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" class="form-control" required>
                    </div>

                    {{-- Tombol Submit --}}
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href="/peminjaman-user" class="btn btn-secondary">Cancel</a>
                </form>

            </div>
        </div>
    </div>
@endsection
