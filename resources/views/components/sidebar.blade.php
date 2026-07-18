<style>
    .sidebar-brand {
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        text-decoration: none;
        color: white;
    }
    
    .sidebar-brand-icon {
        width: 40px;
        height: 40px;
        background: rgba(255,255,255,0.2);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    
    .sidebar-brand-text {
        font-weight: 700;
        font-size: 1.1rem;
        line-height: 1.2;
    }
    
    .sidebar-nav {
        padding: 1rem 0;
        list-style: none;
        margin: 0;
    }
    
    .sidebar-heading {
        padding: 0.5rem 1.5rem;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: rgba(255,255,255,0.5);
        font-weight: 600;
        margin-top: 1rem;
    }
    
    .nav-item {
        padding: 0.2rem 1rem;
    }
    
    .nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 0.75rem 1rem;
        color: rgba(255,255,255,0.8);
        text-decoration: none;
        border-radius: 8px;
        transition: all 0.2s;
        font-size: 0.95rem;
        font-weight: 500;
    }
    
    .nav-link:hover, .nav-item.active .nav-link {
        background: rgba(255,255,255,0.1);
        color: white;
    }
    
    .nav-link i {
        font-size: 1.2rem;
        width: 24px;
        text-align: center;
    }
</style>

<nav id="sidebar">
    <a href="#" class="sidebar-brand">
        <div class="sidebar-brand-icon">
            <i class="bi bi-hospital"></i>
        </div>
        <div class="sidebar-brand-text">
            Sistem<br>Puskesmas
        </div>
    </a>

    <ul class="sidebar-nav">
        {{-- Menu Administrator --}}
        @role('Administrator')
            <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <div class="sidebar-heading">Master Data</div>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="bi bi-people-fill"></i>
                    <span>Pengguna & Role</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="bi bi-building-fill-add"></i>
                    <span>Poliklinik</span>
                </a>
            </li>
            
            <div class="sidebar-heading">Laporan</div>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i>
                    <span>Laporan Kunjungan</span>
                </a>
            </li>
        @endrole
        
        {{-- Menu Dokter --}}
        @role('Dokter')
            <li class="nav-item {{ request()->routeIs('dokter.dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('dokter.dashboard') }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard Dokter</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="bi bi-clipboard2-pulse-fill"></i>
                    <span>Pemeriksaan Pasien</span>
                </a>
            </li>
        @endrole
        
        {{-- Menu Perawat --}}
        @role('Perawat')
            <li class="nav-item {{ request()->routeIs('perawat.dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('perawat.dashboard') }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard Perawat</span>
                </a>
            </li>
        @endrole
        
        {{-- Menu Apoteker --}}
        @role('Apoteker')
            <li class="nav-item {{ request()->routeIs('apoteker.dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('apoteker.dashboard') }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard Apoteker</span>
                </a>
            </li>
        @endrole
        
        {{-- Menu Petugas Pelayanan --}}
        @role('Petugas Pelayanan')
            <li class="nav-item {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('petugas.dashboard') }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard Petugas</span>
                </a>
            </li>
        @endrole
    </ul>
</nav>
