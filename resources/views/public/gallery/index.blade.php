<x-public title="Galeri Foto Kedai & Menu">

    <header class="py-5 bg-light border-bottom">
        <div class="container py-4 text-center">
            <span class="eyebrow text-success fw-bold"><i class="bi bi-images"></i> Galeri Kami</span>
            <h1 class="display-5 fw-bold mt-2">Momen & Kenikmatan Rasa</h1>
            <p class="text-muted mx-auto" style="max-width: 650px;">
                Dokumentasi sajian masakan, kebersihan dapur, suasana santap di tempat, dan pesanan katering Dapur Rasa.
            </p>
        </div>
    </header>

    <div class="container py-5">
        <div class="row g-4">
            @forelse ( $galleries as $gallery )

            <div class="col-md-4 col-sm-6">
                <div class="card border-0 rounded-4 overflow-hidden shadow-sm h-100">
                    <img src="{{asset('storage/'. $gallery->image) }}" class="card-img-top" style="height: 260px; object-fit: cover;" alt="Galeri">
                    <div class="card-body p-3 text-center">
                        <h6 class="fw-bold mb-1">{{$gallery->title}}</h6>
                        <span class="text-muted small">{{$gallery->category}}</span>
                    </div>
                </div>
            </div>
            @empty
            <div class = "col-12 text-center py-5">
                <p class = "text-muted"> Belum Ada Foto</p>
            </div>
            @endforelse
        </div>
    </div>

</x-public>

