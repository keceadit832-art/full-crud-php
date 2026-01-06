<?php
session_start();

// cek login
if (!isset($_SESSION["login"])) {
    echo "<script>
        alert('Login dulu');
        document.location.href = 'login.php';
    </script>";
    exit;
}

// cek hak akses
if ($_SESSION["level"] != 1 && $_SESSION["level"] != 3) {
    echo "<script>
        alert('Anda tidak punya hak akses');
        document.location.href = 'crud-modal.php';
    </script>";
    exit;
}

require __DIR__ . '/vendor/autoload.php';
require 'config/app.php';

use Spipu\Html2Pdf\Html2Pdf;

// ambil data
$data_mahasiswa = select("SELECT * FROM mahasiswa");

// WAJIB inisialisasi
$content = '';

$content .= '
<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }
    th, td {
        padding: 5px;
        text-align: center;
    }
    .gambar {
        width: 50px;
    }
</style>

<page>
<h3 style="text-align:center;">Laporan Data Mahasiswa</h3>

<table border="1">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Prodi</th>
        <th>Jenis Kelamin</th>
        <th>Telepon</th>
        <th>Email</th>
        <th>Foto</th>
    </tr>
';

$no = 1;
foreach ($data_mahasiswa as $mahasiswa) {

    // path absolut untuk Html2Pdf
    $fotoPath = __DIR__ . '/assets/img/' . $mahasiswa['foto'];

    $content .= '
    <tr>
        <td>'.$no++.'</td>
        <td>'.$mahasiswa['nama'].'</td>
        <td>'.$mahasiswa['prodi'].'</td>
        <td>'.$mahasiswa['jk'].'</td>
        <td>'.$mahasiswa['telepon'].'</td>
        <td>'.$mahasiswa['email'].'</td>
        <td>';
        
    // CEK FOTO ADA ATAU TIDAK
    if (!empty($mahasiswa['foto']) && file_exists($fotoPath)) {
        $content .= '<img src="'.$fotoPath.'" class="gambar">';
    } else {
        $content .= '-';
    }

    $content .= '
        </td>
    </tr>
    ';
}


$content .= '
</table>
</page>
';

// generate PDF
ob_start();
$html2pdf = new Html2Pdf('P', 'A4', 'en');
$html2pdf->writeHTML($content);
$html2pdf->output('laporan-mahasiswa.pdf');
