<?php
session_start();

// membatasi halaman sebelum login
if (!isset($_SESSION['login'])){
    echo "<script>
    alert('Login dulu');
    document.location.href = 'login.php';
    </script>";
    exit;
}

include 'config/app.php';

// menerima barang yang dipilih pengguna
$id_barang = (int)$_GET['id_barang'];

if (delete_barang($id_barang) > 0) {
    echo "<script>
            alert('data barang berhasil di HUPUS');
            document.location.href = 'index.php';
            </script>";
    } else {
        echo "<script>
            alert('data barang gagal di HUPUS');
            document.location.href = 'index.php';
            </script>";
 }