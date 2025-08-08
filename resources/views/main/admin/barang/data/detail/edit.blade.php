@extends('layout.app')
@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="mb-4">Edit Detail Barang </h4>
                <form action="{{ route('detail-barang.update', $detail->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="barang_id" value="{{ $detail->barang_id }}">

                    <div class="mb-3">
                        <label for="kondisi" class="form-label">Kondisi Barang</label>
                        <select name="kondisi" id="kondisi" class="form-control" required>
                            <option value="Aman" {{ $detail->kondisi == 'Aman' ? 'selected' : '' }}>Aman</option>
                            <option value="Rusak" {{ $detail->kondisi == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-warning">Perbarui</button>
                    <a href="{{ route('detail-barang.show', $detail->barang_id) }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
@endsection
