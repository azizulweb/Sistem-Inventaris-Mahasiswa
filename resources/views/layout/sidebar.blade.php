<nav class="sidebar sidebar-offcanvas" id="sidebar">
    @if (Auth::user()->role == 'admin')
        <ul class="nav">
            <li class="nav-item profile">
                <div class="profile-desc">
                    <div class="profile-pic">
                        <div class="count-indicator">
                            <img class="img-xs rounded-circle" src="{{ asset('storage/' . Auth::user()->foto) }}"
                                alt="Profile">
                            <span class="count bg-success"></span>
                        </div>
                        <div class="profile-name">
                            <h5 class="mb-0 font-weight-normal ">{{ Auth::user()->username }}</h5>
                            <span>{{ Auth::user()->role }}</span>
                        </div>
                    </div>
                </div>
            </li>
            <li class="nav-item nav-category">
                <span class="nav-link">Navigation</span>
            </li>
            <li class="nav-item menu-items">
                <a class="nav-link" href="{{ url('/dashboard') }}">
                    <span class="menu-icon">
                        <i class="mdi mdi-speedometer"></i>
                    </span>
                    <span class="menu-title">Dashboard</span>
                </a>
            </li>
            <li class="nav-item menu-items">
                <a class="nav-link" href="{{ url('/anggota') }}">
                    <span class="menu-icon">
                        <i class="mdi mdi-contacts"></i>
                    </span>
                    <span class="menu-title">Data User</span>
                </a>
            </li>
            <li class="nav-item menu-items">
                <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false"
                    aria-controls="ui-basic">
                    <span class="menu-icon">
                        <i class="mdi mdi-table-large"></i>
                    </span>
                    <span class="menu-title">Data Barang </span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse" id="ui-basic">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('organisasi.bem') }}">BEM</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('organisasi.himpunan') }}">Himpunan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('organisasi.ukm') }}">UKM</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item menu-items">
                <a class="nav-link" href="/admin-peminjaman">
                    <span class="menu-icon">
                        <i class="mdi mdi-playlist-play"></i>
                    </span>
                    <span class="menu-title">Peminjaman</span>
                </a>
            </li>
            <li class="nav-item menu-items">
                <a class="nav-link" href="/admin-pengembalian">
                    <span class="menu-icon">
                        <i class="mdi mdi-chart-bar"></i>
                    </span>
                    <span class="menu-title">Pengembalian</span>
                </a>
            </li>
            <li class="nav-item menu-items">
                <a class="nav-link" href="/pengajuan-barang">
                    <span class="menu-icon">
                        <i class="mdi mdi-laptop"></i>
                    </span>
                    <span class="menu-title">Pengajuan Barang</span>
                </a>
            </li>
            <li class="nav-item menu-items">
                <a class="nav-link" data-toggle="collapse" href="#auth-admin" aria-expanded="false"
                    aria-controls="auth-admin">
                    <span class="menu-icon">
                        <i class="mdi mdi-file-document-box"></i>
                    </span>
                    <span class="menu-title">Laporan</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse" id="auth-admin">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"> <a class="nav-link" href="/laporan-barang">Laporan Barang</a></li>
                        <li class="nav-item"> <a class="nav-link" href="/laporan/peminjaman-pengembalian">Laporan
                                Transaksi</a></li>
                        <li class="nav-item"> <a class="nav-link" href="/laporan/pengajuan">Laporan Pengajuan </a>
                        </li>
                    </ul>
                </div>
            </li>
        </ul>
    @elseif (Auth::user()->role == 'presma')
        <ul class="nav">
            <li class="nav-item profile">
                <div class="profile-desc">
                    <div class="profile-pic">
                        <div class="count-indicator">
                            <img class="img-xs rounded-circle" src="{{ asset('storage/' . Auth::user()->foto) }}"
                                alt="Profile">
                            <span class="count bg-success"></span>
                        </div>
                        <div class="profile-name">
                            <h5 class="mb-0 font-weight-normal ">{{ Auth::user()->username }}</h5>
                            <span>{{ Auth::user()->role }}</span>
                        </div>
                    </div>
                    <a href="#" id="profile-dropdown" data-toggle="dropdown"><i
                            class="mdi mdi-dots-vertical"></i></a>
                    <div class="dropdown-menu dropdown-menu-right sidebar-dropdown preview-list"
                        aria-labelledby="profile-dropdown">
                        <a href="#" class="dropdown-item preview-item">
                            <div class="preview-thumbnail">
                                <div class="preview-icon bg-dark rounded-circle">
                                    <i class="mdi mdi-border-color text-waring"></i>
                                </div>
                            </div>
                            <div class="preview-item-content">
                                <p class="preview-subject ellipsis mb-1 text-small">Edit </p>
                            </div>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item preview-item">
                            <div class="preview-thumbnail">
                                <div class="preview-icon bg-dark rounded-circle">
                                    <i class="mdi mdi-delete text-info"></i>
                                </div>
                            </div>
                            <div class="preview-item-content">
                                <p class="preview-subject ellipsis mb-1 text-small">Delete</p>
                            </div>
                        </a>
                        <div class="dropdown-divider"></div>
                    </div>
                </div>
            </li>
            <li class="nav-item nav-category">
                <span class="nav-link">Navigation</span>
            </li>
            <li class="nav-item menu-items">
                <a class="nav-link" data-toggle="collapse" href="#auth-presma" aria-expanded="false"
                    aria-controls="auth-presma">
                    <span class="menu-icon">
                        <i class="mdi mdi-file-document-box"></i>
                    </span>
                    <span class="menu-title">Laporan</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse" id="auth-presma">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"> <a class="nav-link" href="/laporan-barang">Laporan Barang</a></li>
                        <li class="nav-item"> <a class="nav-link" href="/laporan/peminjaman-pengembalian">Laporan
                                Transaksi</a></li>
                        <li class="nav-item"> <a class="nav-link" href="/laporan/pengajuan">Laporan Pengajuan</a>
                        </li>
                    </ul>
                </div>
            </li>
        </ul>
    @elseif(Auth::user()->role == 'anggota')
        {{-- user --}}
        <ul class="nav">
            <li class="nav-item profile">
                <div class="profile-desc">
                    <div class="profile-pic">
                        <div class="count-indicator">
                            <img class="img-xs rounded-circle" src="{{ asset('storage/' . Auth::user()->foto) }}"
                                alt="Profile">
                            <span class="count bg-success"></span>
                        </div>
                        <div class="profile-name">
                            <h5 class="mb-0 font-weight-normal ">{{ Auth::user()->username }}</h5>
                            <span>{{ Auth::user()->role }}</span>
                        </div>
                    </div>
                </div>
            </li>
            <li class="nav-item nav-category">
                <span class="nav-link">Navigation</span>
            </li>
            <li class="nav-item menu-items">
                <a class="nav-link" href="{{ url('/dashboard') }}">
                    <span class="menu-icon">
                        <i class="mdi mdi-speedometer"></i>
                    </span>
                    <span class="menu-title">Dashboard</span>
                </a>
            </li>
            {{-- SUBSIDEBAR --}}
            <li class="nav-item menu-items">
                <a class="nav-link" data-toggle="collapse" href="#auth" aria-expanded="false"
                    aria-controls="auth">
                    <span class="menu-icon">
                        <i class="mdi mdi-playlist-play"></i>
                    </span>
                    <span class="menu-title">Peminjaman</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse" id="auth">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"> <a class="nav-link" href="/peminjaman-user">Request Peminjaman</a></li>
                        <li class="nav-item"> <a class="nav-link" href="/riwayat-peminjaman">Riwayat Peminjaman</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item menu-items">
                <a class="nav-link" data-toggle="collapse" href="#pengembalian" aria-expanded="false"
                    aria-controls="pengembalian">
                    <span class="menu-icon">
                        <i class="mdi mdi-laptop"></i>
                    </span>
                    <span class="menu-title">Pengembalian</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse" id="pengembalian">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"> <a class="nav-link" href="/pengembalian-user">request Pengembalian</a>
                        </li>
                        <li class="nav-item"> <a class="nav-link" href="/riwayat-pengembalian">Riwayat
                                Pengembalian</a></li>
                    </ul>
                </div>
            </li>
            <li class="nav-item menu-items">
                <a class="nav-link" href="/user-pengajuan">
                    <span class="menu-icon">
                        <i class="mdi mdi-file-document-box"></i>
                    </span>
                    <span class="menu-title">Pengajuan Barang</span>
                </a>
            </li>
        </ul>
    @endif
</nav>
