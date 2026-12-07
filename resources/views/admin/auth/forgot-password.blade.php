<!DOCTYPE html>
<html lang="id">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Lupa Password Admin — CMS UMKM</title>
  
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
              <h4 class="font-weight-bold">Reset Password Admin</h4>
              <h6 class="font-weight-light text-muted mb-4">Masukkan email administrator untuk menerima link pemulihan kata sandi.</h6>
              
              <form class="pt-3" action="#" method="POST">
                <div class="form-group">
                  <label class="font-weight-bold small">Alamat Email Administrator</label>
                  <input type="email" class="form-control form-control-lg" placeholder="admin@dapurrasa.id" required>
                </div>
                <div class="mt-4">
                  <button type="button" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn" onclick="alert('Link reset password siap diproses oleh backend Anda!')">
                    <i class="ti-email mr-1"></i> KIRIM LINK PEMULIHAN
                  </button>
                </div>
                <div class="text-center mt-4 font-weight-light">
                  <a href="{{ route('admin.login') }}" class="text-primary font-weight-bold">
                    <i class="ti-arrow-left mr-1"></i> Kembali ke Halaman Login Admin
                  </a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  @include('layouts_admin.js')
</body>
</html>

