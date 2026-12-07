<x-admin title="Artikel & Promo — Admin CMS">

    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="font-weight-bold mb-0">Manajemen Artikel & Promo</h3>
                    <p class="text-muted small">Kelola informasi diskon, cerita bumbu rempah, dan tips kuliner untuk
                        menarik pelanggan.</p>
                </div>
                <a href="{{ route('admin.articles.create') }}" class="btn btn-primary btn-icon-text">
                    <i class="ti-plus btn-icon-prepend"></i> Tulis Artikel Baru
                </a>
            </div>
        </div>
    </div>
    @if (session('success'))
        <div class = "alert alert-success alert-dismissible fade show">
            <i class = "ti-check mr-2"></i>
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
                                    <th style="width: 80px;">Thumbnail</th>
                                    <th>Judul Artikel / Promo</th>
                                    <th>Kategori</th>
                                    <th>Tanggal Dibuat</th>
                                    <th>Status</th>
                                    <th style="width: 130px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($articles as $article)
                                    <tr>
                                        <td>
                                            <img src="{{ $article->thumbnail ? asset('storage/' . $article->thumbnail) : 'https://placehold.co/100x100?text=No+Image' }}"
                                                class="rounded" style="width: 55px; height: 55px; object-fit: cover;"
                                                alt="Thumbnail">
                                        </td>
                                        <td>
                                            <div class="font-weight-bold text-dark">{{ $article->title }}</div>
                                            <small class="text-muted">{{ Str::limit($article->content, 60) }}</small>
                                        </td>
                                        <td><span class="badge badge-success">{{ $article->category }}</span></td>
                                        <td>{{ $article->created_at->format('d M Y') }}</td>
                                        <td><span
                                                class="badge {{ $article->status === 'published' ? 'badge-success' : 'badge-secondary' }}">{{ ucfirst($article->status) }}</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.articles.edit',$article->id) }}"
                                                class="btn btn-warning btn-sm p-2 text-white" title="Edit">
                                                <i class="ti-pencil"></i>
                                            </a>
                                            <form action = "{{ route('admin.articles.destroy', $article->id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('yakin ingin hapus artikel ini bang??')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm p-2"
                                                    onclick="confirm('Hapus artikel?') || event.preventDefault();"
                                                    title="Hapus">
                                                    <i class="ti-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class = "text-center py-4 text-muted">
                                            Belum ada artikel atau promo baru anjay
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

</x-admin>
