<x-admin title="Galeri Foto — Admin CMS">

    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="font-weight-bold mb-0">Manajemen Galeri Foto</h3>
                    <p class="text-muted small">Kelola foto-foto suasana kedai, kebersihan dapur, serta dokumentasi
                        pesanan katering.</p>
                </div>
                <button type="button" class="btn btn-primary btn-icon-text" data-toggle="modal"
                    data-target="#modalUploadFoto">
                    <i class="ti-upload btn-icon-prepend"></i> Upload Foto Baru
                </button>
            </div>
        </div>
    </div>
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class = "ti-check mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>

    @endif

    <!-- Grid Foto Galeri -->
    <div class="row">
        <!-- Foto 1 -->
        @forelse ($galleries as $gallery)
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card h-100">
                    <img src="{{ asset('storage/' . $gallery->image) }}" class="card-img-top"
                        style="height: 200px; object-fit: cover;" alt="Galeri">
                    <div class="card-body p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="font-weight-bold mb-1">{{ $gallery->title }}</h6>
                            <span class="badge badge-info">{{ $gallery->category }}</span>
                        </div>
                        <form action="{{ route('admin.galleries.destroy', $gallery->id) }}" method='POST'
                            onsubmit="return confirm('yakin mau hapus foto ini mas??');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="ti-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-muted">belum ada foto yang di gallery mas</div>
        @endforelse
    </div>

    <!-- Modal Upload Foto -->
    <div class="modal fade" id="modalUploadFoto" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title font-weight-bold">Upload Foto Galeri</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="font-weight-bold">Judul / Keterangan Foto</label>
                            <input type="text" name="title" class="form-control"
                                placeholder="Misal: Suasana Kedai Siang Hari" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Kategori Galeri</label>
                            <select name="category" class="form-control">
                                <option value="Makanan">Makanan & Minuman</option>
                                <option value="Suasana">Suasana Kedai</option>
                                <option value="Dapur">Dapur & Proses Masak</option>
                                <option value="Katering">Pesanan Katering</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Pilih File Foto</label>
                            <input type="file" name="image" class="form-control-file" accept="image/*" required>
                            <small class="text-muted">Format: JPG, PNG, WEBP. Maks 2MB.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm">Upload Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</x-admin>
