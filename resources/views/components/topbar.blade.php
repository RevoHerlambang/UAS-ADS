<header class="topbar">
    <button class="btn btn-link text-dark text-decoration-none d-md-none me-3 p-0" id="sidebarToggle" aria-label="Toggle Sidebar">
        <i class="bi bi-list fs-3"></i>
    </button>

    <h5 class="mb-0 fw-bold d-none d-md-block" style="color: var(--primary);">
        @yield('title', 'Dashboard')
    </h5>

    <div class="ms-auto d-flex align-items-center gap-3">
        {{-- Date Display --}}
        <div class="d-none d-lg-block text-muted small fw-medium">
            <i class="bi bi-calendar3 me-1"></i> {{ now()->translatedFormat('l, d F Y') }}
        </div>

        <div class="vr mx-2 d-none d-lg-block" style="opacity: 0.1;"></div>

        {{-- Notifications --}}
        <div class="dropdown">
            <button class="btn btn-light position-relative p-2 rounded-circle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="width: 40px; height: 40px; border: 1px solid #e8ecf0;">
                <i class="bi bi-bell-fill text-muted"></i>
                <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                    <span class="visually-hidden">Notifikasi Baru</span>
                </span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 py-0" style="width: 300px; border-radius: 12px; overflow: hidden;">
                <li class="p-3 border-bottom bg-light">
                    <span class="fw-bold fs-6">Notifikasi</span>
                </li>
                <li>
                    <a class="dropdown-item py-3 px-3 border-bottom" href="#">
                        <div class="d-flex gap-3">
                            <div class="text-primary"><i class="bi bi-info-circle-fill fs-4"></i></div>
                            <div>
                                <p class="mb-0 fw-medium small text-wrap">Selamat datang di Sistem Informasi Puskesmas.</p>
                                <small class="text-muted">Baru saja</small>
                            </div>
                        </div>
                    </a>
                </li>
                <li><a class="dropdown-item text-center text-primary py-2 small fw-bold" href="#">Lihat Semua</a></li>
            </ul>
        </div>

        {{-- User Profile Dropdown --}}
        <div class="dropdown">
            <button class="btn btn-light d-flex align-items-center gap-2 border-0 px-3 py-2 rounded-pill shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="background: white;">
                <img src="{{ Auth::user()->avatar_url }}" alt="Profile" class="rounded-circle" width="32" height="32" style="object-fit: cover;">
                <div class="d-none d-md-block text-start" style="line-height: 1.2;">
                    <div class="fw-bold" style="font-size: 0.85rem;">{{ Auth::user()->name }}</div>
                    <div class="text-muted" style="font-size: 0.75rem;">{{ Auth::user()->primary_role }}</div>
                </div>
                <i class="bi bi-chevron-down ms-1 text-muted small d-none d-md-block"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" style="border-radius: 10px; min-width: 200px;">
                <li class="px-3 py-2 border-bottom mb-1 d-md-none">
                    <div class="fw-bold">{{ Auth::user()->name }}</div>
                    <div class="text-muted small">{{ Auth::user()->primary_role }}</div>
                </li>
                <li><a class="dropdown-item py-2" href="#"><i class="bi bi-person me-2 text-muted"></i> Profil Saya</a></li>
                <li><a class="dropdown-item py-2" href="#"><i class="bi bi-gear me-2 text-muted"></i> Pengaturan</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item py-2 text-danger fw-medium">
                            <i class="bi bi-box-arrow-right me-2"></i> Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
