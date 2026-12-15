<x-admin title="Testimoni Pelanggan — Admin CMS">

    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="font-weight-bold mb-0">Manajemen Testimoni & Ulasan</h3>
                    <p class="text-muted small">Kelola ulasan kepuasan pelanggan yang ditampilkan di halaman beranda
                        website.</p>
                </div>
                <button type="button" class="btn btn-primary btn-icon-text" data-toggle="modal"
                    data-target="#modalTambahTestimoni">
                    <i class="ti-plus btn-icon-prepend"></i> Tambah Testimoni Manual
                </button>
            </div>
        </div>
    </div>
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="ti-check mr-2"></i>
        {{ session('success') }}
    </div>
    @endif
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Pelanggan</th>
                                    <th>Rating</th>
                                    <th>Isi Ulasan</th>
                                    <th>Tampil di Web</th>
                                    <th style="width: 120px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Testi 1 -->
                                @forelse ($testimonials as $testimonial)
                                <tr>
                                    <td>
                                        <div class="font-weight-bold text-dark">{{ $testimonial->customer_name }}
                                        </div>
                                        <small class="text-muted">{{ $testimonial->customer_role }}</small>
                                    </td>
                                    <td>
                                        <span class="text-warning font-weight-bold">
                                            @for ($i=1; $i <=$testimonial->rating; $i++)

                                                <i class="ti-star"></i>

                                                @endfor

                                                ({{ $testimonial->rating }}/5)
                                        </span>
                                    </td>
                                    <td>"{{ $testimonial->review }}"</td>
                                    <td>
                                        @if ($testimonial->is_published)
                                        <span class="badge badge-success">
                                            <i class="ti-check"></i>
                                            Ditampilkan</span>
                                        @else
                                        <span class="badge badge-danger">
                                            <i class="ti-na"></i>
                                            Tidak Ditampilkan</span>

                                        @endif
                                    </td>
                                    <td>

                                        <form action="{{ route('admin.testimonials.update', $testimonial->id) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-warning btn-sm p-2 text-white"
                                                title="Sembunyikan / Edit">
                                                <i class="ti-pencil"></i>
                                            </button>
                                        </form>


                                        <form action="{{ route('admin.testimonials.destroy', $testimonial->id) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('yakin ingin hapus  ini bang??')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm p-2"
                                                onclick="confirm('Hapus testimoni ini?') || event.preventDefault();"
                                                title="Hapus">
                                                <i class="ti-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        Belum ada testimoni
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Testimoni -->
    <div class="modal fade" id="modalTambahTestimoni" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title font-weight-bold">Tambah Ulasan Baru</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="font-weight-bold">Nama Pelanggan</label>
                            <input type="text" name="customer_name" class="form-control"
                                placeholder="Contoh: Hendra Kurniawan" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Pekerjaan / Domisili (Opsional)</label>
                            <input type="text" name="customer_role" class="form-control"
                                placeholder="Contoh: Karyawan Swasta / Warga Sekitar">
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Rating Bintang</label>
                            <select name="rating" class="form-control">
                                <option value="5">★★★★★ (5 Bintang - Sangat Puas)</option>
                                <option value="4">★★★★☆ (4 Bintang - Puas)</option>
                                <option value="3">★★★☆☆ (3 Bintang - Cukup)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Isi Testimoni / Review</label>
                            <textarea name="review" rows="3" class="form-control"
                                placeholder="Tuliskan ulasan pelanggan di sini..." required></textarea>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Pilih Avatar Lu Bro</label>
                            <input type="file" name='avatar' class="form-control-file" accept="image/*">
                            <small class="text-muted">Biar Sangar</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan Testimoni</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</x-admin>
