<?php

$title = "Daftar Akun";

include 'layout/header.php';
$data_akun = select("SELECT * FROM akun");

// Jika tombol tambah ditekan
if (isset($_POST['tambah'])) {
    if (create_akun($_POST) > 0) {
        echo "<script>alert('Data berhasil ditambahkan!'); document.location.href='crud-modal.php';</script>";
    } else {
        echo "<script>alert('Data gagal ditambahkan!'); document.location.href='crud-modal.php';</script>";
    }
}
?>

<div class="container mt-5">
    <h1>Data Akun</h1>
    <hr>

    <!-- Tombol Modal Tambah -->
    <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modaltambah">
        Tambah
    </button>

    <!-- Tabel -->
    <table class="table table-bordered table-striped mt-3" id="table">
        <thead>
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
            <?php $no = 1; ?>
            <?php foreach ($data_akun as $akun) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $akun['nama']; ?></td>
                    <td><?= $akun['username']; ?></td>
                    <td><?= $akun['email']; ?></td>
                    <td>Password terenkripsi</td>
                    <td class="text-center">
                       <!-- Tombol edit membuka modal dengan ID unik -->
                        <button class="btn btn-primary btn-sm mb-1" 
                                data-bs-toggle="modal" 
                                data-bs-target="#modaledit<?= $akun['id_akun']; ?>">
                            Edit
                        </button>

                        <!-- Tombol hapus membuka modal dengan ID unik -->
                        <button class="btn btn-danger btn-sm mb-1" 
                                data-bs-toggle="modal" 
                                data-bs-target="#modalhapus<?= $akun['id_akun']; ?>">
                            Hapus
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>


<!-- ===================================================== -->
<!--                  MODAL TAMBAH AKUN                    -->
<!-- ===================================================== -->
<div class="modal fade" id="modaltambah" tabindex="-1" aria-labelledby="labelTambah" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="labelTambah">Tambah Akun</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="" method="post">
                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required minlength="6">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Level</label>
                        <select name="level" class="form-control" required>
                            <option value="">-- Pilih Level --</option>
                            <option value="1">Admin</option>
                            <option value="2">Operator</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                    <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
                </div>
            </form>

        </div>
    </div>
</div>


<!-- ===================================================== -->
<!--                  MODAL HAPUS PER AKUN                 -->
<!-- ===================================================== -->
<?php foreach ($data_akun as $akun) : ?>
<div class="modal fade" id="modalhapus<?= $akun['id_akun']; ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Hapus Akun</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p>Yakin ingin menghapus akun <strong><?= $akun['nama']; ?></strong> ?</p>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <a href="hapus-akun.php?id_akun=<?= $akun['id_akun']; ?>" 
                   class="btn btn-danger"
                   onclick="return confirm('Yakin ingin menghapus data ini?');">
                   Hapus
                </a>
            </div>

        </div>
    </div>
</div>
<?php endforeach; ?>


<?php include 'layout/footer.php'; ?>
