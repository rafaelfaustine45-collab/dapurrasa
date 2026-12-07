<x-admin title="Pesan Pelanggan — Admin CMS">

    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="font-weight-bold mb-0">Kotak Pesan & Masukan Pelanggan</h3>
                    <p class="text-muted small">Kelola pesan masuk, pertanyaan katering, serta kritik & saran yang dikirim pengunjung melalui website.</p>
                </div>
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
                                    <th>Pengirim</th>
                                    <th>Kontak</th>
                                    <th>Subjek</th>
                                    <th>Cuplikan Pesan</th>
                                    <th>Waktu</th>
                                    <th>Status</th>
                                    <th style="width: 130px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Message 1 -->
                                <tr>
                                    <td><strong class="text-dark">Rina Wijaya</strong></td>
                                    <td>
                                        <div>0813-8888-9999</div>
                                        <small class="text-muted">rina@example.com</small>
                                    </td>
                                    <td><span class="badge badge-info">Pesanan Katering</span></td>
                                    <td>"Apakah bisa pesan nasi kotak untuk hari Sabtu ini sebanyak 40 porsi..."</td>
                                    <td><small class="text-muted">15 menit lalu</small></td>
                                    <td><span class="badge badge-danger">Belum Dibaca</span></td>
                                    <td>
                                        <button type="button" class="btn btn-primary btn-sm p-2" data-toggle="modal" data-target="#modalBukaPesan1" title="Baca Pesan Lengkap">
                                            <i class="ti-email"></i>
                                        </button>
                                        <a href="https://wa.me/6281388889999?text=Halo%20Rina,%20menanggapi%20pesan%20katering%20Anda..." target="_blank" class="btn btn-success btn-sm p-2" title="Balas via WhatsApp">
                                            <i class="ti-comment"></i>
                                        </a>
                                        <button type="button" class="btn btn-danger btn-sm p-2" onclick="confirm('Hapus pesan ini?') || event.preventDefault();" title="Hapus">
                                            <i class="ti-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                                <!-- Message 2 -->
                                <tr>
                                    <td><strong class="text-dark">Ahmad Fadli</strong></td>
                                    <td>
                                        <div>0852-3344-5566</div>
                                        <small class="text-muted">fadli@example.com</small>
                                    </td>
                                    <td><span class="badge badge-warning text-dark">Tanya Menu</span></td>
                                    <td>"Apakah untuk ayam bakar madu sambalnya bisa dipisah tidak pedas untuk anak?..."</td>
                                    <td><small class="text-muted">Kemarin</small></td>
                                    <td><span class="badge badge-secondary">Sudah Dibaca</span></td>
                                    <td>
                                        <button type="button" class="btn btn-primary btn-sm p-2" data-toggle="modal" data-target="#modalBukaPesan1" title="Baca Pesan Lengkap">
                                            <i class="ti-email"></i>
                                        </button>
                                        <a href="https://wa.me/6285233445566" target="_blank" class="btn btn-success btn-sm p-2" title="Balas via WhatsApp">
                                            <i class="ti-comment"></i>
                                        </a>
                                        <button type="button" class="btn btn-danger btn-sm p-2" onclick="confirm('Hapus pesan?') || event.preventDefault();" title="Hapus">
                                            <i class="ti-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                                <!-- Message 3 -->
                                <tr>
                                    <td><strong class="text-dark">Maya Anggraeni</strong></td>
                                    <td>
                                        <div>0878-9900-1122</div>
                                    </td>
                                    <td><span class="badge badge-success">Kritik & Saran</span></td>
                                    <td>"Makanannya enak sekali! Kalau bisa tolong tambahkan opsi sambal matah ya..."</td>
                                    <td><small class="text-muted">2 hari lalu</small></td>
                                    <td><span class="badge badge-secondary">Sudah Dibaca</span></td>
                                    <td>
                                        <button type="button" class="btn btn-primary btn-sm p-2" data-toggle="modal" data-target="#modalBukaPesan1" title="Baca Pesan Lengkap">
                                            <i class="ti-email"></i>
                                        </button>
                                        <a href="https://wa.me/6287899001122" target="_blank" class="btn btn-success btn-sm p-2" title="Balas via WhatsApp">
                                            <i class="ti-comment"></i>
                                        </a>
                                        <button type="button" class="btn btn-danger btn-sm p-2" onclick="confirm('Hapus pesan?') || event.preventDefault();" title="Hapus">
                                            <i class="ti-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Buka Pesan 1 -->
    <div class="modal fade" id="modalBukaPesan1" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">Pesan dari Rina Wijaya</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="mb-1"><strong>WhatsApp:</strong> 0813-8888-9999</p>
                    <p class="mb-1"><strong>Email:</strong> rina@example.com</p>
                    <p class="mb-3"><strong>Subjek:</strong> <span class="badge badge-info">Pesanan Katering</span></p>

                    <h6 class="font-weight-bold">Isi Pesan:</h6>
                    <div class="p-3 bg-light rounded text-muted">
                        "Halo admin Dapur Rasa, apakah bisa pesan nasi kotak untuk hari Sabtu ini sebanyak 40 porsi dengan menu ayam bakar madu dan es jeruk? Lokasi pengiriman di Cilandak, Jakarta Selatan sekitar jam 11 siang. Mohon info total harga dan prosedur DP-nya. Terima kasih!"
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                    <a href="https://wa.me/6281388889999?text=Halo%20Rina,%20terima%20kasih%20telah%20menghubungi%20Dapur%20Rasa.%20Mengenai%20pesanan%20katering%2040%20porsi..." target="_blank" class="btn btn-success btn-sm">
                        <i class="ti-comment mr-1"></i> Balas Langsung ke WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>

</x-admin>

