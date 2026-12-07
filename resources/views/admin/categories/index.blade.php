<x-admin title="Kategori Menu — Admin CMS UMKM">
    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="font-weight-bold mb-0">Manajemen Kategori Menu</h3>
                    <p class="text-muted small">Kelola kelompok hidangan seperti Makanan Utama, Minuman Segar, Camilan, dan Paket Katering.</p>
                </div>
                <button type="button" class="btn btn-primary btn-icon-text" data-toggle="modal" data-target="#modalTambahKategori">
                    <i class="ti-plus btn-icon-prepend"></i> Tambah Kategori Baru
                </button>
            </div>
        </div>
    </div>

    {{-- Pesan Notifikasi Sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="ti-check mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Daftar Kategori Tersedia</h4>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Nama Kategori</th>
                                    <th>Slug URL</th>
                                    <th>Jumlah Menu</th>
                                    <th>Urutan Tampil</th>
                                    <th style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($categories as $category)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong class="text-dark">{{ $category->name }}</strong></td>
                                        <td><code>{{ $category->slug }}</code></td>
                                        <td><span class="badge badge-info">{{ $category->menus_count }} Menu</span></td>
                                        <td>{{ $category->order_position }}</td>
                                        <td>
                                            {{-- Tombol Edit --}}
                                            <button type="button" class="btn btn-warning btn-sm p-2 text-white" data-toggle="modal" data-target="#modalEditKategori{{ $category->id }}" title="Edit">
                                                <i class="ti-pencil"></i>
                                            </button>
                                            
                                            {{-- Tombol Hapus --}}
                                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori {{ $category->name }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm p-2" title="Hapus">
                                                    <i class="ti-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            Belum ada kategori menu. Silakan klik tombol <strong>Tambah Kategori Baru</strong> di atas.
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

    <!-- Modal Tambah Kategori -->
    <div class="modal fade" id="modalTambahKategori" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title font-weight-bold">Tambah Kategori Baru</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="font-weight-bold">Nama Kategori</label>
                            <input type="text" class="form-control" name="name" placeholder="Misal: Paket Sarapan Pagi" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Urutan Posisi</label>
                            <input type="number" class="form-control" name="order_position" value="1">
                            <small class="text-muted">Urutan posisi saat ditampilkan di filter menu publik.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Kategori</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Kategori dinamis -->
     @foreach ($categories as  $category)
    <div class="modal fade" id="modalEditKategori{{$category->id}}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title font-weight-bold">Edit Kategori</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="font-weight-bold">Nama Kategori</label>
                            <input type="text" class="form-control" name="name" value="{{ $category->name }}" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Urutan Posisi</label>
                            <input type="number" class="form-control" name="order_position" value="{{ $category->order_position}}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Perbarui</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach

</x-admin>

