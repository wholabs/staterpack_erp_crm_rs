<div class="d-flex flex-column h-100">
    <div class="d-flex align-items-center justify-content-between px-3 pt-3 pb-2 flex-shrink-0">
        <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-white text-decoration-none sidebar-brand">
            <i class="bi bi-hospital-fill fs-3 flex-shrink-0"></i>
            <span class="fs-5 fw-semibold ms-2 sidebar-text">ERP CRM RS</span>
        </a>
        <button class="btn btn-sm btn-outline-light d-lg-none" onclick="toggleSidebar()"><i class="bi bi-x-lg"></i></button>
    </div>
    <hr class="text-white-50 mx-3 my-2 flex-shrink-0">

    <nav class="nav flex-column px-2 flex-grow-1 sidebar-scroll" style="overflow-y: auto;">
        <small class="text-white-50 text-uppercase px-2 mb-1 sidebar-text" style="font-size: 11px; letter-spacing: 1px;">Dashboard</small>
        <a href="{{ route('dashboard') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 flex-shrink-0"></i>
            <span class="sidebar-text">Dashboard</span>
        </a>

        <small class="text-white-50 text-uppercase px-2 mt-3 mb-1 sidebar-text" style="font-size: 11px; letter-spacing: 1px;">ERP</small>
        <a href="{{ route('patients.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('patients.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill flex-shrink-0"></i>
            <span class="sidebar-text">Pasien</span>
        </a>
        @if(Auth::user()->isAdmin())
        <a href="{{ route('doctors.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('doctors.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge-fill flex-shrink-0"></i>
            <span class="sidebar-text">Dokter</span>
        </a>
        <a href="{{ route('polyclinics.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('polyclinics.*') ? 'active' : '' }}">
            <i class="bi bi-building-fill flex-shrink-0"></i>
            <span class="sidebar-text">Poli</span>
        </a>
        @endif
        <a href="{{ route('medicines.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('medicines.*','medicine-stocks.*') ? 'active' : '' }}">
            <i class="bi bi-capsule flex-shrink-0"></i>
            <span class="sidebar-text">Obat & Stok</span>
        </a>
        <a href="{{ route('bills.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('bills.*') ? 'active' : '' }}">
            <i class="bi bi-cash-stack flex-shrink-0"></i>
            <span class="sidebar-text">Kasir / Billing</span>
        </a>

        <small class="text-white-50 text-uppercase px-2 mt-3 mb-1 sidebar-text" style="font-size: 11px; letter-spacing: 1px;">CRM</small>
        <a href="{{ route('visits.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('visits.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check-fill flex-shrink-0"></i>
            <span class="sidebar-text">Kunjungan</span>
        </a>
        <a href="{{ route('schedules.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('schedules.*') ? 'active' : '' }}">
            <i class="bi bi-clock-fill flex-shrink-0"></i>
            <span class="sidebar-text">Jadwal Dokter</span>
        </a>
        <a href="{{ route('follow-ups.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('follow-ups.*') ? 'active' : '' }}">
            <i class="bi bi-bell-fill flex-shrink-0"></i>
            <span class="sidebar-text">Follow Up</span>
        </a>
        <a href="{{ route('feedbacks.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('feedbacks.*') ? 'active' : '' }}">
            <i class="bi bi-chat-left-text-fill flex-shrink-0"></i>
            <span class="sidebar-text">Feedback</span>
        </a>

        @if(Auth::user()->isAdmin())
        <hr class="text-white-50 mx-2 my-2">
        <a href="{{ route('reports.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-bar-graph-fill flex-shrink-0"></i>
            <span class="sidebar-text">Laporan</span>
        </a>
        @endif
    </nav>

    <hr class="text-white-50 mx-3 my-2 flex-shrink-0">
    <div class="px-3 pb-3 flex-shrink-0">
        <button class="nav-link border-0 bg-transparent w-100 text-start d-flex align-items-center gap-2 px-2 mb-1 d-none d-lg-flex" onclick="toggleSidebar()" title="Sembunyikan sidebar">
            <i class="bi bi-chevron-left flex-shrink-0 sidebar-collapse-icon"></i>
            <span class="sidebar-text">Sembunyikan</span>
        </button>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start d-flex align-items-center gap-2 px-2">
                <i class="bi bi-box-arrow-right flex-shrink-0"></i>
                <span class="sidebar-text">Logout</span>
            </button>
        </form>
    </div>
</div>