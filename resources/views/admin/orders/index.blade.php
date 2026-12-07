<x-admin title="Daftar Pesanan — Admin CMS UMKM">

    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="font-weight-bold mb-0">Manajemen Pesanan Masuk</h3>
                    <p class="text-muted small">Pantau pesanan dari website dan WhatsApp, perbarui status pengiriman dan pembayaran.</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary btn-sm" onclick="window.print()">
                        <i class="ti-printer mr-1"></i> Cetak Laporan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs Filter Status -->
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-primary btn-sm font-weight-bold">Semua Pesanan (18)</button>
                <button type="button" class="btn btn-outline-secondary btn-sm">Menunggu Konfirmasi (3)</button>
                <button type="button" class="btn btn-outline-secondary btn-sm">Sedang Dimasak (4)</button>
                <button type="button" class="btn btn-outline-secondary btn-sm">Selesai (10)</button>
                <button type="button" class="btn btn-outline-secondary btn-sm">Dibatalkan (1)</button>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No Order</th>
                                    <th>Waktu</th>
                                    <th>Pelanggan</th>
                                    <th>Tipe Pesanan</th>
                                    <th>Rincian Menu</th>
                                    <th>Total Bayar</th>
                                    <th>Status</th>
                                    <th style="width: 160px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Order 1 -->
                                <tr>
                                    <td><strong class="text-primary font-weight-bold">#ORD-1092</strong></td>
                                    <td><small class="text-muted">Hari ini, 12:45</small></td>
                                    <td>
                                        <div class="font-weight-bold">Budi Santoso</div>
                                        <small class="text-muted">0812-9876-5432</small>
                                    </td>
                                    <td><span class="badge badge-outline-warning">Delivery</span></td>
                                    <td>2x Ayam Bakar Madu, 2x Es Jeruk</td>
                                    <td><strong class="text-success">Rp 80.000</strong></td>
                                    <td><span class="badge badge-warning">Menunggu</span></td>
                                    <td>
                                        <button type="button" class="btn btn-info btn-sm p-2" data-toggle="modal" data-target="#modalDetailPesanan1" title="Lihat Rincian">
                                            <i class="ti-eye"></i>
                                        </button>
                                        <a href="https://wa.me/6281298765432?text=Halo%20Budi,%20pesanan%20kamu%20#ORD-1092%20sudah%20diterima%20dan%20sedang%20disiapkan." target="_blank" class="btn btn-success btn-sm p-2" title="Chat WhatsApp">
                                            <i class="ti-comment"></i>
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-sm p-2" title="Cetak Struk" onclick="alert('Cetak struk siap diimplementasikan!')">
                                            <i class="ti-printer"></i>
                                        </button>
                                    </td>
                                </tr>

                                <!-- Order 2 -->
                                <tr>
                                    <td><strong class="text-primary font-weight-bold">#ORD-1091</strong></td>
                                    <td><small class="text-muted">Hari ini, 11:20</small></td>
                                    <td>
                                        <div class="font-weight-bold">Siti Rahma</div>
                                        <small class="text-muted">0857-1234-8899</small>
                                    </td>
                                    <td><span class="badge badge-outline-info">Dine In</span></td>
                                    <td>1x Iga Sapi Bakar, 1x Es Kopi Aren</td>
                                    <td><strong class="text-success">Rp 60.000</strong></td>
                                    <td><span class="badge badge-info">Diproses</span></td>
                                    <td>
                                        <button type="button" class="btn btn-info btn-sm p-2" data-toggle="modal" data-target="#modalDetailPesanan1" title="Lihat Rincian">
                                            <i class="ti-eye"></i>
                                        </button>
                                        <a href="https://wa.me/6285712348899" target="_blank" class="btn btn-success btn-sm p-2" title="Chat WhatsApp">
                                            <i class="ti-comment"></i>
                                        </a>
                                    </td>
                                </tr>

                                <!-- Order 3 -->
                                <tr>
                                    <td><strong class="text-primary font-weight-bold">#ORD-1090</strong></td>
                                    <td><small class="text-muted">Kemarin, 16:15</small></td>
                                    <td>
                                        <div class="font-weight-bold">PT Maju Makmur (Katering)</div>
                                        <small class="text-muted">0811-2233-4455</small>
                                    </td>
                                    <td><span class="badge badge-outline-success">Katering Kotak</span></td>
                                    <td>25x Nasi Kotak Komplit Rempah</td>
                                    <td><strong class="text-success">Rp 600.000</strong></td>
                                    <td><span class="badge badge-success">Selesai</span></td>
                                    <td>
                                        <button type="button" class="btn btn-info btn-sm p-2" data-toggle="modal" data-target="#modalDetailPesanan1" title="Lihat Rincian">
                                            <i class="ti-eye"></i>
                                        </button>
                                        <a href="https://wa.me/6281122334455" target="_blank" class="btn btn-success btn-sm p-2" title="Chat WhatsApp">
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
    </div>

    <!-- Modal Detail Pesanan 1 -->
    <div class="modal fade" id="modalDetailPesanan1" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">Rincian Pesanan #ORD-1092</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                        <div>
                            <strong>Nama Pemesan:</strong> Budi Santoso<br>
                            <small class="text-muted">WhatsApp: 0812-9876-5432</small>
                        </div>
                        <div class="text-right">
                            <span class="badge badge-warning">Menunggu Konfirmasi</span><br>
                            <small class="text-muted">Metode: Delivery</small>
                        </div>
                    </div>

                    <h6>Alamat Pengantaran:</h6>
                    <p class="text-muted small bg-light p-2 rounded">
                        Jl. Radio Dalam No. 45, RT 02/RW 05, Kebayoran Baru, Jakarta Selatan. (Pagar hitam depan pos satpam).
                    </p>

                    <h6>Menu yang Dipesan:</h6>
                    <table class="table table-sm mb-3">
                        <tr>
                            <td>2x Ayam Bakar Madu Spesial</td>
                            <td class="text-right">Rp 56.000</td>
                        </tr>
                        <tr>
                            <td>2x Es Jeruk Kasturi Selasih</td>
                            <td class="text-right">Rp 24.000</td>
                        </tr>
                        <tr class="font-weight-bold border-top">
                            <td>Total Pembayaran:</td>
                            <td class="text-right text-success">Rp 80.000</td>
                        </tr>
                    </table>

                    <div class="form-group mb-0">
                        <label class="font-weight-bold">Ubah Status Pesanan:</label>
                        <select class="form-control form-control-sm">
                            <option value="pending" selected>Menunggu Konfirmasi</option>
                            <option value="processing">Sedang Dimasak / Diproses</option>
                            <option value="delivered">Sedang Diantar</option>
                            <option value="completed">Selesai</option>
                            <option value="cancelled">Batalkan Pesanan</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                    <a href="https://wa.me/6281298765432?text=Halo%20Budi,%20pesanan%20kamu%20#ORD-1092%20sedang%20kami%20siapkan." target="_blank" class="btn btn-success btn-sm">
                        <i class="ti-comment mr-1"></i> Konfirmasi via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>

</x-admin>

