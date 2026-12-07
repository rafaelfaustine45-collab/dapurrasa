<x-admin title="Dashboard — Admin CMS UMKM">

    <!-- Header Sambutan -->
    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="row">
                <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                    <h3 class="font-weight-bold">Halo, Pengelola Dapur Rasa! 👋</h3>
                    <h6 class="font-weight-normal mb-0">Berikut adalah ringkasan operasional kedai dan aktivitas pesanan pelanggan hari ini.</h6>
                </div>
                <div class="col-12 col-xl-4">
                    <div class="justify-content-end d-flex">
                        <span class="badge badge-success px-3 py-2 font-weight-bold d-inline-flex align-items-center">
                            <i class="ti-check-box mr-1"></i> Status Kedai: BUKA
                        </span>
                        <a href="{{ route('admin.menus.create') }}" class="btn btn-primary btn-sm ml-2">
                            <i class="ti-plus"></i> Tambah Menu
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4 Kartu Statistik Ringkasan -->
    <div class="row">
        <div class="col-md-3 mb-4 stretch-card transparent">
            <div class="card card-tale">
                <div class="card-body">
                    <p class="mb-4">Total Menu Aktif</p>
                    <p class="fs-30 mb-2">45 Menu</p>
                    <p>4 Kategori Hidangan</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4 stretch-card transparent">
            <div class="card card-dark-blue">
                <div class="card-body">
                    <p class="mb-4">Pesanan Hari Ini</p>
                    <p class="fs-30 mb-2">18 Pesanan</p>
                    <p>3 Menunggu Konfirmasi</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4 stretch-card transparent">
            <div class="card card-light-blue">
                <div class="card-body">
                    <p class="mb-4">Pesan Masuk (Inbox)</p>
                    <p class="fs-30 mb-2">7 Pesan</p>
                    <p>2 Belum Dibalas</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4 stretch-card transparent">
            <div class="card card-light-danger">
                <div class="card-body">
                    <p class="mb-4">Estimasi Penjualan Hari Ini</p>
                    <p class="fs-30 mb-2">Rp 1.450.000</p>
                    <p>+12% dari kemarin</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Baris 2: Tabel Pesanan Terbaru & Menu Terlaris -->
    <div class="row">
        <!-- Tabel Pesanan Terbaru -->
        <div class="col-md-8 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="card-title mb-0">Pesanan Pelanggan Terbaru</h4>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-primary btn-sm">Lihat Semua Pesanan</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No Order</th>
                                    <th>Pelanggan</th>
                                    <th>Pesanan</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong class="text-primary">#ORD-1092</strong></td>
                                    <td>
                                        <div class="font-weight-bold">Budi Santoso</div>
                                        <small class="text-muted">0812-9876-5432</small>
                                    </td>
                                    <td>2x Ayam Bakar Madu, 2x Es Jeruk</td>
                                    <td class="font-weight-bold">Rp 80.000</td>
                                    <td><span class="badge badge-warning">Menunggu</span></td>
                                    <td>
                                        <a href="https://wa.me/6281298765432?text=Halo%20Budi,%20pesanan%20#ORD-1092%20sedang%20kami%20siapkan." target="_blank" class="btn btn-success btn-sm p-2" title="Chat Pelanggan">
                                            <i class="ti-comment"></i>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong class="text-primary">#ORD-1091</strong></td>
                                    <td>
                                        <div class="font-weight-bold">Siti Rahma</div>
                                        <small class="text-muted">0857-1234-8899</small>
                                    </td>
                                    <td>1x Iga Sapi Bakar, 1x Es Kopi Aren</td>
                                    <td class="font-weight-bold">Rp 60.000</td>
                                    <td><span class="badge badge-info">Diproses</span></td>
                                    <td>
                                        <a href="https://wa.me/6285712348899" target="_blank" class="btn btn-success btn-sm p-2" title="Chat Pelanggan">
                                            <i class="ti-comment"></i>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong class="text-primary">#ORD-1090</strong></td>
                                    <td>
                                        <div class="font-weight-bold">Katering PT Maju</div>
                                        <small class="text-muted">0811-2233-4455</small>
                                    </td>
                                    <td>25x Nasi Kotak Komplit Rempah</td>
                                    <td class="font-weight-bold">Rp 600.000</td>
                                    <td><span class="badge badge-success">Selesai</span></td>
                                    <td>
                                        <a href="https://wa.me/6281122334455" target="_blank" class="btn btn-success btn-sm p-2" title="Chat Pelanggan">
                                            <i class="ti-comment"></i>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Paling Laris -->
        <div class="col-md-4 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-3">Top 4 Menu Terlaris</h4>
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex align-items-center justify-content-between py-2 border-bottom">
                            <div>
                                <h6 class="font-weight-bold mb-0">Ayam Bakar Madu</h6>
                                <small class="text-muted">Makanan Utama &bull; 142 Porsi</small>
                            </div>
                            <span class="badge badge-primary font-weight-bold">#1</span>
                        </li>
                        <li class="d-flex align-items-center justify-content-between py-2 border-bottom">
                            <div>
                                <h6 class="font-weight-bold mb-0">Nasi Goreng Komplit</h6>
                                <small class="text-muted">Makanan Utama &bull; 98 Porsi</small>
                            </div>
                            <span class="badge badge-primary font-weight-bold">#2</span>
                        </li>
                        <li class="d-flex align-items-center justify-content-between py-2 border-bottom">
                            <div>
                                <h6 class="font-weight-bold mb-0">Es Kopi Susu Aren</h6>
                                <small class="text-muted">Minuman &bull; 85 Cup</small>
                            </div>
                            <span class="badge badge-primary font-weight-bold">#3</span>
                        </li>
                        <li class="d-flex align-items-center justify-content-between py-2">
                            <div>
                                <h6 class="font-weight-bold mb-0">Pisang Goreng Keju</h6>
                                <small class="text-muted">Camilan &bull; 64 Porsi</small>
                            </div>
                            <span class="badge badge-primary font-weight-bold">#4</span>
                        </li>
                    </ul>
                    
                    <div class="mt-4 pt-2">
                        <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-primary btn-block btn-sm">Kelola Semua Menu</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Baris 3: Pesan Masuk & Aksi Cepat Pengaturan -->
    <div class="row">
        <div class="col-md-7 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="card-title mb-0">Pesan Masuk dari Website</h4>
                        <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-info btn-sm">Buka Kotak Pesan</a>
                    </div>
                    <div class="list-wrapper">
                        <div class="media p-3 border rounded mb-2">
                            <i class="ti-email text-primary mr-3 fs-24"></i>
                            <div class="media-body">
                                <div class="d-flex justify-content-between">
                                    <h6 class="font-weight-bold mb-1">Rina Wijaya <small class="text-muted">(0813-8888-9999)</small></h6>
                                    <small class="text-muted">15 menit lalu</small>
                                </div>
                                <p class="mb-1 text-muted small">"Apakah bisa pesan nasi kotak untuk hari Sabtu ini sebanyak 40 porsi dengan menu ayam bakar?..."</p>
                                <a href="https://wa.me/6281388889999?text=Halo%20Rina,%20kami%20bisa%20melayani%20pesanan%20katering%20Sabtu%20ini." target="_blank" class="btn btn-xs btn-success font-weight-bold">
                                    <i class="ti-comment mr-1"></i> Balas ke WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-5 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-3">Aksi Cepat Pengaturan</h4>
                    <p class="text-muted small">Atur nomor WhatsApp toko, jam buka harian, dan banner promosi dengan mudah.</p>
                    
                    <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-secondary btn-block text-left mb-2 d-flex align-items-center justify-content-between">
                        <span><i class="ti-settings text-primary mr-2"></i> Pengaturan Profil Usaha & WA</span>
                        <i class="ti-angle-right"></i>
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-block text-left mb-2 d-flex align-items-center justify-content-between">
                        <span><i class="ti-tag text-success mr-2"></i> Kelola Kategori Menu</span>
                        <i class="ti-angle-right"></i>
                    </a>
                    <a href="{{ route('admin.articles.create') }}" class="btn btn-outline-secondary btn-block text-left mb-2 d-flex align-items-center justify-content-between">
                        <span><i class="ti-write text-info mr-2"></i> Tulis Artikel Promo Baru</span>
                        <i class="ti-angle-right"></i>
                    </a>
                    <a href="{{ route('public.home') }}" target="_blank" class="btn btn-outline-secondary btn-block text-left d-flex align-items-center justify-content-between">
                        <span><i class="ti-eye text-warning mr-2"></i> Lihat Tampilan Web Pelanggan</span>
                        <i class="ti-angle-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

</x-admin>

