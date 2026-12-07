<ul class="nav">
    <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="icon-grid menu-icon"></i>
            <span class="menu-title">Dashboard</span>
        </a>
    </li>

    <li class="nav-item nav-category text-muted mt-2 mb-1 px-3" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Katalog Produk</li>

    <li class="nav-item {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.menus.index') }}">
            <i class="ti-layout-grid2 menu-icon"></i>
            <span class="menu-title">Menu Makanan</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.categories.index') }}">
            <i class="ti-tag menu-icon"></i>
            <span class="menu-title">Kategori Menu</span>
        </a>
    </li>

    <li class="nav-item nav-category text-muted mt-3 mb-1 px-3" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Pemesanan & Interaksi</li>

    <li class="nav-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.orders.index') }}">
            <i class="ti-shopping-cart menu-icon"></i>
            <span class="menu-title">Pesanan</span>
            <span class="badge badge-success ml-auto font-weight-bold">3 Baru</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.messages.index') }}">
            <i class="ti-email menu-icon"></i>
            <span class="menu-title">Pesan Pelanggan</span>
        </a>
    </li>

    <li class="nav-item nav-category text-muted mt-3 mb-1 px-3" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Konten Publik</li>

    <li class="nav-item {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.articles.index') }}">
            <i class="ti-write menu-icon"></i>
            <span class="menu-title">Artikel / Promo</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.galleries.index') }}">
            <i class="ti-image menu-icon"></i>
            <span class="menu-title">Galeri Foto</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.testimonials.index') }}">
            <i class="ti-star menu-icon"></i>
            <span class="menu-title">Testimoni</span>
        </a>
    </li>

    <li class="nav-item nav-category text-muted mt-3 mb-1 px-3" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Sistem</li>

    <li class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.settings.index') }}">
            <i class="ti-settings menu-icon"></i>
            <span class="menu-title">Profil Usaha & Web</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link text-danger" href="{{ route('admin.logout') }}">
            <i class="ti-power-off menu-icon text-danger"></i>
            <span class="menu-title">Logout</span>
        </a>
    </li>
</ul>
