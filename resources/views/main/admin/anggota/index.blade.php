@extends('layout.app')
@section('content')
    @php
        use Illuminate\Support\Str;
    @endphp

    <div class="row">
        <div class="col-md-12 grid-margin">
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
                <a href="{{ route('anggota.create') }}" class="btn btn-primary btn-icon-text">
                    <i class="mdi mdi-plus-box btn-icon-prepend"></i> Tambah Anggota
                </a>
            </div>

            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Daftar Anggota</h4>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>Nama Organisasi</th>
                                    <th>Username</th>
                                    <th>NPM</th>
                                    <th>Email</th>
                                    <th>No. WA</th>
                                    <th>Kategori</th>
                                    <th>Role</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td>{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}
                                        </td>
                                        <td>
                                            @if ($user->foto)
                                                <img src="{{ asset('storage/' . $user->foto) }}" width="60">
                                            @else
                                                Tidak ada
                                            @endif
                                        </td>
                                        <td>{{ $user->organisasi->nama_organisasi ?? '-' }}</td>
                                        <td>{{ $user->username }}</td>
                                        <td>{{ $user->npm }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->no_wa }}</td>
                                        <td>{{ $user->kategori->nama_kategori ?? '-' }}</td>
                                        <td>{{ $user->role }}</td>
                                        <td>
                                            <a href="{{ route('anggota.edit', $user) }}" class="btn btn-warning btn-sm">
                                                <i class="mdi mdi-pencil"></i>
                                            </a>

                                            <form action="{{ route('anggota.destroy', $user) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm">
                                                    <i class="mdi mdi-delete"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach

                                @if ($users->isEmpty())
                                    <tr>
                                        <td colspan="8" class="text-center">Belum ada data anggota.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $users->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
