<x-public title="Kontak & Lokasi">

    <header class="py-5 bg-light border-bottom">
        <div class="container py-4 text-center">
            <span class="eyebrow text-success fw-bold"><i class="bi bi-geo-alt-fill"></i> Hubungi Kami</span>
            <h1 class="display-5 fw-bold mt-2">Lokasi & Kontak Dapur Rasa</h1>
            <p class="text-muted mx-auto" style="max-width: 650px;">
                Kami selalu senang mendengar dari Anda! Silakan mampir ke kedai kami atau hubungi kami lewat WhatsApp untuk informasi pemesanan.
            </p>
        </div>
    </header>

    <div class="container py-5">
        <div class="row g-5">
            <!-- Informasi Kontak -->
            <div class="col-lg-5">
                <div class="card border-0 rounded-4 shadow-sm p-4 bg-white mb-4">
                    <h4 class="fw-bold mb-4">Informasi Kontak</h4>

                    <div class="d-flex gap-3 mb-4">
                        <div class="bg-success text-white rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; flex-shrink: 0;">
                            <i class="bi bi-geo-alt-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Alamat Kedai</h6>
                            <p class="text-muted small mb-0">Jl. Melati Raya No. 18, Kebayoran Baru, Jakarta Selatan, DKI Jakarta 12160</p>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mb-4">
                        <div class="bg-success text-white rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; flex-shrink: 0;">
                            <i class="bi bi-whatsapp fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Pemesanan WhatsApp</h6>
                            <p class="text-muted small mb-1">+62 812-8075-9980 (Respon Cepat)</p>
                            <a href="https://wa.me/6281280759980" target="_blank" class="text-success small fw-bold text-decoration-none">Klik untuk chat langsung &rarr;</a>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mb-4">
                        <div class="bg-success text-white rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; flex-shrink: 0;">
                            <i class="bi bi-clock-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Jam Operasional</h6>
                            <p class="text-muted small mb-0">Senin - Jumat: 09.00 - 21.30 WIB<br>Sabtu - Minggu: 08.30 - 22.00 WIB</p>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <div class="bg-success text-white rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; flex-shrink: 0;">
                            <i class="bi bi-envelope-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Email Resmi</h6>
                            <p class="text-muted small mb-0">dapurrasa@gmail.com / katering@dapurrasa.id</p>
                        </div>
                    </div>
                </div>

                <!-- Google Maps Embed -->
                <div class="rounded-4 overflow-hidden shadow-sm" style="height: 250px;">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126920.2878939634!2d106.7594779!3d-6.2293867!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x5371bf0fdad786a2!2sJakarta%20Selatan!5e0!3m2!1sid!2sid!4v1698912345678!5m2!1sid!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>

            <!-- Form Kirim Pesan -->
            <div class="col-lg-7">
                <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white">
                    <h3 class="fw-bold mb-2">Kirim Pesan / Permintaan Katering</h3>
                    <p class="text-muted small mb-4">
                        Punya saran atau ingin pesan katering dalam jumlah banyak? Kirimkan formulir berikut dan tim kami akan segera membalas.
                    </p>

                    @if (session('success'))
                        <div class = "alert alert-success alert-dismissible fade show">
                            <i class = "ti-check mr-2"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error )
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <form action="{{ route('public.contact.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control rounded-pill px-3 py-2" placeholder="Nama Anda" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Nomor WhatsApp / HP</label>
                                <input type="tel" name="phone" class="form-control rounded-pill px-3 py-2" placeholder="08xxxxxxxxxx" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Alamat Email (Opsional)</label>
                                <input type="email" name="email" class="form-control rounded-pill px-3 py-2" placeholder="nama@email.com">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Keperluan / Kategori Pesan</label>
                            <select name="subject" class="form-select rounded-pill px-3 py-2">
                                <option value="Pesanan Katering / Nasi Box">Pesanan Katering / Nasi Box</option>
                                <option value="Pertanyaan Menu & Bahan">Pertanyaan Menu & Bahan</option>
                                <option value="Kritik & Saran Pelayanan">Kritik & Saran Pelayanan</option>
                                <option value="Kerja Sama / Penawaran">Kerja Sama / Penawaran</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small">Pesan / Rincian Acara</label>
                            <textarea name="message" class="form-control rounded-4 p-3" rows="5" placeholder="Tuliskan tanggal acara, jumlah porsi, atau pesan Anda..." required></textarea>
                        </div>

                        <button type="submit" class="btn-hw-primary w-100 justify-content-center">
                            <i class="bi bi-send-fill me-2"></i> Kirim Formulir Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</x-public>

