<x-admin title="Tambah Menu Baru — Admin CMS">

    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="font-weight-bold mb-0">Tambah Menu Baru</h3>
                    <p class="text-muted small">Lengkapi formulir berikut untuk menambahkan hidangan baru ke katalog website Dapur Rasa.</p>
                </div>
                <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="ti-arrow-left mr-1"></i> Kembali ke Daftar Menu
                </a>
            </div>
        </div>
    </div>

    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Gagal!</strong> Periksa kembali inputan Anda.
        <ul class = "mb-0 mt-1">
        @foreach($errors->all() as $error)
        <li>{{$error}}</li>
        @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif
    <div class="row">
        <div class="col-lg-10 mx-auto grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">Informasi Hidangan</h4>
                    
                    <form action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <!-- Nama & Kategori -->
                        <div class="row">
                            <div class="col-md-8 form-group">
                                <label class="font-weight-bold">Nama Menu Makanan / Minuman <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" placeholder="Contoh: Bebek Goreng Sambal Ijo" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Kategori Hidangan <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-control" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}">
                                        {{ $category->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Harga Normal & Harga Promo -->
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Harga Normal (Rp) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text font-weight-bold">Rp</span></div>
                                    <input type="number" name="price" class="form-control" placeholder="28000" required>
                                </div>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Harga Promo / Diskon (Rp) <small class="text-muted">(Kosongkan jika tidak promo)</small></label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text font-weight-bold">Rp</span></div>
                                    <input type="number" name="discount_price" class="form-control" placeholder="24000">
                                </div>
                            </div>
                        </div>

                        <!-- Upload Foto Menu & Preview -->
                        <div class="form-group">
                            <label class="font-weight-bold">Foto Menu <span class="text-danger">*</span></label>
                            <input type="file" name="image" class="form-control-file" accept="image/*" onchange="previewImage(event)" required>
                            <small class="text-muted d-block mt-1">Format: JPG, PNG, WEBP. Maksimal ukuran 2MB. Gunakan foto jelas dan menggugah selera.</small>
                            
                            <div class="mt-3" id="previewContainer" style="display: none;">
                                <img id="previewImg" src="#" alt="Preview" class="rounded shadow-sm" style="max-height: 200px; object-fit: cover;">
                            </div>
                        </div>

                        <!-- Deskripsi Menu -->
                        <div class="form-group">
                            <label class="font-weight-bold">Deskripsi Hidangan & Komposisi</label>
                            <textarea name="description" rows="4" class="form-control" placeholder="Jelaskan cita rasa, bumbu khas, atau isian menu secara menggugah selera..."></textarea>
                        </div>

                        <!-- Status Stok & Rekomendasi -->
                        <div class="row mt-3">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold d-block">Status Ketersediaan</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="is_available" id="ready" value="1" checked>
                                    <label class="form-check-label text-success font-weight-bold" for="ready">Tersedia (Ready Stock)</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="is_available" id="habis" value="0">
                                    <label class="form-check-label text-danger font-weight-bold" for="habis">Stok Habis (Sold Out)</label>
                                </div>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold d-block">Penanda Khusus</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1">
                                    <label class="form-check-label font-weight-bold" for="is_featured">
                                        Tampilkan sebagai Menu Rekomendasi / Best Seller di Halaman Utama
                                    </label>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary mr-2">Batal</a>
                            <button type="submit" class="btn btn-primary font-weight-bold px-4">
                                <i class="ti-save mr-1"></i> Simpan Menu
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function previewImage(event) {
            const input = event.target;
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImg').src = e.target.result;
                    document.getElementById('previewContainer').style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
    @endpush

</x-admin>

