<?php

use App\RCore\Setting;
use App\RCore\Bridge;

$url = Setting::instance()->get_lokasi_tmp();

function home()
{
  return base_url("admin/home");
}

function logout()
{
  return base_url("admin/logout");
}

function tabelnomin()
{
  return "hello";
}

$avatar = Setting::instance()->get_avatar();
$siapa = Setting::instance()->siapa;
$copyright = Setting::instance()->copyright;
$judul = Setting::instance()->judul();

?>
<!DOCTYPE html>

<head>

  <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://unpkg.com/bs-brain@2.0.4/components/logins/login-5/assets/css/login-5.css">
  <link href="<?php echo $url; ?>css/scss/style.css" rel="stylesheet" type="text/css">
  <link href="<?php echo $url; ?>css/font-awesome.min.css" rel="stylesheet" type="text/css">
  <link href="<?php echo $url; ?>lib/waves/waves.css" rel="stylesheet" type="text/css">
  <style>

  </style>

</head>

<body>

  <!-- Login 5 - Bootstrap Brain Component -->
  <div class="pt-5 bg-secondary bg-opacity-25" style="height:100vh;">
    <div class="container">
      <div class="card border-light-subtle shadow-sm bg-light">
        <div class="row g-0">

          <div class="col-12 col-md-6 text-bg-success">
            <div class="d-flex align-items-center justify-content-center h-100">
              <div class="col-10 col-xl-8 py-3">
                <h2>Yayasan Aulia Rahma </h2>
                <span class="mb-2">Sistem Informasi Klinik Kesehatan Mental </span>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-6 bg-light p-3 p-md-0">
            <div class="card-body p-3 p-md-4 p-xl-4">
              <div class="row">
                <div class="col-12">
                  <div class="mb-4">
                    <h3>Login Petugas</h3>
                  </div>
                </div>
              </div>

              <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger" role="alert">
                  <?= session()->getFlashdata('error'); ?>
                </div>
              <?php endif; ?>

              <form action="" method="POST">
                <div class="row gy-3 gy-md-4 overflow-hidden">
                  <div class="col-12">
                    <label for="email" class="form-label">Username <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="username" id="username" placeholder="example" required>
                  </div>
                  <div class="col-12">
                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" name="password" id="password" placeholder="*****" required>
                  </div>
                  <div class="col-12 mt-5">
                    <div class="d-grid">
                      <button class="btn bsb-btn-xl bg-success text-light rounded-0" type="submit">Submit</button>
                    </div>
                  </div>
                </div>
              </form>
              <div class="row">
                <div class="col-12">
                  <hr class="mt-5 mb-4 border-secondary-subtle">
                  <div class="d-flex gap-2 gap-md-4 flex-column flex-md-row justify-content-md-end">
                    <a href="<?= ($_SERVER['HTTP_REFERER'] === base_url() . "/") ? "javascript:history.back()" : base_url() ?>" class="link-secondary text-decoration-none">Kembali</a>
                    <!-- <a href="#!" class="link-secondary text-decoration-none">Registrasi</a> -->
                  </div>
                </div>
              </div>

            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</body>

</html>