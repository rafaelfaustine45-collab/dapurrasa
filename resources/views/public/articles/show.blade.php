<x-public title="{{ $article->title }}">

    <article class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb" class="mb-4">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('public.home') }}" class="text-success">Beranda</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('public.articles.index') }}" class="text-success">Artikel</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{Str::limit( $article->title,30 )}}</li>
                        </ol>
                    </nav>

                    <span class="badge bg-success px-3 py-2 rounded-pill fw-bold mb-3">{{$article->category}}</span>
                    <h1 class="display-6 fw-bold mb-3">{{$article->title}}</h1>

                    <div class="d-flex align-items-center gap-3 text-muted small pb-3 border-bottom mb-4">
                        <span><i class="bi bi-person-circle"></i> Tim Dapur Rasa</span>
                        <span>&bull;</span>
                        <span><i class="bi bi-calendar3"></i> {{$article->created_at->format('d M Y')}}</span>
                        <span>&bull;</span>
                        <span><i class="bi bi-clock"></i> 3 Menit Baca</span>
                    </div>

                    <!-- Featured Image -->
                    <div class="rounded-4 overflow-hidden shadow-sm mb-4">
                        <img src="{{ $article->thumbnail ? asset('storage/'.$article->thumbnail):'https://placehold.co/900x500?text=No+Image'}}" class="w-100 object-fit-cover" alt="Detail Promo">
                    </div>

                    <!-- Article Body -->
                    <div class="article-content lead text-dark" style="line-height: 1.8; font-size: 1.05rem;">
                        {!! nl2br(e($article->content)) !!}
                    </div>

                    <!-- Share Buttons -->
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-4 bg-light rounded-4 my-5 border">
                        <span class="fw-bold"><i class="bi bi-share-fill text-success me-2"></i> Bagikan Info Promo Ini:</span>
                        <div class="d-flex gap-2">
                            <a href="https://wa.me/?text=Ada%20promo%20diskon%2020%25%20di%20Dapur%20Rasa!%20Cek%20di%20sini:" target="_blank" class="btn btn-sm btn-success rounded-pill px-3">
                                <i class="bi bi-whatsapp"></i> WhatsApp
                            </a>
                            <a href="https://facebook.com" target="_blank" class="btn btn-sm btn-primary rounded-pill px-3">
                                <i class="bi bi-facebook"></i> Facebook
                            </a>
                        </div>
                    </div>

                    <!-- CTA Order -->
                    <div class="text-center p-5 bg-success text-white rounded-4 shadow">
                        <h3 class="fw-bold mb-2">Ingin Klaim Promo Ini Sekarang?</h3>
                        <p class="mb-4 text-white-50">Langsung chat admin WhatsApp kami dan sebutkan kode promo <strong>GAJIANKENYANG</strong>.</p>
                        <a href="https://wa.me/6281234567890?text=Halo%20Admin,%20saya%20mau%20klaim%20promo%20*GAJIANKENYANG*." target="_blank" class="btn btn-light text-success btn-lg rounded-pill px-5 fw-bold">
                            <i class="bi bi-whatsapp me-1"></i> Chat Admin Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </article>

</x-public>

