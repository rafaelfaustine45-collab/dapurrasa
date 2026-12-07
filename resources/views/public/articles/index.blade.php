<x-public title="Promo & Artikel Kuliner">

    <header class="py-5 bg-light border-bottom">
        <div class="container py-4 text-center">
            <span class="eyebrow text-success fw-bold"><i class="bi bi-journal-richtext"></i> Kabar Rasa</span>
            <h1 class="display-5 fw-bold mt-2">Promo, Cerita & Tips Kuliner</h1>
            <p class="text-muted mx-auto" style="max-width: 650px;">
                Dapatkan info penawaran diskon spesial, cerita seputar bahan rempah nusantara, dan tips memasak lezat
                langsung dari dapur kami.
            </p>
        </div>
    </header>

    <div class="container py-5">
        <div class="row g-4">
            <!-- Article -->
            @forelse($articles as $article)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 rounded-4 overflow-hidden shadow-sm h-100">
                    <img src="{{ $article->thumbnail ? asset('storage/'.$article->thumbnail):'https://placehold.co/600x380?text=No+Image'}}" class="card-img-top" style="height: 220px; object-fit: cover;"
                        alt="Promo Gajian">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="text-muted small mb-2"><i class="bi bi-calendar3"></i>
                            {{ $article->created_at->format('d m y') }} &bull; <span
                                class="badge bg-success">{{$article->category}}</span></div>
                        <h5 class="fw-bold mb-2">{{ $article->title }}</h5>
                        <p class="text-muted small flex-grow-1">{{ Str::limit($article->content,100) }}</p>
                        <a href="{{ route('public.articles.show', $article->slug) }}"
                            class="text-success fw-bold text-decoration-none mt-auto">Baca Lebih Lanjut <i
                            class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            @empty
            <div class = "col-12 text-center py-5">
                <p class = "text-muted"> Belum ada artikel atau promo saat ini</p>
            </div>
            @endforelse
        </div>
    </div>

</x-public>
