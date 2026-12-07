<x-public title="Akun Saya & Riwayat Pesanan">

    <div class="py-5 bg-light">
        <div class="container py-3">
            <div class="row g-4">
                <!-- Sidebar Profil Pelanggan -->
                <div class="col-lg-4">
                    <div class="card border-0 rounded-4 shadow-sm p-4 bg-white mb-4">
                        <div class="text-center pb-3 border-bottom mb-3">
                            <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 70px; height: 70px; font-size: 1.8rem; font-weight: bold;">
                                R
                            </div>
                            <h5 class="fw-bold mb-0">Rian Anggara</h5>
                            <span class="text-muted small">rian@example.com &bull; 0812-3456-7890</span>
                            <div class="mt-2">
                                <span class="badge bg-success-subtle text-success border border-success rounded-pill px-3 py-1">Member Setia</span>
                            </div>
                        </div>

                        <div class="d-flex flex-column gap-2">
                            <a href="{{ route('public.account.orders') }}" class="btn btn-success rounded-pill text-start px-3 py-2 fw-bold">
                                <i class="bi bi-bag-check me-2"></i> Riwayat Pesanan Saya
                            </a>
                            <a href="{{ route('public.home') }}" class="btn btn-outline-secondary rounded-pill text-start px-3 py-2">
                                <i class="bi bi-house me-2"></i> Belanja Menu Lainnya
                            </a>
                            <a href="{{ route('public.login') }}" class="btn btn-outline-danger rounded-pill text-start px-3 py-2 mt-3">
                                <i class="bi bi-box-arrow-right me-2"></i> Keluar (Logout)
                            </a>
                        </div>
                    </div>

                    <!-- Alamat Pengiriman Tersimpan -->
                    <div class="card border-0 rounded-4 shadow-sm p-4 bg-white">
                        <h6 class="fw-bold mb-2"><i class="bi bi-geo-alt-fill text-success me-1"></i> Alamat Utama</h6>
                        <p class="text-muted small mb-0">
                            Jl. Anggrek No. 12, RT 03/RW 04, Kebayoran Baru, Jakarta Selatan. (Rumah cat hijau pagar kayu).
                        </p>
                    </div>
                </div>

                <!-- Daftar Riwayat Pesanan -->
                <div class="col-lg-8">
                    <div class="card border-0 rounded-4 shadow-sm p-4 bg-white">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="fw-bold mb-0">Riwayat Pesanan Anda</h4>
                            <span class="badge bg-light text-muted border px-3 py-2">Total: 2 Pesanan</span>
                        </div>

                        <!-- Card Pesanan 1 -->
                        <div class="card border rounded-4 mb-3 overflow-hidden">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center py-3">
                                <div>
                                    <strong class="text-dark">#ORD-1092</strong>
                                    <span class="text-muted small ms-2">&bull; 02 November 2026, 12:45 WIB</span>
                                </div>
                                <span class="badge bg-warning text-dark font-weight-bold px-3 py-2 rounded-pill">
                                    <i class="bi bi-hourglass-split"></i> Sedang Dimasak
                                </span>
                            </div>
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <img src="https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?w=100&h=100&fit=crop&auto=format" class="rounded-3" style="width: 60px; height: 60px; object-fit: cover;" alt="Menu">
                                    <div class="flex-grow-1">
                                        <h6 class="fw-bold mb-1">Ayam Bakar Madu Spesial (2x)</h6>
                                        <div class="text-muted small">Tambahan: 2x Es Jeruk Kasturi Selasih</div>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-bold text-success fs-5">Rp 80.000</div>
                                        <small class="text-muted">Metode: Delivery</small>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                                    <a href="https://wa.me/6281234567890?text=Halo%20Admin,%20saya%20mau%20tanya%20status%20pesanan%20#ORD-1092." target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-3">
                                        <i class="bi bi-whatsapp"></i> Tanya Status via WhatsApp
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Card Pesanan 2 -->
                        <div class="card border rounded-4 overflow-hidden">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center py-3">
                                <div>
                                    <strong class="text-dark">#ORD-0985</strong>
                                    <span class="text-muted small ms-2">&bull; 25 Oktober 2026, 19:10 WIB</span>
                                </div>
                                <span class="badge bg-success text-white font-weight-bold px-3 py-2 rounded-pill">
                                    <i class="bi bi-check-circle"></i> Selesai
                                </span>
                            </div>
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=100&h=100&fit=crop&auto=format" class="rounded-3" style="width: 60px; height: 60px; object-fit: cover;" alt="Menu">
                                    <div class="flex-grow-1">
                                        <h6 class="fw-bold mb-1">Nasi Goreng Komplit Rempah (1x)</h6>
                                        <div class="text-muted small">Tambahan: 1x Es Kopi Susu Aren Melati</div>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-bold text-success fs-5">Rp 42.000</div>
                                        <small class="text-muted">Metode: Takeaway</small>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                                    <a href="https://wa.me/6281234567890?text=Halo%20Admin,%20saya%20mau%20pesan%20ulang%20menu%20seperti%20#ORD-0985." target="_blank" class="btn btn-sm btn-success rounded-pill px-3">
                                        <i class="bi bi-arrow-repeat"></i> Pesan Menu Ini Lagi
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

</x-public>

