<?php
session_start();

// membatasi halaman sebelum login
if (!isset($_SESSION["login"])) {
    echo "<script>
                alert('Login Dulu!!!');
                document.location.href = 'login.php';
              </script>";

    exit;
}

// membatasi halaman sesuai user login
if ($_SESSION['level'] != 1 and $_SESSION['level'] != 3) {
    echo "<script>
                alert('ANDA TIDAK MEMILIKI HAK AKSES!!!');
                document.location.href = 'crud-modal.php';
              </script>";

    exit;
}


$title = "Daftar Mahasiswa";

include 'layout/header.php';



// menampilkan data mahasiswa
$data_mahasiswa = select("SELECT * FROM mahasiswa ORDER BY id_mahasiswa DESC");

?>

<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Mahasiswa</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v2</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>

<!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">

<div class='container mt-5'>
    <h1>
        <i class="bi bi-list-ul"></i> Data Mahasiswa
    </h1>
    <hr>
    <a href="tambah-mahasiswa.php" class="btn btn-primary mb-1">
        <i class="bi bi-plus-circle"></i> Tambah
    </a>
    <a href="download-excel-mahasiswa.php" class="btn btn-success mb-1">
        <i class="fas fa-file-excel"></i>
        Download excel
    </a>
    <a href="download-pdf-mahasiswa.php" class="btn btn-danger mb-1">
        <i class="fas fa-file-pdf"></i> Download PDF
    </a>
    <table id="serverside" class="table table-bordered table-striped mt-3">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th>Jenis Kelamin</th>
                <th>Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            
        </tbody>
    </table>
</div>
</section>
</duv>
</div>

<?php include 'layout/footer.php'; ?>