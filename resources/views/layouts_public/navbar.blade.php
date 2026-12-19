    <nav class="navbar navbar-expand-lg navbar-hw" id="mainNav">
    <div class="container">
        <!-- Brand Logo -->
        <a class="hw-logo d-flex align-items-center gap-2" href="{{ route('public.home') }}">
            @if($setting->logo)
            <img src="{{ asset('storage/'. $setting->logo) }}" alt="{{ $setting->logo }}" class="rounded mb-2 d-block" style="width:50px; height:36px; object-fit:cover">
            @else
            <span class="hw-logo-mark">
                <i class="bi bi-fire"></i>
            </span>
            @endif
            <span>{{ $setting->shop_name}}</span>
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-label="Toggle navigation">
            <i class="bi bi-list fs-2 text-dark"></i>
        </button>

        <!-- Menu Items -->
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav nav-hw mx-auto mt-3 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.home') ? 'active' : '' }}" href="{{ route('public.home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.menu.*') ? 'active' : '' }}" href="{{ route('public.menu.index') }}">Menu Makanan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('public.home') }}#tentang">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.gallery.*') ? 'active' : '' }}" href="{{ route('public.gallery.index') }}">Galeri</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.articles.*') ? 'active' : '' }}" href="{{ route('public.articles.index') }}">Promo & Tips</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.contact.*') ? 'active' : '' }}" href="{{ route('public.contact.index') }}">Kontak</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.faq.*') ? 'active' : '' }}" href="{{ route('public.faq.index') }}">FAQ</a>
                </li>
            </ul>

            <!-- User Login / Member & WhatsApp Order Buttons -->
            <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                <!-- Dropdown Pilihan Login (Pelanggan vs Admin) -->
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-2 dropdown-toggle d-inline-flex align-items-center gap-1 font-weight-bold" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle fs-6"></i>
                        <span>Masuk</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow rounded-4 border-0 p-2" style="min-width: 200px;">
                        <li>
                            <a class="dropdown-item rounded-3 py-2 d-flex align-items-center gap-2" href="{{ route('public.login') }}">
                                <i class="bi bi-person text-success fs-5"></i>
                                <div>
                                    <strong class="d-block text-dark" style="font-size: 0.85rem;">Login Pelanggan</strong>
                                    <small class="text-muted" style="font-size: 0.75rem;">Member / Pembeli</small>
                                </div>
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <a class="dropdown-item rounded-3 py-2 d-flex align-items-center gap-2" href="{{ route('admin.login') }}">
                                <i class="bi bi-shield-lock text-primary fs-5"></i>
                                <div>
                                    <strong class="d-block text-dark" style="font-size: 0.85rem;">Login Admin</strong>
                                    <small class="text-muted" style="font-size: 0.75rem;">Pengelola Toko</small>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Tombol Pesan Cepat via WA -->
                <a href="https://wa.me/{{$setting->whatsapp_number}}?text=Halo%20Admin%20{{ urlencode($setting->shop_name) }},%20saya%20ingin%20tanya%20menu%20dan%20cara%20pemesanan." target="_blank" class="btn-hw-primary d-inline-flex align-items-center gap-2">
                    <i class="bi bi-whatsapp"></i> <span>Pesan Sekarang</span>
                </a>
            </div>
        </div>
    </div>
</nav>
