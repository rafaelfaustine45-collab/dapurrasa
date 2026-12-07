    <!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Nunito+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Bootstrap 5 CSS -->
<link href="{{ asset('assets_user/assets/bootstrap.min.css') }}" rel="stylesheet">
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<!-- AOS Animation -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<!-- Template Style -->
<link href="{{ asset('assets_user/assets/style.css') }}" rel="stylesheet" />
<link rel="icon" type="image/png" href="{{ asset('assets_user/assets/hand-heart.png') }}">

<!-- Custom UMKM Styling -->
<style>
    .btn-whatsapp-float {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background-color: #25d366;
        color: white !important;
        border-radius: 50px;
        padding: 12px 22px;
        font-size: 15px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 10px 25px rgba(37, 211, 102, 0.4);
        z-index: 999;
        transition: all 0.3s ease;
        text-decoration: none;
    }
    .btn-whatsapp-float:hover {
        transform: translateY(-4px) scale(1.02);
        box-shadow: 0 15px 30px rgba(37, 211, 102, 0.6);
        color: white;
    }
    .status-badge-open {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #dcfce7;
        color: #15803d;
        font-weight: 700;
        font-size: 0.8rem;
        padding: 4px 12px;
        border-radius: 999px;
    }
    .status-pulse {
        width: 8px;
        height: 8px;
        background: #22c55e;
        border-radius: 50%;
        animation: pulse-ring 1.8s infinite;
    }
    @keyframes pulse-ring {
        0% { transform: scale(0.9); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(34, 197, 94, 0); }
        100% { transform: scale(0.9); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
    }
    .menu-card-hover {
        transition: all 0.35s cubic-bezier(0.165, 0.84, 0.44, 1);
        border: 1px solid #eef2f6;
        border-radius: 20px;
        background: #ffffff;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .menu-card-hover:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px -15px rgba(22, 163, 74, 0.18);
        border-color: #bbf7d0;
    }
    .menu-img-wrapper {
        position: relative;
        height: 220px;
        overflow: hidden;
        border-top-left-radius: 20px;
        border-top-right-radius: 20px;
    }
    .menu-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }
    .menu-card-hover:hover .menu-img-wrapper img {
        transform: scale(1.08);
    }
</style>

