@extends('layout.app')
@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Tambah Anggota</h4>
                <form class="form-sample"action="{{ route('anggota.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" class="form-control @error('username') is-invalid @enderror" name="username"
                            value="{{ old('username') }}" required>
                        @error('username')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="id_organisasi">Nama Organisasi</label>
                        <select class="form-control @error('id_organisasi') is-invalid @enderror" name="id_organisasi"
                            required>
                            <option value="">-- Pilih Organisasi --</option>
                            @foreach ($organisasis as $org)
                                <option value="{{ $org->id }}"
                                    {{ old('id_organisasi') == $org->id ? 'selected' : '' }}>
                                    {{ $org->nama_organisasi }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_organisasi')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="npm">NPM</label>
                        <input type="text" class="form-control @error('npm') is-invalid @enderror" name="npm"
                            value="{{ old('npm') }}" required>
                        @error('npm')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                            value="{{ old('email') }}" required>
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="no_wa">Nomor WA</label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" name="no_wa"
                            value="{{ old('no_wa') }}" required>
                        @error('no_wa')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="foto">Logo</label>
                        <input type="file" class="form-control @error('foto') is-invalid @enderror" name="foto">
                        @error('foto')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="kategori_id">Kategori</label>
                        <select class="form-control @error('kategori_id') is-invalid @enderror" name="kategori_id" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}"
                                    {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <input type="hidden" name="role" value="anggota">

                    <button type="submit" class="btn btn-primary mr-2">Submit</button>
                    <a type="reset" class="btn btn-dark" href="{{ route('anggota.index') }}">Cancel</a>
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
