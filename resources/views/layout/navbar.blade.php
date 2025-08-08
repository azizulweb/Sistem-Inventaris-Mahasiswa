<nav class="navbar p-0 fixed-top d-flex flex-row">
    <div class="navbar-menu-wrapper flex-grow d-flex align-items-stretch">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="mdi mdi-menu"></span>
        </button>
        <ul class="navbar-nav w-100">
            <li class="nav-item w-100">
                <form class="nav-link mt-2 mt-md-0 d-none d-lg-flex search">
                    <input type="text" class="form-control" placeholder="Search products">
                </form>
            </li>
        </ul>
        <ul class="navbar-nav navbar-nav-right">
            {{-- 🔔 Notification --}}
            @php
                $semuaNotifikasi = Auth::user()->notifikasis()->latest()->get();
                $jumlahBelumDibaca = $semuaNotifikasi->where('dibaca', false)->count();
            @endphp

            <li class="nav-item dropdown border-left">
                <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#"
                    data-toggle="dropdown">
                    <i class="mdi mdi-bell"></i>
                    @if ($jumlahBelumDibaca > 0)
                        <span class="count bg-danger">{{ $jumlahBelumDibaca }}</span>
                    @endif
                </a>

                <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list"
                    aria-labelledby="notificationDropdown"
                    style="min-width: 400px; max-height: 500px; overflow-y: auto; white-space: normal;">

                    <h6 class="p-3 mb-0 text-center text-muted">Pemberitahuan</h6>
                    <div class="dropdown-divider"></div>

                    {{-- Notifikasi Awal: 5 ditampilkan --}}
                    <div id="notif-terbatas">
                        @foreach ($semuaNotifikasi->take(5) as $notif)
                            <a href="{{ $notif->link }}" class="dropdown-item preview-item"
                                onclick="markAsRead({{ $notif->id }})">
                                <div class="preview-thumbnail">
                                    <div class="preview-icon bg-dark rounded-circle">
                                        <i class="mdi mdi-information-outline text-warning"></i>
                                    </div>
                                </div>
                                <div class="preview-item-content">
                                    <p class="preview-subject mb-1 {{ !$notif->dibaca ? 'font-weight-bold' : '' }}">
                                        {{ Str::limit($notif->pesan, 70) }}
                                    </p>
                                    <p class="text-muted ellipsis mb-0 small">
                                        {{ $notif->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </a>
                            <div class="dropdown-divider"></div>
                        @endforeach
                    </div>

                    {{-- Notifikasi Tambahan (Semua), disembunyikan dulu --}}
                    <div id="notif-semua" style="display: none;">
                        @foreach ($semuaNotifikasi->slice(5) as $notif)
                            <a href="{{ $notif->link }}" class="dropdown-item preview-item"
                                onclick="markAsRead({{ $notif->id }})">
                                <div class="preview-thumbnail">
                                    <div class="preview-icon bg-dark rounded-circle">
                                        <i class="mdi mdi-information-outline text-info"></i>
                                    </div>
                                </div>
                                <div class="preview-item-content">
                                    <p class="preview-subject mb-1 {{ !$notif->dibaca ? 'font-weight-bold' : '' }}">
                                        {{ Str::limit($notif->pesan, 70) }}
                                    </p>
                                    <p class="text-muted ellipsis mb-0 small">
                                        {{ $notif->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </a>
                            <div class="dropdown-divider"></div>
                        @endforeach
                    </div>

                    {{-- Tombol toggle --}}
                    @if ($semuaNotifikasi->count() > 5)
                        <p class="p-3 mb-0 text-center">
                            <a href="javascript:void(0)" onclick="tampilkanSemuaNotifikasi()">Notifikasi lainnya</a>
                        </p>
                    @endif
                </div>
            </li>

            <script>
                function markAsRead(id) {
                    fetch("/notifikasi/baca/" + id);
                }

                function tampilkanSemuaNotifikasi() {
                    document.getElementById('notif-semua').style.display = 'block'; // Tambah yang lama
                    const link = event.target;
                    if (link) {
                        link.style.display = 'none'; // Sembunyikan tombol "Notifikasi lainnya"
                    }
                }
            </script>

            {{-- Profile and LogOut --}}
            <li class="nav-item dropdown">
                <a class="nav-link" id="profileDropdown" href="#" data-toggle="dropdown">
                    <div class="navbar-profile">
                        <img class="img-xs rounded-circle" src="{{ asset('storage/' . Auth::user()->foto) }}"
                            alt="Profile">
                        <p class="mb-0 d-none d-sm-block navbar-profile-name">{{ Auth::user()->role }}</p>
                        <i class="mdi mdi-menu-down d-none d-sm-block"></i>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list"
                    aria-labelledby="profileDropdown">
                    <h6 class="p-3 mb-0">Profile</h6>
                    <div class="dropdown-divider"></div>
                    <form method="POST" action="{{ route('logout') }}" id="logout-form">
                        @csrf
                        <button type="submit"
                            class="dropdown-item preview-item border-0 bg-transparent w-100 text-start p-6">
                            <div class="preview-thumbnail">
                                <div class="preview-icon bg-dark rounded-circle">
                                    <i class="mdi mdi-logout text-danger"></i>
                                </div>
                            </div>
                            <div class="preview-item-content">
                                <p class="preview-subject mb-1">Log out</p>
                            </div>
                        </button>
                    </form>
                </div>
            </li>
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
            data-toggle="offcanvas">
            <span class="mdi mdi-format-line-spacing"></span>
        </button>
    </div>
</nav>
