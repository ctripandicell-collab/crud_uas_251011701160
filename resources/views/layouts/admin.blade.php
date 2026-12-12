<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | Data Hewan Peliharaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body { background:#f4f6f9; }
        .sidebar { width:240px; min-height:100vh; background:#212b3b; position:fixed; top:0; left:0; z-index:1030; transition:.25s; }
        .sidebar .brand { color:#fff; font-weight:700; padding:1.1rem 1.25rem; font-size:1.15rem; border-bottom:1px solid #2f3b50; }
        .sidebar a.nav-link { color:#b8c2d3; padding:.75rem 1.25rem; }
        .sidebar a.nav-link:hover, .sidebar a.nav-link.active { color:#fff; background:#2f3b50; }
        .content-wrap { margin-left:240px; }
        .topbar { background:#fff; box-shadow:0 1px 3px rgba(0,0,0,.08); }
        .thumb { width:56px; height:56px; object-fit:cover; border-radius:8px; }
        @media (max-width: 991px) {
            .sidebar { left:-240px; }
            .sidebar.show { left:0; }
            .content-wrap { margin-left:0; }
        }
    </style>
    @stack('styles')
</head>
<body>
<aside class="sidebar" id="sidebar">
    <div class="brand"><i class="bi bi-paw-fill me-2"></i>PetData</div>
    <nav class="nav flex-column mt-2">
        <a class="nav-link" href="{{ route('home') }}" target="_blank"><i class="bi bi-globe me-2"></i>Lihat Website</a>
        <a class="nav-link {{ request()->routeIs('hewan.*') ? 'active' : '' }}" href="{{ route('hewan.index') }}">
            <i class="bi bi-database me-2"></i>Data Hewan
        </a>
    </nav>
</aside>

<div class="content-wrap">
    <header class="topbar d-flex align-items-center justify-content-between px-3 py-2">
        <button class="btn btn-light d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
            <i class="bi bi-list"></i>
        </button>
        <span class="fw-semibold d-none d-lg-inline">Dashboard</span>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small"><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right me-1"></i>Logout</button>
            </form>
        </div>
    </header>

    <main class="p-3 p-md-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="px-4 py-3 text-muted small border-top bg-white">
        &copy; {{ date('Y') }} Wahyudin (251011701160) &bull; Prodi Sistem Informasi &mdash; Universitas Pamulang
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@stack('scripts')
</body>
</html>
