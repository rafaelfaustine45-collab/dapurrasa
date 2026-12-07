<div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
    <a class="navbar-brand brand-logo mr-5" href="{{ route('admin.dashboard') }}">
        <h4 class="font-weight-bold text-primary mb-0"><i class="ti-cup mr-1"></i> CMS UMKM</h4>
    </a>
    <a class="navbar-brand brand-logo-mini" href="{{ route('admin.dashboard') }}">
        <h4 class="font-weight-bold text-primary mb-0"><i class="ti-cup"></i></h4>
    </a>
</div>
<div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
    <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
        <span class="icon-menu"></span>
    </button>
    <ul class="navbar-nav mr-lg-2">
        <li class="nav-item d-none d-lg-block">
            <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-primary btn-sm btn-icon-text">
                <i class="ti-world btn-icon-prepend"></i> Buka Website Publik
            </a>
        </li>
    </ul>
    <ul class="navbar-nav navbar-nav-right">
        <li class="nav-item dropdown">
            <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#" data-toggle="dropdown">
                <i class="icon-bell mx-0"></i>
                <span class="count bg-danger"></span>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="notificationDropdown">
                <p class="mb-0 font-weight-normal float-left dropdown-header">Notifikasi Terbaru</p>
                <a class="dropdown-item preview-item" href="{{ route('admin.orders.index') }}">
                    <div class="preview-thumbnail">
                        <div class="preview-icon bg-success">
                            <i class="ti-shopping-cart mx-0"></i>
                        </div>
                    </div>
                    <div class="preview-item-content">
                        <h6 class="preview-subject font-weight-normal">3 Pesanan Baru</h6>
                        <p class="font-weight-light small-text mb-0 text-muted">Baru saja masuk</p>
                    </div>
                </a>
                <a class="dropdown-item preview-item" href="{{ route('admin.messages.index') }}">
                    <div class="preview-thumbnail">
                        <div class="preview-icon bg-info">
                            <i class="ti-email mx-0"></i>
                        </div>
                    </div>
                    <div class="preview-item-content">
                        <h6 class="preview-subject font-weight-normal">Pesan Masuk Pelanggan</h6>
                        <p class="font-weight-light small-text mb-0 text-muted">2 menit yang lalu</p>
                    </div>
                </a>
            </div>
        </li>
        <li class="nav-item nav-profile dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
                <img src="{{ asset('assets_admin/images/faces/face28.jpg') }}" alt="profile" />
                <span class="nav-profile-name ml-2 d-none d-sm-inline font-weight-bold">Admin UMKM</span>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
                <a class="dropdown-item" href="{{ route('admin.settings.index') }}">
                    <i class="ti-settings text-primary"></i> Pengaturan Toko
                </a>
                <a class="dropdown-item" href="{{ route('admin.login') }}">
                    <i class="ti-power-off text-danger"></i> Logout
                </a>
            </div>
        </li>
    </ul>
    <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
        <span class="icon-menu"></span>
    </button>
</div>
