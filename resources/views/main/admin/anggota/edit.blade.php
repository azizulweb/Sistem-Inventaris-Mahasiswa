@extends('layout.app')
@section('content')
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Edit Anggota</h4>
                    <form class="forms-sample" action="{{ route('anggota.update', $data->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label>Foto</label><br>
                            @if ($data->foto)
                                <img src="{{ asset('storage/' . $data->foto) }}" width="100" class="mb-2"
                                    alt="Foto Anggota">
                            @endif
                            <input type="file" name="foto" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" name="username" class="form-control"
                                value="{{ old('username', $data->username) }}">
                        </div>

                        <div class="form-group">
                            <label>NPM</label>
                            <input type="text" name="npm" class="form-control" value="{{ old('npm', $data->npm) }}">
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control"
                                value="{{ old('email', $data->email) }}">
                        </div>

                        <div class="form-group">
                            <label>No. WhatsApp</label>
                            <input type="text" name="no_wa" class="form-control"
                                value="{{ old('no_wa', $data->no_wa) }}">
                        </div>

                        <div class="form-group">
                            <label>Kategori</label>
                            <select name="kategori_id" class="form-control">
                                @foreach ($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}"
                                        {{ $kategori->id == $data->kategori_id ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- ✅ Pilihan Organisasi -->
                        <div class="form-group">
                            <label>Organisasi</label>
                            <select name="id_organisasi" class="form-control" required>
                                <option value="">-- Pilih Organisasi --</option>
                                @foreach ($organisasis as $organisasi)
                                    <option value="{{ $organisasi->id }}"
                                        {{ $organisasi->id == $data->id_organisasi ? 'selected' : '' }}>
                                        {{ $organisasi->nama_organisasi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Hidden role -->
                        <input type="hidden" name="role" value="{{ $data->role }}">

                        <button type="submit" class="btn btn-success mr-2">Update</button>
                        <a href="{{ route('anggota.index') }}" class="btn btn-light">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
