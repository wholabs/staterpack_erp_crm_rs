<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'ERP CRM RS') }} - @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --sidebar-width: 260px; --sidebar-collapsed: 70px; }
        body { background-color: #f8f9fa; overflow-x: hidden; }
        .sidebar { width: var(--sidebar-width); height: 100vh; background: linear-gradient(180deg, #0d6efd 0%, #0a58ca 100%); transition: width .25s ease; z-index: 1040; }
        .sidebar.collapsed { width: var(--sidebar-collapsed); }
        .sidebar .nav-link { color: rgba(255,255,255,.8); padding: .65rem .75rem; border-radius: .375rem; margin-bottom: .125rem; white-space: nowrap; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255,255,255,.15); color: #fff; }
        .sidebar .nav-link i { width: 1.25rem; font-size: 1.15rem; text-align: center; }
        .sidebar.collapsed .sidebar-text,
        .sidebar.collapsed .sidebar-brand span,
        .sidebar.collapsed small,
        .sidebar.collapsed hr { display: none; }
        .sidebar.collapsed .nav-link { justify-content: center !important; padding: .65rem; }
        .sidebar.collapsed .nav-link i { width: auto; font-size: 1.3rem; }
        .sidebar.collapsed .d-flex.align-items-center.justify-content-between { justify-content: center !important; }
        .sidebar.collapsed .sidebar-collapse-icon { transform: rotate(180deg); }
        .sidebar-collapse-icon { transition: transform .25s ease; }
        .sidebar-scroll::-webkit-scrollbar { width: 4px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,.3); border-radius: 4px; }
        .sidebar-scroll { scrollbar-width: thin; scrollbar-color: rgba(255,255,255,.3) transparent; min-height: 0; }
        .sidebar .d-flex.flex-column.h-100 { min-height: 0; }
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; transition: margin-left .25s ease; }
        .main-content.expanded { margin-left: var(--sidebar-collapsed); }
        .stat-card { border: none; border-radius: .75rem; box-shadow: 0 .125rem .25rem rgba(0,0,0,.04); transition: transform .15s; }
        .stat-card:hover { transform: translateY(-2px); }
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); width: var(--sidebar-width) !important; height: 100vh; overflow-y: auto; transition: transform .25s ease; }
            .sidebar.show { transform: translateX(0); }
            .sidebar.collapsed { width: var(--sidebar-width) !important; }
            .sidebar.collapsed .sidebar-text,
            .sidebar.collapsed .sidebar-brand span,
            .sidebar.collapsed small,
            .sidebar.collapsed hr { display: inline; }
            .sidebar.collapsed .nav-link { justify-content: flex-start !important; padding: .65rem .75rem !important; }
            .sidebar.collapsed .nav-link i { width: 1.25rem; font-size: 1.15rem; }
            .sidebar-backdrop { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.5); z-index: 1035; }
            .sidebar-backdrop.show { display: block; }
            .main-content { margin-left: 0; }
            .main-content.expanded { margin-left: 0; }
        }
    </style>
    @yield('styles')
</head>
<body>
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>
    <div class="d-flex">
        <div class="sidebar position-fixed top-0 start-0" id="mainSidebar">
            @include('layouts.sidebar')
        </div>
        <div class="main-content flex-grow-1">
            @include('layouts.topbar')
            <div class="container-fluid py-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('mainSidebar');
            const content = document.getElementById('mainContent');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (window.innerWidth <= 991.98) {
                sidebar.classList.toggle('show');
                backdrop.classList.toggle('show');
            } else {
                sidebar.classList.toggle('collapsed');
                content.classList.toggle('expanded');
                localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed') ? '1' : '0');
            }
        }
        document.addEventListener('DOMContentLoaded', function() {
            if (localStorage.getItem('sidebarCollapsed') === '1' && window.innerWidth > 991.98) {
                document.getElementById('mainSidebar').classList.add('collapsed');
                document.getElementById('mainContent').classList.add('expanded');
            }
        });
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('mainSidebar');
            const content = document.getElementById('mainContent');
            if (window.innerWidth <= 991.98) {
                sidebar.classList.remove('collapsed');
                content.classList.remove('expanded');
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
