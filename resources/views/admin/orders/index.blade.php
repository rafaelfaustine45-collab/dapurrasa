<x-admin title="Daftar Pesanan — Admin CMS UMKM">

    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="font-weight-bold mb-0">Manajemen Pesanan Masuk</h3>
                    <p class="text-muted small">Pantau pesanan dari website dan WhatsApp, perbarui status pengiriman dan
                        pembayaran.</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary btn-sm" onclick="window.print()">
                        <i class="ti-printer mr-1"></i> Cetak Laporan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs Filter Status -->
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="btn-group" role="group">
                <a href="{{route('admin.orders.index')}}"
                    class="btn btn-sm {{ !request('status')?' btn-primary font-weight-bold  ':'btn-outline-secondary' }}">semua
                    pesanan</a>
                <a href="{{route('admin.orders.index',['status'=>'pending'])}}"
                    class="btn btn-sm {{ request('status')==='pending'?'btn-primary font-weight-bold':'btn-outline-secondary'}}">pesanan
                    masuk</a>
                <a href="{{route('admin.orders.index',['status'=>'processing'])}}"
                    class="btn btn-sm {{ request('status')==='processing'?'btn-primary font-weight-bold':'btn-outline-secondary'}}">pesanan
                    diproses</a>
                <a href="{{route('admin.orders.index',['status'=>'completed'])}}"
                    class="btn btn-sm {{ request('status')==='completed'?'btn-primary font-weight-bold':'btn-outline-secondary'}}">pesanan
                    selesai</a>
                <a href="{{route('admin.orders.index',['status'=>'cancelled'])}}"
                    class="btn btn-sm {{ request('status')==='cancelled'?'btn-primary font-weight-bold':'btn-outline-secondary' }}">pesanan
                    dibatalkan</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">

                        @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="ti-check mr-2"></i>
                            {{ session('success') }}
                        </div>
                        @endif

                        @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                <li>{{$error}}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No Order</th>
                                    <th>Waktu</th>
                                    <th>Pelanggan</th>
                                    <th>Tipe Pesanan</th>
                                    <th>Rincian Menu</th>
                                    <th>Total Bayar</th>
                                    <th>Status</th>
                                    <th style="width: 160px;">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($orders as $order)
                                <tr>
                                    <td><strong class="text-primary font-weight-bold">{{$order->order_number}}</strong>
                                    </td>
                                    <td><small class="text-muted">{{$order->created_at->diffForHumans()}}</small></td>
                                    <td>
                                        <div class="font-weight-bold">{{ $order->customer_name}}</div>
                                        <small class="text-muted">{{$order->customer_phone}}</small>
                                    </td>
                                    <td><span class="badge badge-outline-warning">{{$order->order_type}}</span></td>
                                    <td>{{Str::limit($order->order_items,45)}}</td>
                                    <td><strong
                                            class="text-success"> Rp.{{number_format($order->total_amount , 0,',','.')}}</strong>
                                    </td>
                                    <td>
                                        @if($order->status =='pending')
                                        <span class="badge badge-warning">Menunggu Bro</span>
                                        @elseif($order->status =='processing')
                                        <span class="badge badge-info">Diproses Bro</span>
                                        @elseif($order->status == 'delivered')
                                        <span class="badge badge-primary">Di Antar Bro</span>
                                        @elseif($order->status == 'completed')
                                        <span class="badge badge-success">Selesai bro</span>
                                        @else
                                        <span class="badge badge-danger">Ditolak Bro</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-info btn-sm p-2" data-toggle="modal"
                                            data-target="#modalDetailPesanan{{ $order->id }}" title="Lihat Rincian">
                                            <i class="ti-eye"></i>
                                        </button>
                                        <a href="https://wa.me/{{ preg_replace('/^0/','62',preg_replace('/[^0-9]/','',$order->customer_phone)) }}"
                                            target="_blank" class="btn btn-success btn-sm p-2" title="Chat WhatsApp">
                                            <i class="ti-comment"></i>
                                        </a>

                                        <form action="{{ route('admin.orders.destroy',$order->id) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin Mau Hapus Orderan Ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm p-2"
                                            title="hapus orderan">
                                            <i class="ti-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <p class="text-muted">Belum Ada Pesanan Boscuuu</p>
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

    <!-- Modal Detail Pesanan 1 -->
    <div class="modal fade" id="modalDetailPesanan1" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">Rincian Pesanan #ORD-1092</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                        <div>
                            <strong>Nama Pemesan:</strong> Budi Santoso<br>
                            <small class="text-muted">WhatsApp: 0812-9876-5432</small>
                        </div>
                        <div class="text-right">
                            <span class="badge badge-warning">Menunggu Konfirmasi</span><br>
                            <small class="text-muted">Metode: Delivery</small>
                        </div>
                    </div>

                    <h6>Alamat Pengantaran:</h6>
                    <p class="text-muted small bg-light p-2 rounded">
                        Jl. Radio Dalam No. 45, RT 02/RW 05, Kebayoran Baru, Jakarta Selatan. (Pagar hitam depan pos
                        satpam).
                    </p>

                    <h6>Menu yang Dipesan:</h6>
                    <table class="table table-sm mb-3">
                        <tr>
                            <td>2x Ayam Bakar Madu Spesial</td>
                            <td class="text-right">Rp 56.000</td>
                        </tr>
                        <tr>
                            <td>2x Es Jeruk Kasturi Selasih</td>
                            <td class="text-right">Rp 24.000</td>
                        </tr>
                        <tr class="font-weight-bold border-top">
                            <td>Total Pembayaran:</td>
                            <td class="text-right text-success">Rp 80.000</td>
                        </tr>
                    </table>

                    <div class="form-group mb-0">
                        <label class="font-weight-bold">Ubah Status Pesanan:</label>
                        <select class="form-control form-control-sm">
                            <option value="pending" selected>Menunggu Konfirmasi</option>
                            <option value="processing">Sedang Dimasak / Diproses</option>
                            <option value="delivered">Sedang Diantar</option>
                            <option value="completed">Selesai</option>
                            <option value="cancelled">Batalkan Pesanan</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                    <a href="https://wa.me/6281298765432?text=Halo%20Budi,%20pesanan%20kamu%20#ORD-1092%20sedang%20kami%20siapkan."
                        target="_blank" class="btn btn-success btn-sm">
                        <i class="ti-comment mr-1"></i> Konfirmasi via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>

</x-admin>
