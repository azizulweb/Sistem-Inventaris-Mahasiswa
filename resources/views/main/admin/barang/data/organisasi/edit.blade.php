@extends('layout.app')
@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="mb-4">Edit Data Organisasi</h4>
                <form action="{{ route('organisasi.update', $organisasi->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="kategori_id" class="form-label">Kategori</label>
                        <select name="kategori_id" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}"
                                    {{ (old('kategori_id') ?? $organisasi->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="nama_organisasi" class="form-label">Nama Organisasi</label>
                        <input type="text" name="nama_organisasi" class="form-control"
                            value="{{ old('nama_organisasi') ?? $organisasi->nama_organisasi }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="logo" class="form-label">Logo (Optional)</label>
                        <input type="file" name="logo" class="form-control">
                        @if ($organisasi->logo)
                            <img src="{{ asset('storage/' . $organisasi->logo) }}" class="img-thumbnail mt-2" width="100"
                                alt="Logo lama">
                            <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengganti logo.</small>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4" required>{{ old('deskripsi') ?? $organisasi->deskripsi }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-warning">Update</button>
                    <a href="{{ route('organisasi.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
@endsection
