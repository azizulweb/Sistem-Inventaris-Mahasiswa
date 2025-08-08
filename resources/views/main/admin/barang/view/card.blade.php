@extends('layout.app')
@section('content')
    {{-- Tambah Organisasi --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('organisasi.create') }}" class="btn btn-primary">
            <i class="mdi mdi-plus"></i> Tambah Organisasi
        </a>
    </div>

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

    <div class="row gx-4 gy-4">
        @foreach ($organisasis as $org)
            <div class="col-md-4 mb-4">
                <div class="card icon-button h-100 shadow border-0 position-relative">

                    {{-- Dropdown Menu di pojok kanan atas gambar --}}
                    <div class="position-absolute top-0 end-0 m-2">
                        <div class="dropdown">
                            <a href="#" role="button" id="dropdownMenu{{ $org->id }}" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="mdi mdi-dots-vertical text-white bg-dark p-2 rounded-circle shadow"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenu{{ $org->id }}">
                                <li>
                                    <a class="dropdown-item" href="{{ route('organisasi.edit', $org->id) }}">
                                        <i class="mdi mdi-border-color me-2 text-warning"></i>Edit
                                    </a>
                                </li>
                                <li>
                                    <form id="deleteForm{{ $org->id }}"
                                        action="{{ route('organisasi.destroy', $org->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="dropdown-item text-danger"
                                            onclick="confirmDelete({{ $org->id }})">
                                            <i class="mdi mdi-delete me-2"></i>Hapus
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- Gambar Organisasi --}}
                    <a href="{{ route('barang.index', ['organisasi_id' => $org->id]) }}" class="d-block">
                        <img src="{{ asset('storage/' . $org->logo) }}" alt="{{ $org->nama_organisasi }}"
                            class="card-img-top card-half-img" style="object-fit: cover; height: 180px;">
                    </a>

                    {{-- Body --}}
                    <div class="card-body p-3">
                        <span class="badge bg-success text-white mb-2">
                            <i class="mdi mdi-layers"></i> {{ $org->kategori->nama_kategori }}
                        </span>
                        <h5 class="card-title font-weight-medium mt-2">{{ $org->nama_organisasi }}</h5>
                        <p class="text-muted font-weight-normal">{{ Str::limit($org->deskripsi, 100, '...') }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <script>
        function confirmDelete(id) {
            Swal.fire({
                icon: 'warning',
                // title: 'Apakah kamu yakin?',
                text: "Data organisasi akan dihapus!",
                showCancelButton: true,
                confirmButtonColor: '#e3342f',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('deleteForm' + id).submit();
                }
            });
        }
    </script>
@endsection
