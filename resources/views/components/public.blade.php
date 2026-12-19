<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> {{ $title ? $title . ' - ' . $setting->shop_name : $setting->tagline??'cita rasa kuliner autentik nuasantara' }}</title>
    <meta name="description" content="{{ $setting->description ?? 'Nikmati aneka hidangan lezat khas UMKM dengan bahan segar berkualitas, resep turun temurun, halal, dan harga terjangkau. Pesan mudah via WhatsApp.' }}">

    <!-- CSS Layout Public -->
    @include('layouts_public.css')
    @stack('styles')
</head>
<body>

    <!-- Preloader -->
    <div id="preloader" aria-hidden="true">
        <div class="preload-ring"><i class="bi bi-cup-hot-fill preload-heart text-success"></i></div>
        <div class="preload-text">MENYIAPKAN RASA TERBAIK&hellip;</div>
    </div>

    <!-- Header Navbar -->
    @include('layouts_public.navbar')

    <!-- Flash Message Alert -->
    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show rounded-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main>
        {{ $slot }}
    </main>

    <!-- Floating WhatsApp Action Button -->
    <a href="https://wa.me/{{$setting->whatsapp_number}}?text=Halo%20Admin%20 {{ urlencode($setting->shop_name) }},%20saya%20mau%20pesan%20menu%20makanan." target="_blank" class="btn-whatsapp-float" title="Pesan langsung lewat WhatsApp">
        <i class="bi bi-whatsapp fs-5"></i>
        <span>Pesan via WhatsApp</span>
    </a>

    <!-- Footer -->
    @include('layouts_public.footer')

    <!-- Scroll to Top Button -->
    <div id="scrollTop" role="button" aria-label="Scroll to top" tabindex="0">
        <svg viewBox="0 0 52 52"><circle cx="26" cy="26" r="23"></circle><circle class="progress" cx="26" cy="26" r="23"></circle></svg>
        <i class="bi bi-arrow-up"></i>
    </div>

    <!-- Scripts Layout Public -->
    @include('layouts_public.js')
    @stack('scripts')
</body>
</html>
