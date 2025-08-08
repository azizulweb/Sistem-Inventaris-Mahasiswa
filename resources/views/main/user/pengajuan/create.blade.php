@extends('layout.app')
@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="container">
                    <h4 class="mb-3">Form Pengajuan Barang</h4>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Terjadi kesalahan:</strong>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('user.pengajuan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="nama_barang" class="form-label">Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control" value="{{ old('nama_barang') }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="spesifikasi" class="form-label">Spesifikasi</label>
                            <textarea name="spesifikasi" rows="4" class="form-control" required>{{ old('spesifikasi') }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="quantity" class="form-label">Quantity</label>
                                <input type="number" name="quantity" class="form-control" value="{{ old('quantity') }}"
                                    required>
                            </div>
                            {{-- Satuan --}}
                            <div class="form-group col-md-4 mb-3">
                                <label for="satuan">Satuan <span class="text-danger">*</span></label>
                                <select name="satuan" class="form-control" required>
                                    <option value="">-- Pilih Satuan --</option>
                                    <option value="Unit">Unit</option>
                                    <option value="Pcs">Pcs</option>
                                    <option value="Set">Set</option>
                                    <option value="Buah">Buah</option>
                                    <option value="Liter">Liter</option>
                                    <option value="Box">Box</option>
                                    <option value="Rim">Rim</option>
                                    <option value="Kg">Kg</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="harga_satuan" class="form-label">Harga Satuan</label>
                                <input type="number" name="harga_satuan" class="form-control"
                                    value="{{ old('harga_satuan') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar Barang (opsional)</label>
                            <input type="file" name="gambar" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-success">Kirim Pengajuan</button>
                        <a href="{{ route('user.pengajuan.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

<script>
    function konfirmasiKirim() {
        Swal.fire({
            title: 'Kirim Pengajuan?',
            text: "Pastikan data sudah benar sebelum dikirim.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Kirim',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('formPengajuan').submit();
            }
        });
    }
</script>
