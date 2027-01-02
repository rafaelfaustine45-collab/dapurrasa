<x-public title="Katalog Menu Makanan & Minuman">

    <header class="py-5 bg-light border-bottom">
        <div class="container py-4 text-center">
            <span class="eyebrow text-success fw-bold"><i class="bi bi-book-half"></i> Daftar Menu</span>
            <h1 class="display-5 fw-bold mt-2">Katalog Lengkap Dapur Rasa</h1>
            <p class="text-muted mx-auto" style="max-width: 650px;">
                Semua hidangan diolah dari bumbu alami segar dan 100% Halal. Pilih menu favorit Anda dan nikmati
                kelezatannya bersama keluarga!
            </p>

            <!-- Search Bar & Filter Kategori -->
            <div class="row justify-content-center mt-4">
                <div class="col-md-8 col-lg-6">
                    <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden border">
                        <span class="input-group-text bg-white border-0 ps-4"><i
                                class="bi bi-search text-muted"></i></span>
                        <input type="text" id="searchMenu" class="form-control border-0 px-3"
                            placeholder="Cari nama makanan atau minuman...">
                        <button class="btn btn-success px-4 font-weight-bold" type="button">Cari</button>
                    </div>
                </div>
            </div>

            <!-- Kategori Pills -->
            <div class="d-flex flex-wrap justify-content-center gap-2 mt-4 pt-2">
                <button type="button" class="btn btn-success rounded-pill px-4 py-2 fw-bold">Semua (45)</button>
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 py-2">Makanan Utama
                    (22)</button>
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 py-2">Minuman Segar
                    (12)</button>
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 py-2">Camilan & Penutup
                    (8)</button>
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 py-2">Paket Katering
                    (3)</button>
            </div>
        </div>
    </header>

    <div class="container py-5">

        @if(session('order_success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check me-2"></i>
            {{ session('order_success') }}
        </div>
        @endif

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors as $error)
                <li>{{$error}}</li>
                @endforeach
            </ul>
        </div>
        @endif


        <div class="row g-4">
            <!-- menu list -->
            @forelse($menus as $menu)
            <div class="col-md-6 col-lg-4">
                <div class="menu-card-hover">
                    <div class="menu-img-wrapper">
                        <img src="{{asset('storage/'. $menu->image) }}">
                        <span
                            class="position-absolute bottom-0 end-0 m-3 badge bg-white text-dark rounded-pill px-3 py-1 shadow-sm fw-bold">
                            {{($menu->category->name ?? 'Menu')}}
                        </span>
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h5 class="fw-bold mb-2">{{ $menu->name }}</h5>
                        <p class="text-muted small flex-grow-1">
                            {{ $menu->description }}
                        </p>
                        <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-auto">
                            <div>
                                <div class="fw-bold text-success fs-5">Rp{{number_format($menu->price , 0,',','.') }}
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 py-2 fw-bold"
                                    data-bs-toggle="modal" data-bs-target="#modalOrderMenu{{ $menu->id }}">Pesan Web
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle"
                                    data-bs-toggle="modal" data-bs-target="#menuDetailModal{{$menu->id}}"
                                    title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <a href="https://wa.me/{{ $setting->whatsapp_number }}?text=Halo%20Admin{{ urlencode($setting->shop_name) }},%20mau%20pesan%20{{ ($menu->name) }} %20Seharga: {{number_format($menu->price , 0,',',',')}}."
                                    target="_blank"
                                    class="btn btn-sm btn-success rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-whatsapp"></i> Pesan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal Detail Menu 1 -->
            <div class="modal fade" id="menuDetailModal{{$menu->id}}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content rounded-4 border-0 overflow-hidden">
                        <img src="{{asset('storage/'.$menu->image)}}" class="w-100"
                            style="height: 250px; object-fit: cover;" alt="Detail">
                        <div class="modal-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h4 class="fw-bold mb-0">{{$menu->name}}</h4>
                                <span class="badge bg-success fs-6">Rp{{number_format($menu->price,0,',','.')}}</span>
                            </div>
                            <p class="text-muted small">
                                {{ $menu->description}}
                            </p>
                            <a href="https://wa.me/{{ $setting->whatsapp_number }}?text=Halo%20Admin{{ urlencode($setting->shop_name) }},%20saya%20mau%20pesan*{{ $menu->name }}*l*%20seharga%20({{number_format($menu->price,0,',','.')}})."
                                target="_blank" class="btn btn-success w-100 rounded-pill py-2 fw-bold">
                                <i class="bi bi-whatsapp me-2"> </i>Pesan Langsung via WhatsApp boskuuhh
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Belum ada opsi yang tersedia saat ini bosku</p>
            </div>
            @endforelse
        </div>

        <!-- Custom Order Banner -->
        <div class="card border-0 rounded-4 bg-success text-white p-4 p-md-5 mt-5 shadow">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h3 class="fw-bold mb-2">Punya Permintaan Katering Khusus / Nasi Box?</h3>
                    <p class="mb-0 text-white-50">
                        Kami melayani katering rapat kantor, tasyakuran, ulang tahun, dan arisan dengan menu custom
                        sesuai anggaran Anda.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <a href="https://wa.me/{{ $setting->whatsapp_number }}?text=Halo%20Admin,%20saya%20ingin%20konsultasi%20paket%20katering/nasi%20box."
                        target="_blank" class="btn btn-light text-success btn-lg rounded-pill px-4 fw-bold">
                        <i class="bi bi-whatsapp"></i> Hubungi Tim Katering
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-public>
