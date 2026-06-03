<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>APPM | Login Admin & Petugas</title>

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="../AdminLTE-3.2.0/plugins/fontawesome-free/css/all.min.css">

  <!-- iCheck Bootstrap -->
  <link rel="stylesheet" href="../AdminLTE-3.2.0/plugins/icheck-bootstrap/icheck-bootstrap.min.css">

  <!-- AdminLTE -->
  <link rel="stylesheet" href="../AdminLTE-3.2.0/dist/css/adminlte.min.css">
</head>

<body class="hold-transition login-page">

<div class="login-box">

  <div class="card card-outline card-primary">

    <div class="card-header text-center">
      <h3><b>LOGIN ADMIN & PETUGAS</b></h3>
      <p class="mb-0">Pelaporan Pengaduan Masyarakat</p>
    </div>

    <div class="card-body">

      <p class="login-box-msg">
        Silakan login untuk melanjutkan
      </p>

      <form action="proses_login.php" method="POST">

        <!-- Username -->
        <div class="input-group mb-3">
          <input
            type="text"
            name="username"
            class="form-control"
            placeholder="Username"
            required
          >

          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>

        <!-- Password -->
        <div class="input-group mb-3">
          <input
            type="password"
            name="password"
            class="form-control"
            placeholder="Password"
            required
          >

          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>

        <!-- Tombol Login -->
        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-primary btn-block">
              Sign In
            </button>
          </div>
        </div>

      </form>

      <hr>

      <div class="text-center">
        <p class="mb-1">
          Kembali ke halaman login masyarakat?
        </p>
        <a href="../index.php">
          Klik Disini
        </a>
      </div>

    </div>

  </div>

</div>

<!-- jQuery -->
<script src="../AdminLTE-3.2.0/plugins/jquery/jquery.min.js"></script>

<!-- Bootstrap -->
<script src="../AdminLTE-3.2.0/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- AdminLTE -->
<script src="../AdminLTE-3.2.0/dist/js/adminlte.min.js"></script>

</body>
</html>