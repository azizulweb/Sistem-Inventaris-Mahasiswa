@extends('layout.app')
@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-center">Data Pengajuan Barang</h4>
                <div class="table-responsive">
                    <div class="card">
                        <div class="card-body">
                            <p><strong>Nama Barang:</strong> {{ $pengajuan->nama_barang }}</p>
                            <p><strong>Spesifikasi:</strong> {{ $pengajuan->spesifikasi }}</p>
                            <p><strong>Quantity:</strong> {{ $pengajuan->quantity }}</p>
                            <p><strong>Satuan:</strong> {{ $pengajuan->satuan }}</p>
                            <p><strong>Harga Satuan:</strong> Rp{{ number_format($pengajuan->harga_satuan, 0, '.') }} </p>
                            <p><strong>Harga Total:</strong> Rp{{ number_format($pengajuan->harga_total, 0, '.') }} </p>
                            <p><strong>Status:</strong> 
                                @if ($pengajuan->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif ($pengajuan->status == 'ditolak')
                                    <span class="badge bg-danger">Ditolak</span>
                                @else
                                    <span class="badge bg-success">Disetujui</span>
                                @endif
                            </p>
                            <p><strong>Organisasi:</strong> {{ $pengajuan->user->username ?? '-' }}</p>
                            <p><strong>Dibuat pada:</strong> {{ $pengajuan->created_at->format('d M Y H:i') }}</p>

                            @if ($pengajuan->gambar)
                                <p><strong>Gambar:</strong><br>
                                    <img src="{{ asset('storage/' . $pengajuan->gambar) }}" alt="Gambar Barang"
                                        width="250">
                                </p>
                            @endif
                        </div>
                    </div>
                    @if ($pengajuan->status == 'pending')
                        <div class="card mt-4">
                            <div class="card-header">
                                <strong>Validasi Pengajuan</strong>
                            </div>
                                <form action="{{ route('pengajuan_barang.update_status', $pengajuan->id_pengajuan) }}"
                                    method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Pilih Status</label>
                                        <select name="status" id="status" class="form-control" required>
                                            <option value="">-- Pilih --</option>
                                            <option value="approved">Setujui</option>
                                            <option value="cancelled">Tolak</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </form>
                        </div>
                    @endif

                    <a href="{{ route('pengajuan_barang.index') }}" class="btn btn-secondary mt-3">Kembali</a>
                </div>
            </div>
        </div>
    </div>
@endsection
