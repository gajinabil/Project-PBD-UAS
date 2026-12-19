
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sistem Pengadaan Barang')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f5f7fb;
            color: #1e293b;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #172554;
            padding: 24px 16px;
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px;
            margin-bottom: 35px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            background-color: #2563eb;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 22px;
        }

        .brand-text h5 {
            color: white;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .brand-text span {
            color: #94a3b8;
            font-size: 11px;
        }

        .sidebar-label {
            color: #94a3b8;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 12px;
            margin: 22px 0 10px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 13px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .sidebar-menu a i {
            font-size: 17px;
            width: 20px;
        }

        .sidebar-menu a:hover {
            background-color: #263b68;
            color: #ffffff;
        }

        .sidebar-menu a.active {
            background-color: #2563eb;
            color: #ffffff;
            font-weight: 600;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
        }

        /* TOPBAR */
        .topbar {
            height: 75px;
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
        }

        .topbar h5 {
            font-size: 18px;
            font-weight: 700;
            margin: 0;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .user-info {
            text-align: right;
        }

        .user-info .username {
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
        }

        .user-info .role {
            font-size: 11px;
            color: #64748b;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            background-color: #dbeafe;
            color: #2563eb;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 700;
        }

        /* PAGE CONTENT */
        .content-wrapper {
            padding: 30px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 20px 10px;
            }

            .sidebar-brand {
                justify-content: center;
                padding: 0;
            }

            .brand-text,
            .sidebar-label,
            .sidebar-menu a span {
                display: none;
            }

            .sidebar-menu a {
                justify-content: center;
                padding: 13px 8px;
            }

            .sidebar-menu a i {
                font-size: 20px;
            }

            .main-content {
                margin-left: 70px;
            }

            .topbar {
                padding: 0 15px;
            }

            .content-wrapper {
                padding: 18px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <!-- BRAND -->
        <div class="sidebar-brand">
            <div class="brand-icon">
                <i class="bi bi-box-seam"></i>
            </div>

            <div class="brand-text">
                <h5>Pengadaan Barang</h5>
            </div>
        </div>

        <!-- MENU UTAMA -->
        <div class="sidebar-label">Menu Utama</div>

        <div class="sidebar-menu">

            <a href="/dashboard"
               class="{{ request()->is('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>

        </div>

        <!-- MASTER DATA -->
        <div class="sidebar-menu">

            <a href="/barang"
               class="{{ request()->is('barang*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i>
                <span>Barang</span>
            </a>

            <a href="/vendor"
               class="{{ request()->is('vendor*') ? 'active' : '' }}">
                <i class="bi bi-truck"></i>
                <span>Vendor</span>
            </a>

            <a href="/margin"
               class="{{ request()->is('margin*') ? 'active' : '' }}">
                <i class="bi bi-percent"></i>
                <span>Margin Penjualan</span>
            </a>

        </div>

        <!-- TRANSAKSI -->
        <div class="sidebar-menu">

            <a href="/pengadaan"
               class="{{ request()->is('pengadaan*') ? 'active' : '' }}">
                <i class="bi bi-cart-plus"></i>
                <span>Pengadaan</span>
            </a>

            <a href="/penerimaan"
               class="{{ request()->is('penerimaan*') ? 'active' : '' }}">
                <i class="bi bi-box-arrow-in-down"></i>
                <span>Penerimaan</span>
            </a>

            <a href="/penjualan"
               class="{{ request()->is('penjualan*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i>
                <span>Penjualan</span>
            </a>

        </div>

        <!-- PERSEDIAAN -->
        <div class="sidebar-menu">

            <a href="/kartu-stok"
               class="{{ request()->is('kartu-stok*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-data"></i>
                <span>Kartu Stok</span>
            </a>

        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">

            <div>
                <h5>@yield('page-title', 'Dashboard')</h5>
            </div>

            <div class="topbar-right">

                <div class="user-info">
                    <div class="username">
                        {{ session('username', 'Pengguna') }}
                    </div>

                    <div class="role">
                        {{ session('nama_role', 'User') }}
                    </div>
                </div>

                <div class="user-avatar">
                    {{ strtoupper(substr(session('username', 'U'), 0, 1)) }}
                </div>

                <form action="/logout" method="POST">
                    @csrf

                    <button type="submit"
                            class="btn btn-outline-danger btn-sm"
                            title="Logout">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>

            </div>

        </header>


        <!-- CONTENT HALAMAN -->
        <section class="content-wrapper">

            @yield('content')

        </section>

    </main>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
