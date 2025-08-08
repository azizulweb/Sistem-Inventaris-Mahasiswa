@extends('layout.app')
@section('content')
    {{-- Selamat Datang di Website Inventory --}}
    <div class="row">
        <div class="col-12 grid-margin stretch-card">
            <div class="card corona-gradient-card">
                <div class="card-body py-0 px-0 px-sm-3">
                    <div class="row align-items-center">
                        <div class="col-4 col-sm-3 col-xl-2">
                            <img src="{{ asset('corona/template/assets/images/dashboard/Group126@2x.png') }}"
                                class="gradient-corona-img img-fluid" alt="">
                        </div>
                        <div class="col-xl-8 text-center">
                            <h4 class="mb-1 mb-sm-0">Selamat Datang di Website Inventory</h4>
                            <p class="mb-0 font-weight-normal d-none d-sm-block">Website untuk Inventaris Organisasi
                                Kemahasiswaan</p>
                            <p class="mb-0 font-weight-normal d-none d-sm-block">Universitas Insan Pembangunan Indonesia</p>
                        </div>
                        <div class="col-3 col-sm-2 col-xl-2 pl-0 text-center">
                            <span>
                                {{-- <a href="https://www.bootstrapdash.com/product/corona-admin-template/" target="_blank" class="btn btn-outline-light btn-rounded get-started-btn">Upgrade to PRO</a> --}}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Dashboard --}}
    <div class="row">
        {{-- Statistik Peminjaman --}}
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Statistic Peminjaman</h4>
                    <canvas id="historiPeminjamanChart" style="width:100%; height:500px;"></canvas>
                </div>
            </div>
        </div>

        {{-- History Peminjaman --}}
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-row justify-content-between">
                        <h4 class="card-title mb-1">History Peminjaman</h4>
                        <p class="text-muted mb-1">Update</p>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="preview-list">

                                @forelse ($historiPeminjaman as $item)
                                    <div class="preview-item border-bottom d-flex align-items-start py-2">
                                        <div class="preview-thumbnail mr-3">
                                            {{-- Gambar barang: cek dulu --}}
                                            @php
                                                $gambarPath = optional($item->barang)->gambar;
                                            @endphp

                                            @if ($gambarPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($gambarPath))
                                                <img src="{{ asset('storage/' . $gambarPath) }}" alt="Foto Barang"
                                                    class="rounded" style="width:50px; height:50px; object-fit:cover;">
                                            @else
                                                {{-- fallback icon jika tidak ada gambar --}}
                                                <div class="bg-secondary rounded d-flex align-items-center justify-content-center"
                                                    style="width:50px; height:50px;">
                                                    <i class="mdi mdi-package-variant-closed text-white"></i>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="preview-item-content d-sm-flex flex-grow">
                                            <div class="flex-grow">
                                                <h6 class="preview-subject mb-1">{{ $item->barang->nama_barang ?? '-' }}
                                                </h6>

                                                {{-- Tampilkan organisasi peminjam (user->organisasi) --}}
                                                <p class="text-muted mb-0">
                                                    {{ optional($item->user->organisasi)->nama_organisasi ?? ($item->user->username ?? '-') }}
                                                </p>
                                            </div>

                                            <div class="ml-auto text-sm-right pt-2 pt-sm-0">
                                                {{-- Tampilkan waktu peminjaman (relatif) --}}
                                                <p class="text-muted mb-0">
                                                    {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->diffForHumans() }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-center text-muted mt-3">Belum ada peminjaman (approved) dalam 7 hari
                                        terakhir.</p>
                                @endforelse

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
    <div>
        @include('layout.footer')
    </div>
@endsection

{{-- -chart js --}}
@push('scripts')
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Data yang dikirim dari controller
        const labels = {!! json_encode($labels ?? []) !!};
        const datasets = {!! json_encode($datasets ?? []) !!};

        // Jika tidak ada data, tampilkan pesan
        if (!datasets || datasets.length === 0) {
            const canvas = document.getElementById('historiPeminjamanChart');
            if (canvas) {
                const parent = canvas.closest('.card-body');
                const p = document.createElement('p');
                p.className = 'text-left mt-4';
                p.innerText = 'Tidak ada data peminjaman (approved) untuk 5 bulan terakhir.';
                parent.appendChild(p);
                canvas.style.display = 'none';
            }
        } else {
            const ctx = document.getElementById('historiPeminjamanChart').getContext('2d');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: datasets
                },
                options: {
                    responsive: true,
                    // maintainAspectRatio: false, // biar chart memenuhi tinggi card
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            position: 'top', // legend di atas
                            align: 'start', // rata kiri
                            labels: {
                                boxWidth: 20,
                                padding: 15,
                                maxWidth: 200
                            }
                        },
                        tooltip: {
                            enabled: true
                        }
                    },
                    scales: {
                        x: {
                            stacked: false,
                            ticks: {
                                autoSkip: false,
                                maxRotation: 45,
                                minRotation: 45
                            }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        }
    </script>
@endpush
