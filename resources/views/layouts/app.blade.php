<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Admin</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --bg-main: #020617;
            --bg-card: #020617;
            --bg-sidebar: radial-gradient(circle at top left, #1d4ed8, #020617 55%);
            --accent: #3b82f6;
            --accent-soft: rgba(59, 130, 246, 0.15);
            --text-main: #e5e7eb;
            --text-muted: #9ca3af;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background:
                radial-gradient(circle at top left, rgba(56, 189, 248, 0.18), transparent 55%),
                radial-gradient(circle at bottom right, rgba(129, 140, 248, 0.22), transparent 55%),
                var(--bg-main);
            color: var(--text-main);
        }

        /* Layout wrapper */
        .layout-shell {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: var(--bg-sidebar);
            color: #e5e7eb;
            padding: 22px 18px;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(148, 163, 184, 0.25);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 26px;
            padding: 0 4px;
        }

        .sidebar-brand-icon {
            width: 32px;
            height: 32px;
            border-radius: 12px;
            background: radial-gradient(circle at 20% 20%, #38bdf8, #1d4ed8 55%, #020617);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .sidebar-title {
            font-weight: 700;
            letter-spacing: 0.04em;
            font-size: 14px;
            text-transform: uppercase;
            color: #cbd5f5;
        }

        .sidebar-subtitle {
            font-size: 11px;
            color: var(--text-muted);
        }

        .sidebar-nav {
            margin-top: 10px;
            flex: 1;
        }

        .sidebar-section-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #9ca3af;
            margin: 18px 6px 6px;
        }

        .sidebar a.nav-link {
            border-radius: 12px;
            padding: 10px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #cbd5f5;
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 4px;
            transition: all 0.18s ease-out;
        }

        .sidebar a.nav-link i {
            font-size: 16px;
        }

        .sidebar a.nav-link:hover {
            background: rgba(15, 23, 42, 0.55);
            transform: translateX(2px);
        }

        .sidebar a.nav-link.active {
            background: linear-gradient(90deg, #4f46e5, #22d3ee);
            color: white;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.5);
        }

        .sidebar a.nav-link.active i {
            color: white;
        }

        .sidebar-footer {
            margin-top: 10px;
            font-size: 11px;
            color: var(--text-muted);
            opacity: 0.8;
        }

        /* CONTENT AREA */
        .content-area {
            flex: 1;
            padding: 22px 30px;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: rgba(15, 23, 42, 0.88);
            border-radius: 18px;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid rgba(148, 163, 184, 0.35);
            box-shadow: 0 18px 35px rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(20px);
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .topbar-left h5 {
            margin: 0;
            font-weight: 600;
        }

        .topbar-left span {
            font-size: 12px;
            color: var(--text-muted);
        }

        .topbar-search {
            max-width: 320px;
            width: 100%;
            position: relative;
        }

        .topbar-search input {
            width: 100%;
            border-radius: 999px;
            border: 1px solid rgba(148, 163, 184, 0.5);
            background: rgba(15, 23, 42, 0.7);
            padding: 7px 32px;
            font-size: 13px;
            color: var(--text-main);
        }

        .topbar-search i {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 14px;
            color: var(--text-muted);
        }

        .topbar-right-icons i {
            font-size: 18px;
            margin-left: 14px;
            color: var(--text-muted);
            cursor: pointer;
        }

        .topbar-right-icons i:hover {
            color: var(--accent);
        }

        .page-shell {
            margin-top: 18px;
        }

        /* Override bootstrap cards to match theme */
        .card {
            background: rgba(15, 23, 42, 0.92);
            border-radius: 18px;
            border: 1px solid rgba(148, 163, 184, 0.28);
            color: var(--text-main);
        }

        .table {
            color: var(--text-main);
        }

        .table thead {
            background: rgba(30, 64, 175, 0.4);
        }

        .table tbody tr:hover {
            background-color: rgba(15, 23, 42, 0.7);
        }

        .alert-success {
            background-color: rgba(22, 163, 74, 0.12);
            border-color: rgba(22, 163, 74, 0.6);
            color: #bbf7d0;
        }

        .alert-danger {
            background-color: rgba(239, 68, 68, 0.12);
            border-color: rgba(239, 68, 68, 0.75);
            color: #fecaca;
        }

        .btn-primary {
            background: linear-gradient(90deg, #4f46e5, #22d3ee);
            border: none;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        .btn-outline-primary {
            border-color: #4f46e5;
            color: #bfdbfe;
        }

        .btn-outline-primary:hover {
            background: #4f46e5;
            color: #fff;
        }

        @media (max-width: 992px) {
            .sidebar {
                display: none; /* بسيط للجوال */
            }
            .content-area {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<div class="layout-shell">

    {{-- Sidebar --}}
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon">
                <i class="bi bi-book"></i>
            </div>
            <div>
                <div class="sidebar-title">AYA LIBRARY</div>
                <div class="sidebar-subtitle">Admin Panel</div>
            </div>
        </div>

        <nav class="sidebar-nav">

            <div class="sidebar-section-label">Overview</div>
            <a href="{{ route('dashboard.index') }}"
               class="nav-link {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>

            <div class="sidebar-section-label">Library</div>

            <a href="{{ route('book.index') }}"
               class="nav-link {{ request()->routeIs('book.*') ? 'active' : '' }}">
                <i class="bi bi-book"></i>
                <span>Books</span>
            </a>

            <a href="{{ route('type.index') }}"
               class="nav-link {{ request()->routeIs('type.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i>
                <span>Types</span>
            </a>

            <a href="{{ route('category.index') }}"
               class="nav-link {{ request()->routeIs('category.*') ? 'active' : '' }}">
                <i class="bi bi-folder2-open"></i>
                <span>Categories</span>
            </a>

            <a href="{{ route('classification.index') }}"
               class="nav-link {{ request()->routeIs('classification.*') ? 'active' : '' }}">
                <i class="bi bi-list-ul"></i>
                <span>Classifications</span>
            </a>

            {{-- زر Logout --}}
            <div class="mt-3">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="nav-link w-100 text-start border-0 bg-transparent">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>

        </nav>

        <div class="sidebar-footer">
            &copy; {{ date('Y') }} Aya Library<br>
            <span style="opacity:.7;">Designed for study project</span>
        </div>
    </aside>

    {{-- Content --}}
    <main class="content-area">

        {{-- Topbar --}}
        <div class="topbar">
            <div class="topbar-left">
                <h5>Welcome back..</h5>
                <span>Monitor your library statistics and manage data.</span>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="topbar-right-icons">
                    <i class="bi bi-bell"></i>
                    <i class="bi bi-person-circle"></i>
                </div>
            </div>
        </div>

        <div class="page-shell">

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="alert alert-success mt-3">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger mt-3">
                    <ul class="mb-0">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Page Content --}}
            <div class="mt-3">
                @yield('content')
            </div>

        </div>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
