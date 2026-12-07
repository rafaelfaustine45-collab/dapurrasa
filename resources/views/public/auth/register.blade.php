<x-public title="Daftar Akun Pelanggan Baru">

    <div class="py-5 bg-light" style="min-height: 80vh; display: flex; align-items: center;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white">
                        <div class="text-center mb-4">
                            <span class="hw-logo-mark text-success fs-1 mb-2 d-inline-block"><i class="bi bi-fire"></i></span>
                            <h3 class="fw-bold mb-1">Daftar Akun Pelanggan</h3>
                            <p class="text-muted small">Buat akun untuk memesan hidangan favorit lebih cepat dan simpan alamat favorit Anda.</p>
                        </div>

                        <form action="{{ route('public.login') }}" method="GET">
                            <!-- Nama Lengkap -->
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Nama Lengkap <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3"><i class="bi bi-person text-muted"></i></span>
                                    <input type="text" name="name" class="form-control rounded-end-pill py-2 border-start-0" placeholder="Contoh: Rian Anggara" required>
                                </div>
                            </div>

                            <!-- WhatsApp & Email -->
                            <div class="row g-3 mb-3">
                                <div class="col-sm-6">
                                    <label class="form-label fw-bold small">Nomor WhatsApp <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3"><i class="bi bi-whatsapp text-muted"></i></span>
                                        <input type="tel" name="phone" class="form-control rounded-end-pill py-2 border-start-0" placeholder="08xxxxxxxxxx" required>
                                    </div>
                                    <small class="text-muted" style="font-size: 0.75rem;">Digunakan untuk konfirmasi pesanan.</small>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label fw-bold small">Alamat Email <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3"><i class="bi bi-envelope text-muted"></i></span>
                                        <input type="email" name="email" class="form-control rounded-end-pill py-2 border-start-0" placeholder="rian@email.com" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Alamat Pengiriman Utama -->
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Alamat Pengiriman Utama (Rumah / Kantor)</label>
                                <textarea name="address" rows="2" class="form-control rounded-4 p-3" placeholder="Jl. Anggrek No. 12, Kelurahan, Kecamatan, Patokan..."></textarea>
                            </div>

                            <!-- Password & Konfirmasi -->
                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <label class="form-label fw-bold small">Kata Sandi <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3"><i class="bi bi-lock text-muted"></i></span>
                                        <input type="password" name="password" class="form-control rounded-end-pill py-2 border-start-0" placeholder="Minimal 8 karakter" required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label fw-bold small">Ulangi Kata Sandi <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3"><i class="bi bi-shield-check text-muted"></i></span>
                                        <input type="password" name="password_confirmation" class="form-control rounded-end-pill py-2 border-start-0" placeholder="Ulangi sandi" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Syarat Ketentuan -->
                            <div class="mb-4 form-check">
                                <input type="checkbox" class="form-check-input" id="termsCheck" required checked>
                                <label class="form-check-label text-muted small" for="termsCheck">
                                    Saya menyetujui data saya digunakan untuk kemudahan pemesanan hidangan di Dapur Rasa.
                                </label>
                            </div>

                            <!-- Tombol Submit -->
                            <button type="submit" class="btn-hw-primary w-100 justify-content-center py-2 fw-bold">
                                <i class="bi bi-person-plus-fill me-1"></i> Buat Akun Pelanggan
                            </button>
                        </form>

                        <div class="text-center mt-4 pt-2 border-top">
                            <p class="text-muted small mb-0">
                                Sudah punya akun? <a href="{{ route('public.login') }}" class="text-success fw-bold text-decoration-none">Masuk di Sini</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-public>

