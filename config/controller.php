<?php

// ====================================================
// SELECT DATA
// ====================================================
function select($query)
{
    global $db;

    $result = mysqli_query($db, $query);
    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}



// ====================================================
// CRUD BARANG
// ====================================================
function create_barang($post)
{
    global $db;

    $nama    = $post['nama'];
    $jumlah  = $post['jumlah'];
    $harga   = $post['harga'];
    $barcode  = rand(100000, 999999);

    $query = "INSERT INTO barang VALUES (null, '$nama', '$jumlah', '$harga', '$barcode', CURRENT_TIMESTAMP())";
    mysqli_query($db, $query);
    return mysqli_affected_rows($db);
}

function update_barang($post)
{
    global $db;

    $id      = $post['id_barang'];
    $nama    = $post['nama'];
    $jumlah  = $post['jumlah'];
    $harga   = $post['harga'];

    $query = "UPDATE barang SET 
                nama='$nama',
                jumlah='$jumlah',
                harga='$harga'
              WHERE id_barang=$id";

    mysqli_query($db, $query);
    return mysqli_affected_rows($db);
}

function delete_barang($id_barang)
{
    global $db;

    mysqli_query($db, "DELETE FROM barang WHERE id_barang = $id_barang");
    return mysqli_affected_rows($db);
}



// ====================================================
// UPLOAD FOTO
// ====================================================
function upload_file()
{
    $namaFile   = $_FILES['foto']['name'];
    $ukuranFile = $_FILES['foto']['size'];
    $error      = $_FILES['foto']['error'];
    $tmpName    = $_FILES['foto']['tmp_name'];

    if ($error === 4) {
        echo "<script>alert('Pilih foto terlebih dahulu!');</script>";
        return false;
    }

    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensiFile  = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if (!in_array($ekstensiFile, $ekstensiValid)) {
        echo "<script>alert('Format foto tidak valid!');</script>";
        return false;
    }

    if ($ukuranFile > 2048000) {
        echo "<script>alert('Ukuran foto maksimal 2MB!');</script>";
        return false;
    }

    $namaBaru = uniqid() . '.' . $ekstensiFile;
    move_uploaded_file($tmpName, 'assets/img/' . $namaBaru);

    return $namaBaru;
}



// ====================================================
// CRUD MAHASISWA
// ====================================================
function create_mahasiswa($post)
{
    global $db;

    $nama     = strip_tags($post['nama']);
    $prodi    = strip_tags($post['prodi']);
    $jk       = strip_tags($post['jk']);
    $telepon  = strip_tags($post['telepon']);
    $alamat   = $post['alamat'];
    $email    = strip_tags($post['email']);

    $foto = upload_file();
    if (!$foto) return false;

    $query = "INSERT INTO mahasiswa VALUES 
              (null, '$nama', '$prodi', '$jk', '$telepon', '$alamat', '$email', '$foto')";

    mysqli_query($db, $query);
    return mysqli_affected_rows($db);
}



function update_mahasiswa($post)
{
    global $db;

    $id         = $post['id_mahasiswa'];
    $nama       = $post['nama'];
    $prodi      = $post['prodi'];
    $jk         = $post['jk'];
    $telepon    = $post['telepon'];
    $alamat     = $post['alamat'];
    $email      = $post['email'];
    $fotoLama   = $post['fotolama'];

    // cek upload foto baru
    if ($_FILES['foto']['error'] == 4) {
        $foto = $fotoLama;
    } else {
        $foto = upload_file();
        if (!$foto) return false;
        unlink("assets/img/" . $fotoLama);
    }

    $query = "UPDATE mahasiswa SET 
                nama='$nama',
                prodi='$prodi',
                jk='$jk',
                telepon='$telepon',
                alamat='$alamat',
                email='$email',
                foto='$foto'
              WHERE id_mahasiswa = $id";

    mysqli_query($db, $query);
    return mysqli_affected_rows($db);
}



function delete_mahasiswa($id)
{
    global $db;

    // ambil data untuk hapus foto
    $data = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id")[0];
    unlink("assets/img/" . $data['foto']);

    mysqli_query($db, "DELETE FROM mahasiswa WHERE id_mahasiswa = $id");
    return mysqli_affected_rows($db);
}



// ====================================================
// CRUD AKUN
// ====================================================
function create_akun($post)
{
    global $db;

    $nama = strip_tags($post['nama']);
    $username = strip_tags($post['username']);
    $email = strip_tags($post['email']);
    $password = strip_tags($post['password']);
    $level = strip_tags($post['level']);

    // enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);

    // query tambah data 
    $query = "INSERT INTO akun VALUES(null, '$nama', '$username', '$email', '$password', '$level')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}




function update_akun($post)
{
    global $db;

    $id         = $post['id_akun'];
    $nama       = $post['nama'];
    $username   = $post['username'];
    $email      = $post['email'];
    $level      = $post['level'];

    // jika password tidak diubah
    if ($post['password'] == "") {
        $query = "UPDATE akun SET 
                    nama='$nama',
                    username='$username',
                    email='$email',
                    level='$level'
                  WHERE id_akun = $id";
    } else {
        $password   = password_hash($post['password'], PASSWORD_DEFAULT);
        $query = "UPDATE akun SET 
                    nama='$nama',
                    username='$username',
                    email='$email',
                    password='$password',
                    level='$level'
                  WHERE id_akun = $id";
    }

    mysqli_query($db, $query);
    return mysqli_affected_rows($db);
}



// fungsi menghapus data akun
function delete_akun($id_akun)
{
    global $db;

    $id_akun = (int)$id_akun;

    $query = "DELETE FROM akun WHERE id_akun = $id_akun";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

?>
