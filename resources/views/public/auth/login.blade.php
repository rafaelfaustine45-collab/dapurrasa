<x-public title="Masuk Akun Pelanggan">

    <div class="py-5 bg-light" style="min-height: 85vh; display: flex; align-items: center;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-7 col-lg-5">
                    
                    <!-- Tab Pilihan Login: Pelanggan vs Admin -->
                    <div class="d-flex justify-content-center mb-3">
                        <div class="bg-white p-1 rounded-pill shadow-sm border d-inline-flex">
                            <a href="{{ route('public.login') }}" class="btn btn-sm btn-success rounded-pill px-4 fw-bold">
                                <i class="bi bi-person me-1"></i> Pelanggan
                            </a>
                            <a href="{{ route('admin.login') }}" class="btn btn-sm btn-light text-muted rounded-pill px-4 fw-bold">
                                <i class="bi bi-shield-lock me-1"></i> Admin CMS
                            </a>
                        </div>
                    </div>

                    <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white">
                        <div class="text-center mb-4">
                            <span class="hw-logo-mark text-success fs-1 mb-2 d-inline-block"><i class="bi bi-fire"></i></span>
                            <h3 class="fw-bold mb-1">Masuk Akun Pelanggan</h3>
                            <p class="text-muted small">Khusus pelanggan untuk memantau pesanan & simpan alamat pengiriman.</p>
                        </div>

                        <form id="loginUserForm" action="{{ route('public.account.orders') }}" method="GET">
                            <!-- Email / No WA -->
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Alamat Email atau Nomor WhatsApp</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3"><i class="bi bi-person text-muted"></i></span>
                                    <input type="text" id="userInputId" name="login_id" class="form-control rounded-end-pill py-2 border-start-0" placeholder="nama@email.com atau 08123456789" value="pelanggan@example.com" required>
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <label class="form-label fw-bold small mb-1">Kata Sandi</label>
                                    <a href="{{ route('public.forgot-password') }}" class="text-success small fw-bold text-decoration-none">Lupa Sandi?</a>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3"><i class="bi bi-lock text-muted"></i></span>
                                    <input type="password" name="password" class="form-control rounded-end-pill py-2 border-start-0" placeholder="••••••••" value="password123" required>
                                </div>
                            </div>

                            <!-- Remember Me -->
                            <div class="mb-4 form-check">
                                <input type="checkbox" class="form-check-input" id="rememberUser" checked>
                                <label class="form-check-label text-muted small" for="rememberUser">Ingat saya di perangkat ini</label>
                            </div>

                            <!-- Tombol Submit -->
                            <button type="submit" class="btn-hw-primary w-100 justify-content-center py-2 fw-bold">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                            </button>
                        </form>

                        <div class="text-center mt-4 pt-2 border-top">
                            <p class="text-muted small mb-0">
                                Belum punya akun? <a href="{{ route('public.register') }}" class="text-success fw-bold text-decoration-none">Daftar Akun Baru</a>
                            </p>
                        </div>
                    </div>

                    <!-- Banner Pintas ke Admin -->
                    <div class="card border-0 rounded-4 shadow-sm p-3 bg-white mt-3 text-center border-start border-primary border-4">
                        <small class="text-muted">
                            Anda Pemilik / Pengelola Toko? 
                            <a href="{{ route('admin.login') }}" class="text-primary fw-bold text-decoration-none ms-1">
                                <i class="bi bi-shield-lock"></i> Masuk ke Panel Admin CMS &rarr;
                            </a>
                        </small>
                    </div>

                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Deteksi pintar: jika user mengetik admin, otomatis arahkan ke dashboard admin
        document.getElementById('loginUserForm').addEventListener('submit', function(e) {
            const val = document.getElementById('userInputId').value.toLowerCase();
            if (val.includes('admin')) {
                e.preventDefault();
                window.location.href = "{{ route('admin.dashboard') }}";
            }
        });
    </script>
    @endpush

</x-public>
