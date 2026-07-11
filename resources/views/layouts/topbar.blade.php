<nav class="navbar navbar-expand-lg bg-white shadow-sm py-3 px-4">
    <div class="container-fluid justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-outline-primary" onclick="toggleSidebar()"><i class="bi bi-list fs-5"></i></button>
            <h5 class="m-0 text-primary fw-bold">@yield('title', 'Dashboard')</h5>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small d-none d-md-inline">{{ now()->format('l, d F Y') }}</span>
            <div class="dropdown">
                <button class="btn btn-light border dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle fs-5 text-primary"></i>
                    <span class="d-none d-sm-inline">{{ Auth::user()->name }}</span>
                    <span class="badge bg-{{ Auth::user()->role === 'admin' ? 'danger' : (Auth::user()->role === 'doctor' ? 'success' : 'info') }}">
                        {{ ucfirst(Auth::user()->role) }}
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>