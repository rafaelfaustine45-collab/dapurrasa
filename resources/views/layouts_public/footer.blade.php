<footer class="footer-hw mt-5 pt-5">
    <div class="container">
        <div class="row g-4 justify-content-between">
            <div class="col-lg-4">
                <a class="hw-logo d-flex align-items-center gap-2 mb-3 text-decoration-none" href="{{ route('public.home') }}">
                    @if($setting->logo)
                    <img src="{{ asset('storage/'.$setting->logo) }}" alt="{{ $setting->logo }}" class="rounded d-block" style="width:50px; height:50px; object-fit:cover">
                    @else
                    <span class="hw-logo-mark"><i class="bi bi-fire"></i></span>
                    @endif
                    <span class="fw-bold fs-4 text-white">{{$setting->shop_name}}</span>
                </a>
                <p class="text-white">
                    {{ $setting->description??'Dapur Rasa adalah usaha kuliner UMKM lokal yang menyajikan ragam masakan lezat, higienis, dan dibuat dari bumbu rempah asli pilihan keluarga. Melayani pesanan harian, makan di tempat, serta katering acara.' }}
                </p>
                <div class="d-flex gap-3 mt-3">
                    <a href="{{ $setting->instagram_url }}" target="_blank" class="text-white fs-5" title="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="{{ $setting->tiktok_url }}" target="_blank" class="text-white fs-5" title="TikTok"><i class="bi bi-tiktok"></i></a>
                    <a href="{{ $setting->facebook_url }}" target="_blank" class="text-white fs-5" title="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="https://wa.me/{{ $setting->whatsapp_number }}" target="_blank" class="text-success fs-5" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <h6>Navigasi Cepat</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a class="footer-link text-grey" href="{{ route('public.home') }}"><i class="bi bi-chevron-right small"></i> Beranda</a></li>
                    <li class="mb-2"><a class="footer-link text-grey" href="{{ route('public.menu.index') }}"><i class="bi bi-chevron-right small"></i> Daftar Menu</a></li>
                    <li class="mb-2"><a class="footer-link text-grey" href="{{ route('public.gallery.index') }}"><i class="bi bi-chevron-right small"></i> Galeri Foto</a></li>
                    <li class="mb-2"><a class="footer-link text-grey" href="{{ route('public.articles.index') }}"><i class="bi bi-chevron-right small"></i> Promo & Artikel</a></li>
                    <li class="mb-2"><a class="footer-link text-grey" href="{{ route('public.faq.index') }}"><i class="bi bi-chevron-right small"></i> Tanya Jawab</a></li>
                    <li class="mb-2"><a class="footer-link text-grey" href="{{ route('public.login') }}"><i class="bi bi-chevron-right small"></i> Login Member</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <h6>Jam Buka</h6>
                <ul class="list-unstyled text-muted small">
                    <li class="mb-2 text-white"><strong>Senin - Jumat:</strong><br>{{$setting->hours_weekday??'09.00 - 21.30 WIB'}}</li>
                    <li class="mb-2 text-white"><strong>Sabtu - Minggu:</strong><br>{{$setting->hours_weekend?? '08.30 - 22.00 WIB'}}</li>
                    <li class="mb-2">
                        @if($setting->is_open)
                        <span class=" badge bg-success text-white">Buka</span>
                        @else
                        <span class=" badge bg-secondary text-white">Tutup</span>
                        @endif
                    </li>
                </ul>
            </div>

            <div class="col-md-6 col-lg-3">
                <h6>Hubungi Kami</h6>
                <div class="footer-contact-item mb-2 text-muted small d-flex gap-2">
                    <i class="bi bi-geo-alt-fill text-success"></i>
                    <span>{{$setting->address}}</span>
                </div>
                <div class="footer-contact-item mb-2 text-muted small d-flex gap-2">
                    <i class="bi bi-whatsapp text-success"></i>
                    <span>{{$setting->whatsapp_number}}</span>
                </div>
                <div class="footer-contact-item mb-3 text-muted small d-flex gap-2">
                    <i class="bi bi-envelope-fill text-success"></i>
                    <span>{{$setting->email}}</span>
                </div>
                <a href="{{ route('admin.login') }}" class="btn btn-sm btn-outline-secondary text-blue" style="font-size: 0.75rem;">
                    <i class="bi bi-lock-fill"></i> Panel Admin CMS
                </a>
            </div>
        </div>

        <div class="footer-divider my-4"></div>

        <div class="footer-bottom d-flex flex-wrap justify-content-between align-items-center gap-3 pb-4">
            <div class="text-white">
                &copy; {{ date('Y') }} {{$setting->shop_name}}. Hak Cipta Dilindungi. Dibuat dengan bangga untuk memajukan UMKM Indonesia.
            </div>
            <div class="text-white">
                <span><i class="bi bi-shield-check text-success"></i> 100% Halal</span>
                <span><i class="bi bi-award text-warning"></i> Bahan Alami Segar</span>
                <span><i class="bi bi-patch-check text-primary"></i> Higienis</span>
            </div>
        </div>
    </div>
</footer>

