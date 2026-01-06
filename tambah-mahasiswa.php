<?php
session_start();

  $title = 'Tambah Mahasiswa';
include 'layout/header.php';

if (isset($_POST['tambah'])) {

    if (create_mahasiswa($_POST) > 0) {
        echo "<script>alert('Data berhasil ditambahkan!'); document.location.href='mahasiswa.php';</script>";
    } else {
        echo "<script>alert('Data gagal ditambahkan!'); document.location.href='mahasiswa.php';</script>";
    }
}

?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0">Mahasiswa</h1>
    <hr>
    <form action="" method="post" enctype="multipart/form-data">

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Mahasiswa</label>
            <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Mahasiswa..." required>
        </div>

        <div class="mb-3 col-6">
            <label for="prodi" class="form-label">Program Studi</label>
            <select name="prodi" id="prodi" class="form-control" required>
            <option value="">-- pilih prodi --</option>
            <option value="Teknik Informatika">Teknik Informatika</option>
            <option value="Teknik Informatika">Teknik Mesin</option>
            <option value="Teknik Informatika">Teknik Listrik</option>
            </select>
        </div>

        
        <div class="mb-3 col-6">
            <label for="jk" class="form-label">Jenis Kelamin</label>
            <select name="jk" id="jk" class="form-control" required>
            <option value="">-- pilih jenis kelamin --</option>
            <option value="laki-laki">Laki-Laki</option>
            <option value="perempuan">Perempuan</option>
            </select>
        </div>

        
        <div class="mb-3">
            <label for="telepon" class="form-label">Telepon</label>
            <input type="number" class="form-control" id="telepon" name="telepon" placeholder="Telepon ..." required>
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea name="alamat" id="alamat"></textarea>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Email..." required>
        </div>

        <div class="mb-3">
            <label for="foto" class="form-label">Foto</label>
            <input type="file" class="form-control" id="foto" name="foto" placeholder="Foto mahasiswa..." 
        onchange="previewImg()">
        <img src="assets/img/<?= $mahasiswa['foto']; ?>" alt="" class="img-thumnbnail img-preview mt-2" width="100px">
        
        </div>

        <button type="submit" name="tambah" class="btn btn-primary" style="float: right;"> <i class="fas fa-plus"></i>Tambah</button>
    </form>
</div>
</div>
</div>
</div>

<!-- preview image -->
<script>
function previewImg() {
        const foto = document.querySelector("#foto");
        const imgPreview = document.querySelector(".img-preview");

        const fileFoto = new FileReader();
        fileFoto.readAsDataURL(foto.files[0]);

        fileFoto.onload = function(e) {
            imgPreview.src = e.target.result;
        }
    }
</script>


<?php include 'layout/footer.php'; ?>

