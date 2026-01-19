<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard' }} - Mazer</title>

    <link rel="stylesheet" href="/assets/compiled/css/app.css">
    <link rel="stylesheet" href="/assets/compiled/css/app-dark.css">
    <link rel="stylesheet" href="/assets/compiled/css/iconly.css">

    @livewireStyles
</head>

<body>
    <script src="/assets/static/js/initTheme.js"></script>
    <div id="app">

        {{-- SIDEBAR --}}
        <div id="sidebar" class="active">
            <div class="sidebar-wrapper active">

                <div class="sidebar-header position-relative">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="logo">
                            <a href="/admin/dashboard"><img src="/assets/compiled/svg/logo.svg" alt="Logo"></a>
                        </div>
                        <div class="toggler">
                            <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                        </div>
                    </div>
                </div>

                {{-- MENU --}}
                <div class="sidebar-menu">
                    <ul class="menu">

                        <li class="sidebar-item {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                            <a href="/admin/dashboard" class="sidebar-link">
                                <i class="bi bi-grid-fill"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li class="sidebar-item has-sub">
                            <a href="#" class="sidebar-link">
                                <i class="bi bi-people-fill"></i>
                                <span>Anggota</span>
                            </a>
                            <ul class="submenu">
                                <li class="submenu-item">
                                    <a href="/admin/anggota">Data Anggota</a>
                                </li>
                                <li class="submenu-item">
                                    <a href="/admin/order-anggota">Order Anggota</a>
                                </li>
                            </ul>
                        </li>

                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link">
                                <i class="bi bi-file-earmark-text"></i>
                                <span>Laporan</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="sidebar-link btn btn-danger text-white w-100 text-start mt-3">
                                    <i class="bi bi-box-arrow-right"></i>
                                    Logout
                                </button>
                            </form>
                        </li>

                    </ul>
                </div>

            </div>
        </div>

        {{-- MAIN CONTENT --}}
        <div id="main" class="layout-navbar">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>

            <div id="main-content">
                <div class="page-heading">
                    <h3>{{ $title ?? 'Dashboard' }}</h3>
                </div>

                <div class="page-content">
                    {{ $slot }}
                </div>

                <footer>
                    <div class="footer clearfix mb-0 text-muted">
                        <p>2025 &copy; Dashboard Mazer</p>
                    </div>
                </footer>

            </div>
        </div>

    </div>

    <script src="/assets/static/js/components/dark.js"></script>
    <script src="/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="/assets/compiled/js/app.js"></script>

    @livewireScripts

    @stack('scripts')

</body>

</html>
