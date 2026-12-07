<x-admin title="Tulis Artikel Baru — Admin CMS">

    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="font-weight-bold mb-0">Tulis Artikel / Promo Baru</h3>
                    <p class="text-muted small">Buat artikel edukasi rasa atau penawaran promo diskon untuk dipajang di web publik.</p>
                </div>
                <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="ti-arrow-left mr-1"></i> Kembali ke Daftar Artikel
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-10 mx-auto grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <form action="{{ Route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label class="font-weight-bold">Judul Artikel / Promo <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" value="{{ $article->title }}" placeholder="Contoh: Promo Spesial Weekend: Beli 2 Ayam Bakar Gratis 1 Es Jeruk" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Kategori Artikel <span class="text-danger">*</span></label>
                                <select name="category" class="form-control" required>
                                    <option value="Promo" {{ $article->category=='Promo'? 'selected':'' }}>Promo & Diskon</option>
                                    <option value="Tips Kuliner" {{ $article->category=='Tips Kuliner'? 'selected':'' }}>Tips Kuliner & Resep</option>
                                    <option value="Katering" {{ $article->category=='Katering'? 'selected':'' }}>Info Katering</option>
                                    <option value="Cerita Dapur" {{ $article->category=='Cerita Dapur'? 'selected':'' }}>Cerita Dapur & UMKM</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Status Publikasi</label>
                                <select name="status" class="form-control">
                                    <option value="published" {{ $article->status=='published'?'selected':'' }}>Published bos</option>
                                    <option value="draft" {{ $article->status=='draft'?'selected':'' }}>draft</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Foto Sampul / Thumbnail <span class="text-danger">*</span></label>
                            <input type="file" name="thumbnail" class="form-control-file" accept="image/*" onchange="previewThumbnail(event)">
                            <small class="text-muted d-block mt-1">Ukuran yang disarankan: 800 x 500 pixel. Format JPG/PNG/WEBP.</small>
                            <div class="mt-2" id="thumbPreviewContainer" style="display: none;">
                                <img id="thumbPreview" src="#" alt="Preview" class="rounded" style="max-height: 180px;">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Isi Konten Artikel <span class="text-danger">*</span></label>
                            <textarea name="content" rows="8" class="form-control" placeholder="" required>{{ $article->content }}</textarea>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary mr-2">Batal</a>
                            <button type="submit" class="btn btn-primary font-weight-bold px-4">
                                <i class="ti-save mr-1"></i> Perbarui Article
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function previewThumbnail(event) {
            const input = event.target;
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('thumbPreview').src = e.target.result;
                    document.getElementById('thumbPreviewContainer').style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
    @endpush

</x-admin>

