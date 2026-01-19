<!-- resources/views/layouts/partials/_sidebar.blade.php -->

<div id="sidebar" class="active">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header">
            <a href="{{ route('admin.dashboard') }}">
                <h4>Admin Toko Pendaki</h4>
            </a>
        </div>

        <div class="sidebar-menu">
            <ul class="menu">

                <li class="sidebar-title">Menu Utama</li>

                <!-- Dashboard -->
                <li class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}" class='sidebar-link'>
                        <i data-feather="home" width="20"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-title">Manajemen Toko</li>

                <!-- Katalog Produk -->
                <li class="sidebar-item has-sub {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <a href="#" class='sidebar-link'>
                        <i data-feather="box" width="20"></i>
                        <span>Katalog Produk</span>
                    </a>
                    <ul class="submenu {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                        <li>
                            <a href="#">Semua Produk</a>
                        </li>
                        <li>
                            <a href="#">Tambah Produk</a>
                        </li>
                        <li>
                            <a href="#">Kategori</a>
                        </li>
                    </ul>
                </li>

                <!-- Pesanan -->
                <li class="sidebar-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <a href="#" class='sidebar-link'>
                        <i data-feather="shopping-cart" width="20"></i>
                        <span>Pesanan</span>
                    </a>
                </li>

                <!-- Promo & Diskon -->
                <li class="sidebar-item {{ request()->routeIs('admin.promos.*') ? 'active' : '' }}">
                    <a href="#" class='sidebar-link'>
                        <i data-feather="percent" width="20"></i>
                        <span>Promo & Diskon</span>
                    </a>
                </li>

                <!-- Ulasan Pembeli -->
                <li class="sidebar-item {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                    <a href="#" class='sidebar-link'>
                        <i data-feather="message-square" width="20"></i>
                        <span>Ulasan Pembeli</span>
                    </a>
                </li>

                <li class="sidebar-title">Lainnya</li>

                <!-- Halaman Kontak (Pesan) -->
                <li class="sidebar-item {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                    <a href="#" class='sidebar-link'>
                        <i data-feather="mail" width="20"></i>
                        <span>Pesan Kontak</span>
                    </a>
                </li>

                <!-- Pengaturan -->
                <li class="sidebar-item has-sub {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <a href="#" class='sidebar-link'>
                        <i data-feather="settings" width="20"></i>
                        <span>Pengaturan</span>
                    </a>
                    <ul class="submenu {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                        <li>
                            <a href="#">Info Toko</a>
                        </li>
                        <li>
                            <a href="#">Metode Pembayaran</a>
                        </li>
                        <li>
                            <a href="#">Manajemen Admin</a>
                        </li>
                    </ul>
                </li>

            </ul>
        </div>
        <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
    </div>
</div>
