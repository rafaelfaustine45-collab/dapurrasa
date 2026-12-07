<x-public title="Lupa Kata Sandi">

    <div class="py-5 bg-light" style="min-height: 80vh; display: flex; align-items: center;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-7 col-lg-5">
                    <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white">
                        <div class="text-center mb-4">
                            <span class="hw-logo-mark text-success fs-1 mb-2 d-inline-block"><i class="bi bi-key-fill"></i></span>
                            <h3 class="fw-bold mb-1">Lupa Kata Sandi?</h3>
                            <p class="text-muted small">Masukkan alamat email atau nomor WhatsApp yang terdaftar untuk menerima petunjuk reset kata sandi.</p>
                        </div>

                        <form action="#" method="POST">
                            <div class="mb-4">
                                <label class="form-label fw-bold small">Email atau WhatsApp Terdaftar</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3"><i class="bi bi-envelope text-muted"></i></span>
                                    <input type="text" name="identity" class="form-control rounded-end-pill py-2 border-start-0" placeholder="nama@email.com atau 08123456789" required>
                                </div>
                            </div>

                            <button type="button" class="btn-hw-primary w-100 justify-content-center py-2 fw-bold" onclick="alert('Link reset sandi telah disiapkan! Nanti controller backend Anda yang akan mengirim token atau kode verifikasi.')">
                                <i class="bi bi-send-fill me-1"></i> Kirim Petunjuk Reset Sandi
                            </button>
                        </form>

                        <div class="text-center mt-4 pt-2 border-top">
                            <p class="text-muted small mb-0">
                                Kembali ke <a href="{{ route('public.login') }}" class="text-success fw-bold text-decoration-none">Halaman Masuk</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-public>

