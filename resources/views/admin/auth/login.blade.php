<!DOCTYPE html>
<html lang="id">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Login Admin — CMS UMKM Dapur Rasa</title>
  
  @include('layouts_admin.css')
  <style>
      .auth-form-light {
          border-radius: 20px;
          box-shadow: 0 15px 35px rgba(0,0,0,0.08);
      }
      .brand-logo h3 {
          font-weight: 800;
          letter-spacing: -0.5px;
      }
  </style>
</head>

<body>
  <div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
      <div class="content-wrapper d-flex align-items-center auth px-0 bg-light">
        <div class="row w-100 mx-0">
          <div class="col-lg-4 mx-auto">
            <div class="auth-form-light text-left py-5 px-4 px-sm-5 bg-white">
              <div class="brand-logo text-center mb-4">
                <h3 class="text-primary"><i class="ti-cup mr-1"></i> Dapur Rasa</h3>
                <span class="text-muted small">Panel Administrasi & Pengelolaan UMKM</span>
              </div>
              <h4 class="font-weight-bold">Selamat Datang Kembali!</h4>
              <h6 class="font-weight-light text-muted mb-4">Silakan masuk untuk mengelola menu, pesanan, dan konten website.</h6>
              

              <form class="pt-3" action="{{ route('admin.login.post') }}" method="POST">
                @csrf

                @if($errors->any())
                <div class="alert alert-danger py-2 small mb-3">
                  {{$errors->first()}}
                 </div>
                @endif


                <div class="form-group">
                  <label class="font-weight-bold small">Alamat Email / Username</label>
                  <input type="email" class="form-control form-control-lg" placeholder="Masukan Email/Username anda" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="form-group">
                  <label class="font-weight-bold small">Kata Sandi</label>
                  <input type="password" class="form-control form-control-lg" placeholder="Masukan Kata Sandi anda" name="password" required>
                </div>

                <div class="my-2 d-flex justify-content-between align-items-center">
                  <div class="form-check">
                    <label class="form-check-label text-muted">
                      <input type="checkbox" name="remember"class="form-check-input" checked>
                      Ingat Saya bro
                    </label>
                  </div>
                  <a href="{{ url('/admin/forgot-password') }}" class="auth-link text-black small">Lupa password?</a>
                </div>

                <div class="mt-3">
                  <button type="submit" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">
                    <i class="ti-lock mr-1"></i> MASUK KE DASHBOARD
                  </button>
                </div>

                <div class="text-center mt-4 font-weight-light">
                  <a href="{{ url('/') }}" class="text-primary font-weight-bold">
                    <i class="ti-arrow-left mr-1"></i> Kembali ke Halaman Utama Website
                  </a>
                </div>
              </form>


            </div>
          </div>
        </div>
      </div>
      <!-- content-wrapper ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  
  @include('layouts_admin.js')
</body>
</html>

