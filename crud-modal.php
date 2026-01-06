<?php
session_start();

// cek login
if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('Login Dulu!!!');
            document.location.href = 'login.php';
          </script>";
    exit;
}

$title = 'Daftar Akun';
include 'layout/header.php';

// ambil data
$data_akun = select("SELECT * FROM akun");

$id_akun = $_SESSION['id_akun'] ?? 0;
$data_bylogin = select("SELECT * FROM akun WHERE id_akun = $id_akun");

// tambah akun
if (isset($_POST['tambah'])) {
    if (create_akun($_POST) > 0) {
        echo "<script>
                alert('Data akun berhasil ditambahkan');
                document.location.href = 'crud-modal.php';
              </script>";
    } else {
        echo "<script>
                alert('Data akun gagal ditambahkan');
                document.location.href = 'crud-modal.php';
              </script>";
    }
}

// ubah akun
if (isset($_POST['ubah'])) {
    if (update_akun($_POST) > 0) {
        echo "<script>
                alert('Data akun berhasil diubah');
                document.location.href = 'crud-modal.php';
              </script>";
    } else {
        echo "<script>
                alert('Data akun gagal diubah');
                document.location.href = 'crud-modal.php';
              </script>";
    }
}
?>


<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Akun</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v3</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>



    <?php if ($_SESSION['level'] == 1): ?>
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                
              </div>
              <!-- /.card-header -->
              <div class="card-body">
             <button type="button"
        class="btn btn-primary mb-3"
        data-toggle="modal"
        data-target="#modalTambah">Tambah</button>
    <thead>
    <?php endif; ?>

    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Email</th>
                <th>Password</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>

        <?php
        $no = 1;
        $data_tampil = ($_SESSION['level'] == 1) ? $data_akun : $data_bylogin;
        ?>

        <?php foreach ($data_tampil as $akun): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $akun['nama']; ?></td>
                <td><?= $akun['username']; ?></td>
                <td><?= $akun['email']; ?></td>
                <td>Password Ter-enkripsi</td>
                <td class="text-center">
                    <button class="btn btn-success btn-sm mb-1"
                        data-bs-toggle="modal"
                        data-bs-target="#modalUbah<?= $akun['id_akun']; ?>">
                        Ubah
                    </button>

                    <?php if ($_SESSION['level'] == 1): ?>
                        <button class="btn btn-danger btn-sm mb-1"
                            data-bs-toggle="modal"
                            data-bs-target="#modalHapus<?= $akun['id_akun']; ?>">
                            Hapus
                        </button>
                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
      </div>
    </section>
  </div>
  <!-- /.content-wrapper -->

  <!-- ===================================================== -->
<!--                  MODAL TAMBAH AKUN                    -->
<!-- ===================================================== -->
<div class="modal fade" id="modaltambah" tabindex="-1" aria-labelledby="labelTambah" aria-hidden="true">

  <?php include 'layout/footer.php'; ?>