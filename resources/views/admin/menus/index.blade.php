<x-admin title="Daftar Menu Makanan & Minuman — Admin CMS">

    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="font-weight-bold mb-0">Manajemen Menu & Produk</h3>
                    <p class="text-muted small">Kelola hidangan makanan, minuman, harga promo, foto, dan status ketersediaan stok.</p>
                </div>
                <a href="{{ route('admin.menus.create') }}" class="btn btn-primary btn-icon-text">
                    <i class="ti-plus btn-icon-prepend"></i> Tambah Menu Baru
                </a>
            </div>
        </div>
    </div>
    @if (session('success'))
        <div class= "alert alert-success alert-dismissible fade show" role="alert">
            <i class = "ti-check mr-2"></i> {{session('success') }}
            <button type= "button" class = "close" data-dismiss="alert">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <!-- Filter Toolbar -->
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-4 mb-2 mb-md-0">
                            <input type="text" class="form-control" placeholder="Cari nama menu...">
                        </div>
                        <div class="col-md-3 mb-2 mb-md-0">
                            <select class="form-control">
                                <option value="">Semua Kategori</option>
                                <option value="1">Makanan Utama</option>
                                <option value="2">Minuman Segar</option>
                                <option value="3">Camilan</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-2 mb-md-0">
                            <select class="form-control">
                                <option value="">Semua Status Stok</option>
                                <option value="ready">Tersedia (Ready)</option>
                                <option value="habis">Habis (Sold Out)</option>
                            </select>
                        </div>
                        <div class="col-md-2 text-right">
                            <span class="text-muted small">Total: <strong>{{$menus->count()}}</strong></span>
                        </div>
                    </div>

                    <!-- Table Menus -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th style="width: 80px;">Foto</th>
                                    <th>Nama Menu</th>
                                    <th>Kategori</th>
                                    <th>Harga Normal</th>
                                    <th>Harga Promo</th>
                                    <th>Status Stok</th>
                                    <th>Favorit</th>
                                    <th style="width: 140px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($menus as $menu)                                                      <!-- Row 1 -->
                                <tr>
                                    <td>
                                        @if ($menu->image)
                                        <img src= "{{asset('storage/'. $menu->image) }}"alt= "{{$menu->name}}" class="rounded" style="width: 55px; height: 55px; object-fit: cover;">
                                        @else
                                        <span class="badge badge-secondary">No Photo</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-dark">{{$menu->name}}</div>
                                        <small class="text-muted">{{ str($menu->description)->limit(50) }}</small>
                                    </td>
                                    <td><span class="badge badge-outline-primary"> {{ $menu->category->name ?? '-'}} </span></td>
                                    <td>Rp.{{ number_format($menu->price, 0, ',', '.') }}</td>
                                    <td>
                                        @if ($menu->discount_price)
                                        <strong class="text-success">Rp {{number_format($menu->discount_price,0,',','.')}}</strong>
                                        @else
                                        <span class="text-muted">-</span>
                                        @endif  
                                    </td>

                                    <td>
                                        @if ($menu->is_available)
                                        <span class = "badge badge-success font-weight-bold">Ready</span>

                                        @else
                                        <span class = "badge badge-secondary font-weight-bold">Habis</span>

                                        @endif
                                    </td>

                                    <td>
                                        @if($menu->is_featured)
                                            <span class = "badge badge-danger">Best Seller</span>
                                        
                                        @else
                                        <span class = "text-muted">-</span>

                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{route('admin.menus.edit', $menu->id) }}" class="btn btn-warning btn-sm p-2 text-white">
                                            <i class = "ti-pencil"></i>
                                            
                                        </a>  

                                        <form action ="{{route('admin.menus.destroy',$menu->id) }}" method="POST" class="d-inline"
                                            onsubmit = "return confirm('yakin lu mau hapus ini bro??')">
                                            @csrf
                                            @method('DELETE')
                                            <button type = "submit" class =" btn btn-danger btn-sm p-2">
                                                <i class = "ti-trash"></i>
                                            </button>
                                        </form>                         
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan = "8" class = "text-center text-muted py-4">
                                        belum ada menu hidangan wok.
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

