<!DOCTYPE html>
<html lang="id">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>{{ $title ?? 'Admin CMS UMKM' }}</title>
  
  <!-- plugins:css -->
  @include('layouts_admin.css')
  @stack('styles')
</head>
<body>
  <div class="container-scroller">
    <!-- Navbar -->
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      @include('layouts_admin.navbar')
    </nav>
    
    <div class="container-fluid page-body-wrapper">
      <!-- Sidebar -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        @include('layouts_admin.sidebar')
      </nav>
      
      <!-- Main Panel -->
      <div class="main-panel">
        <div class="content-wrapper">
          {{-- Alert Flash Message Placeholder --}}
          @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <strong><i class="ti-check mr-1"></i> Berhasil!</strong> {{ session('success') }}
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif

          {{-- Konten Utama --}}
          {{ $slot }}
        </div>
        
        <!-- Footer -->
        <footer class="footer">
          @include('layouts_admin.footer')
        </footer>
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  
  @include('layouts_admin.js')
  @stack('scripts')
</body>
</html>
