<?php

session_start();

include 'config/app.php';

//check apakah tombol login ditekan
if (isset($_POST['login'])) {
  $username = mysqli_real_escape_string($db, $_POST['username']);
  $password = mysqli_real_escape_string($db, $_POST['password']);


  // secret key
  $secret_key = "6LfdIjMsAAAAAMV8omiRgUifVzjcjXNJK91RHDG7";

  $verifikasi = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret=' . $secret_key . '&response=' .
    $_POST['g-recaptcha-response']);

    $response = json_decode($verifikasi);
  
    if($response->success){

    //check username
  $result = mysqli_query($db, "SELECT * FROM akun WHERE username = '$username'");

  //jika ada usernya
  if (mysqli_num_rows($result) == 1) {
    //check passwordnya
    $hasil = mysqli_fetch_assoc($result);

    if (password_verify($password, $hasil['password'])) {
      //set session
      $_SESSION['login']      = true;
      $_SESSION['id_akun']      = $hasil['id_akun'];
      $_SESSION['nama']      = $hasil['nama'];
      $_SESSION['username']      = $hasil['username'];
      $_SESSION['email']      = $hasil['email'];
      $_SESSION['level']      = $hasil['level'];


      //jika login benar arahkan ke file index.php
      header("location: index.php");
      exit;
    }
  } else {

    //jika tidak ada usernya/login salah
    $error = true;
  }
} else {
  // jika recaptcha tidak valid 
  $errorRecaptcha = true;
}

}


?>


<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">
  <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
  <meta name="generator" content="Hugo 0.104.2">
  <title>LOOGGINN!!!</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
    rel="stylesheet">

  <style>
    /* Tambahan untuk memusatkan form */
    body {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
  </style>

  <link href="assets/css/signin.css" rel="stylesheet">
</head>

<body class="hold-transition login-page">
  <div class="login-box">
    <div class="login-logo">
      <div class="text-center">
      <img class="mb-4" src="assets/img/bootstrap-logo.svg" alt="" width="72" height="57">
      <a href="#"><b>Admin</b>LTE</a>
    </div>
    </div>

    <!-- /.login-logo -->
    <div class="card">
      <div class="card-body login-card-body">
        <p class="login-box-msg">Masukan username dan password</p>

        <?php if (isset($error)): ?>
          <div class="alert alert-danger text-center">
            <b>Username/Password SALAH!!!</b>
          </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
          <div class="alert alert-danger text-center">
            <b>Recaptcha Tidak Valid!!!</b>
          </div>
        <?php endif; ?>

        <form action="" method="POST">
          <div class="input-group mb-3">
            <input type="text" class="form-control" name="username" placeholder="Username..." required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-user"></span>
              </div>
            </div>
          </div>

          <div class="input-group mb-3">
            <input type="password" class="form-control" name="password" placeholder="Password..." required>
            <div class="input-group-append">
              <div class="input-group-text" style="height: 100%;">
                <span class="fas fa-lock"></span>
              </div>
            </div>
          </div>

          <div class="mb-3 d-flex justify-content-center">
            <div class="g-recaptcha" data-sitekey="6LfdIjMsAAAAAGD1VQa99-GW-kBd9JNfM_A3AIUd"></div>
          </div>

          <div class="row">
            <div class="col-12">
              <button type="submit" name="login" class="btn btn-primary btn-block w-100">Masuk</button>
            </div>
          </div>
        </form>

        <hr>
        <p class="mb-0 text-center small text-muted">
          Developer &copy; <a href="https://mubatekno.com" class="text-decoration-none">Muba Teknologi</a> <?= date('Y') ?>
        </p>
      </div>
    </div>
  </div>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</body>

</html>