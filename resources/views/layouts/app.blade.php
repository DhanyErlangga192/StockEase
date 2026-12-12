<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'StockEase') | Inventory Management</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --bg-main: #0b1120;
            --bg-sidebar: #111c30;
            --bg-card: #151f32;
            --border-color: #26344d;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --text-main: #ffffff;
            --text-muted: #94a3b8;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg-main);
            color: var(--text-main);
            font-family: Arial, sans-serif;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border-color);
            position: fixed;
            top: 0;
            left: 0;
            padding: 28px 15px;
            z-index: 1050;
            transition: transform 0.3s ease;
        }

        .brand {
            color: #3b82f6;
            font-size: 27px;
            font-weight: bold;
            padding: 0 15px;
            margin-bottom: 45px;
            letter-spacing: -0.7px;
        }

        .sidebar .nav-link {
            color: var(--text-muted);
            padding: 13px 15px;
            margin-bottom: 7px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .sidebar .nav-link:hover {
            background: rgba(37, 99, 235, 0.13);
            color: white;
            transform: translateX(3px);
        }

        .sidebar .nav-link.active {
            background: var(--primary);
            color: white;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        }

        /* Sidebar Close Button */
        .sidebar-close {
            display: none;
            background: transparent;
            border: none;
            color: white;
            font-size: 25px;
            cursor: pointer;
        }

        /* Sidebar Overlay */
        .sidebar-overlay {
            display: none;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 30px;
            min-height: 100vh;
            min-width: 0;
        }

        /* Topbar */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .page-title {
            font-size: 25px;
            font-weight: bold;
            margin: 0;
            letter-spacing: -0.5px;
        }

        /* Mobile Menu Button */
        .menu-toggle {
            display: none;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            color: white;
            border-radius: 8px;
            width: 42px;
            height: 42px;
            font-size: 22px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .menu-toggle:hover {
            background: var(--primary);
            border-color: var(--primary);
        }

        .user-info {
            color: var(--text-muted);
            font-size: 14px;
        }

        /* Content Cards */
        .content-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 25px;
            transition: border-color 0.2s ease, transform 0.2s ease;
        }

        .content-card:hover {
            border-color: #344767;
        }

        /* Logout Button */
        .btn-logout {
            background: transparent;
            border: 1px solid #334155;
            color: #f87171;
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .btn-logout:hover {
            background: #7f1d1d;
            border-color: #7f1d1d;
            color: white;
        }

        /* General Buttons */
        .btn {
            transition: all 0.2s ease;
        }

        /* Tables */
        .table {
            vertical-align: middle;
        }

        .table thead th {
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
        }

        .table tbody td {
            font-size: 14px;
        }

        /* Form Controls */
        .form-control,
        .form-select {
            border-radius: 8px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.2);
        }

        /* Tablet */
        @media (max-width: 992px) {
            .main-content {
                padding: 24px;
            }

            .content-card {
                padding: 20px;
            }
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {

            .sidebar {
                width: 280px;
                max-width: 85%;
                height: 100vh;
                min-height: 100vh;
                overflow-y: auto;
                transform: translateX(-100%);
                padding: 22px 15px;
                border-right: 1px solid var(--border-color);
                border-bottom: none;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 30px;
            }

            .brand {
                margin-bottom: 0;
                font-size: 25px;
                padding: 0 10px;
            }

            .sidebar-close {
                display: block;
            }

            .sidebar .nav-link {
                margin-bottom: 6px;
            }

            /* Overlay */
            .sidebar-overlay {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.65);
                z-index: 1040;
                opacity: 0;
                visibility: hidden;
                transition: all 0.3s ease;
            }

            .sidebar-overlay.show {
                opacity: 1;
                visibility: visible;
            }

            /* Main Content */
            .main-content {
                margin-left: 0;
                padding: 20px 15px;
                width: 100%;
            }

            /* Topbar */
            .topbar {
                margin-bottom: 24px;
                padding-bottom: 15px;
                gap: 12px;
            }

            .topbar-left {
                gap: 10px;
                min-width: 0;
            }

            .menu-toggle {
                display: flex;
                flex-shrink: 0;
            }

            .page-title {
                font-size: 21px;
            }

            .content-card {
                padding: 18px;
            }
        }

        /* Small Mobile */
        @media (max-width: 480px) {

            .main-content {
                padding: 16px 12px;
            }

            .topbar {
                align-items: center;
                flex-direction: row;
            }

            .topbar-left {
                flex: 1;
            }

            .page-title {
                font-size: 18px;
            }

            .topbar > div {
                width: auto;
                justify-content: flex-end;
                gap: 8px !important;
            }

            .user-info {
                font-size: 11px;
            }

            .btn-logout {
                padding: 7px 10px;
                font-size: 12px;
            }

            .content-card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">

        <div class="sidebar-header">

            <div class="brand">
                StockEase
            </div>

            <button type="button" class="sidebar-close" id="sidebarClose" aria-label="Close menu">
                <i class="bi bi-x-lg"></i>
            </button>

        </div>

        <nav class="nav flex-column">

            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}"
                class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard
            </a>

            <!-- Categories -->
            <a href="{{ route('categories.index') }}"
                class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags me-2"></i>
                Categories
            </a>

            <!-- Items -->
            <a href="{{ route('items.index') }}"
                class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam me-2"></i>
                Items
            </a>

            <!-- Stock Transactions -->
            <a href="{{ route('stock-transactions.index') }}"
                class="nav-link {{ request()->routeIs('stock-transactions.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right me-2"></i>
                Stock Transactions
            </a>

            <!-- Transaction History -->
            <a href="{{ route('transaction-history.index') }}"
                class="nav-link {{ request()->routeIs('transaction-history.*') ? 'active' : '' }}">
                <i class="bi bi-clock-history me-2"></i>
                Transaction History
            </a>

            <!-- User Management (Admin Only) -->
            @auth
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('users.index') }}"
                        class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="bi bi-people me-2"></i>
                        User Management
                    </a>
                @endif
            @endauth

        </nav>

    </aside>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Main Content -->
    <main class="main-content">

        <header class="topbar">

            <div class="topbar-left">

                <!-- Hamburger Button -->
                <button type="button" class="menu-toggle" id="menuToggle" aria-label="Open menu">
                    <i class="bi bi-list"></i>
                </button>

                <h1 class="page-title">
                    @yield('page-title', 'Dashboard')
                </h1>

            </div>

            <div class="d-flex align-items-center gap-3">

                <span class="user-info">
                    {{ Auth::user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="btn btn-logout">
                        Logout
                    </button>
                </form>

            </div>

        </header>

        @yield('content')

    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Sidebar Script -->
    <script>
        const sidebar = document.getElementById('sidebar');
        const menuToggle = document.getElementById('menuToggle');
        const sidebarClose = document.getElementById('sidebarClose');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        function openSidebar() {
            sidebar.classList.add('show');
            sidebarOverlay.classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
            document.body.style.overflow = '';
        }

        menuToggle.addEventListener('click', openSidebar);
        sidebarClose.addEventListener('click', closeSidebar);
        sidebarOverlay.addEventListener('click', closeSidebar);

        // Close sidebar after selecting a menu
        document.querySelectorAll('.sidebar .nav-link').forEach(link => {
            link.addEventListener('click', closeSidebar);
        });

        // Close sidebar with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeSidebar();
            }
        });

        // Reset sidebar when returning to desktop size
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                closeSidebar();
            }
        });
    </script>

    <!-- Page-specific Scripts -->
    @stack('scripts')

</body>
</html>