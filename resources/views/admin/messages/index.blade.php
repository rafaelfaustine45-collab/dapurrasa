<x-admin title="Pesan Pelanggan — Admin CMS">

    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="font-weight-bold mb-0">Kotak Pesan & Masukan Pelanggan</h3>
                    <p class="text-muted small">Kelola pesan masuk, pertanyaan katering, serta kritik & saran yang
                        dikirim pengunjung melalui website.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                <i class="ti-check mr-2"></i>
                                {{ session('success') }}
                            </div>
                        @endif

                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Pengirim</th>
                                    <th>Kontak</th>
                                    <th>Subjek</th>
                                    <th>Cuplikan Pesan</th>
                                    <th>Waktu</th>
                                    <th>Status</th>
                                    <th style="width: 130px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($messages as $message)
                                    <tr>
                                        <td><strong class="text-dark">{{ $message->name }}</strong></td>
                                        <td>
                                            <div>{{ $message->phone }}</div>
                                            <small class="text-muted">{{ $message->email }}</small>
                                        </td>
                                        <td><span class="badge badge-info">{{ $message->subject }}</span></td>
                                        <td>"{{ Str::limit($message->message, 50) }}"</td>
                                        <td><small
                                                class="text-muted">{{ $message->created_at->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            @if ($message->is_read)
                                                <span class="badge badge-success font-weight-bold"> Dibaca</span>
                                            @else
                                                <span class="badge badge-danger font-weight-bold">Belum Di Baca</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-primary btn-sm p-2"
                                                data-toggle="modal" data-target="#modalBukaPesan{{ $message->id }}"
                                                title="Baca Pesan Lengkap">
                                                <i class="ti-email"></i>
                                            </button>
                                            <a href="https://wa.me/{{preg_replace('/^0/','62',preg_replace('/[^0-9]/','',$message->phone))}}" target="_blank" class="btn btn-success btn-sm p-2"
                                                title="Balas via WhatsApp">
                                                <i class="ti-comment"></i>
                                            </a>

                                            <form action="{{ route('admin.messages.destroy', $message->id) }}"
                                                method="POST"class="d-inline"
                                                onsubmit="return confirm('yakin mau hapus ini broo??')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm p-2"
                                                    title="Hapus">
                                                    <i class="ti-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7"class="text-center py-5 text-muted">
                                            Belum Ada Pesan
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

    <!-- Modal Buka Pesan 1 -->

    @foreach ($messages as $message )
    <div class="modal fade" id="modalBukaPesan{{ $message->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">{{$message->name}}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="mb-1"><strong>WhatsApp:</strong>{{$message->phone}}</p>
                    <p class="mb-1"><strong>Email:</strong>{{$message->email}}</p>
                    <p class="mb-3"><strong>Subjek:</strong> <span class="badge badge-info">{{$message->subject}}</span>
                    </p>

                    <h6 class="font-weight-bold">Isi Pesan:</h6>
                    <div class="p-3 bg-light rounded text-muted">
                        {{ $message->message }}
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                    @if (!$message->is_read)
                    <form action="{{ route('admin.messages.update', $message->id) }}"
                        method="POST"class="d-inline">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="ti-eye mr-1"></i> Tandai Sudah Dibaca
                        </button>
                    </form>
                    @endif

                    <a href="https://wa.me/{{preg_replace('/^0/','62',preg_replace('/[^0-9]/','',$message->phone))}}"
                        target="_blank" class="btn btn-success btn-sm">
                        <i class="ti-comment mr-1"></i> Balas Langsung ke WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
     @endforeach

</x-admin>
