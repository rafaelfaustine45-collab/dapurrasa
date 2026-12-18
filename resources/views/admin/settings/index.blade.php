<x-admin title="Pengaturan Profil Usaha & Website — Admin CMS">

    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="font-weight-bold mb-0">Pengaturan Profil Usaha & Website</h3>
                    <p class="text-muted small">Kelola identitas kedai, nomor WhatsApp pemesanan, jam buka, lokasi Maps,
                        dan akun media sosial.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <!-- Nav Tabs Settings -->
                    @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="ti-check mr-2"></i>
                        {{ session('success') }}
                    </div>
                    @endif

                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error )
                            <li>{{$error}}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <ul class="nav nav-tabs" id="settingTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active font-weight-bold" id="profil-tab" data-toggle="tab" href="#profil"
                                role="tab">
                                <i class="ti-home mr-1"></i> Profil Usaha
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold" id="kontak-tab" data-toggle="tab" href="#kontak"
                                role="tab">
                                <i class="ti-headphone-alt mr-1"></i> Kontak & WhatsApp
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold" id="jam-tab" data-toggle="tab" href="#jam" role="tab">
                                <i class="ti-time mr-1"></i> Jam Operasional
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold" id="sosmed-tab" data-toggle="tab" href="#sosmed"
                                role="tab">
                                <i class="ti-share mr-1"></i> Media Sosial & SEO
                            </a>
                        </li>
                    </ul>

                    <!-- Tab Contents -->
                    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="tab-content py-4" id="settingTabContent">

                            <!-- TAB 1: Profil Usaha -->
                            <div class="tab-pane fade show active" id="profil" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold">Nama Usaha / Kedai <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="shop_name" class="form-control" value="{{ $setting->shop_name }}"
                                            required>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold">Slogan / Tagline <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="tagline" class="form-control"
                                            value="{{ $setting->tagline }}" required>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold">Deskripsi Singkat Usaha</label>
                                    <textarea name="description" rows="3"
                                        class="form-control">{{ $setting->description }}</textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold">Upload Logo Usaha</label>
                                        @if ($setting->logo)
                                        <img src="{{ asset('storage/'.$setting->logo) }}" alt="{{ $setting->logo }}" class="rounded mb-2 d-block" style="width: 55px; height:55px ; object-fit:cover">
                                        @else
                                        <span class="badge badge-secondary"> Gaada logo bang</span>                                        @endif
                                        <input type="file" name="logo" class="form-control-file" accept="image/*">
                                        <small class="text-muted">Logo toko berlatar transparan (PNG). Maks 1MB.</small>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold">Status Buka Kedai Hari Ini</label>
                                        <select name="is_open" class="form-control">
                                            <option value="1" {{ $setting->is_open ? 'selected':''}}> Buka bosku</option>
                                            <option value="0" {{ !$setting->is_open ? 'selected':''}}>Wes tutup bosku</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB 2: Kontak & WhatsApp -->
                            <div class="tab-pane fade" id="kontak" role="tabpanel">
                                <div class="alert alert-info">
                                    <i class="ti-info-alt mr-1"></i> <strong>Penting:</strong> Nomor WhatsApp di bawah
                                    ini akan otomatis menjadi tujuan saat pengunjung mengklik tombol <em>"Pesan via
                                        WhatsApp"</em> di seluruh halaman website.
                                </div>

                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold">Nomor WhatsApp Toko (Awali 62) <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i
                                                        class="ti-mobile"></i></span></div>
                                            <input type="text" name="whatsapp_number" class="form-control"
                                                value="{{ $setting->whatsapp_number }}" required>
                                        </div>
                                        <small class="text-muted">Format tanpa tanda plus atau spasi, contoh:
                                            6281234567890</small>
                                    </div>

                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold">Email Resmi Toko</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i
                                                        class="ti-email"></i></span></div>
                                            <input type="email" name="email" class="form-control"
                                                value="{{ $setting->email }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold">Alamat Lengkap Kedai / Dapur</label>
                                    <textarea name="address" rows="2"
                                        class="form-control">{{$setting->address}}</textarea>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold">Embed Google Maps (Iframe)</label>
                                    <textarea name="maps_iframe" rows="3" class="form-control"
                                        placeholder="Tempelkan kode <iframe src='...'> dari Google Maps di sini">{{$setting->maps_iframe}}</textarea>
                                </div>
                            </div>

                            <!-- TAB 3: Jam Operasional -->
                            <div class="tab-pane fade" id="jam" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold">Jam Buka Hari Kerja (Senin - Jumat)</label>
                                        <input type="text" name="hours_weekday" class="form-control"
                                            value="{{ $setting->hours_weekday }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold">Jam Buka Akhir Pekan (Sabtu - Minggu)</label>
                                        <input type="text" name="hours_weekend" class="form-control"
                                            value="{{ $setting->hours_weekend }}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold">Catatan Pengiriman / Last Order</label>
                                    <input type="text" name="last_order_note" class="form-control"
                                        value="{{ $setting->last_order_note }}">
                                </div>
                            </div>

                            <!-- TAB 4: Media Sosial -->
                            <div class="tab-pane fade" id="sosmed" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold">Akun Instagram</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i
                                                        class="ti-instagram"></i></span></div>
                                            <input type="text" name="instagram_url" class="form-control"
                                                value="{{ $setting->instagram_url }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold">Akun TikTok</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i
                                                        class="ti-video-camera"></i></span></div>
                                            <input type="text" name="tiktok_url" class="form-control"
                                                value="{{ $setting->tiktok_url }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold">Facebook Page</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i
                                                        class="ti-facebook"></i></span></div>
                                            <input type="text" name="facebook_url" class="form-control"
                                                value="{{ $setting->facebook_url }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold">Channel YouTube (Opsional)</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i
                                                        class="ti-youtube"></i></span></div>
                                            <input type="text" name="youtube_url" class="form-control"
                                                value="{{ $setting->youtube_url }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="mt-2 mb-4">
                        <button type="submit" class="btn btn-primary font-weight-bold px-4">
                            <i class="ti-save mr-1"></i> Simpan Seluruh Pengaturan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</x-admin>
