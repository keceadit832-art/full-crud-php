<?php
session_start();

if (!isset($_SESSION["login"])) {
    echo "<script>
        alert('Login Dulu!!!');
        document.location.href = 'login.php';
    </script>";
    exit;
}

$title = 'Kirim Email';
include 'layout/header.php';

use PHPMailer\PHPMailer\PHPMailer;
//Load Composer's autoloader
require 'vendor/autoload.php';
$mail = new PHPMailer(true);
//server settings
$mail->SMTPDebug = 2;
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'tutormubatekno@gmail.com';
$mail->Password = 'hekuvjimgpsabydd';
$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
$mail->Port = 465;

if (isset($_POST['kirim'])){
    //Recipients
    $mail->setFrom('tutormubatekno@gmail.com', 'Tutorial Muba Teknologi');
    $mail->addAddress($_POST['email_penerima']);
    $mail->addReplyTo('tutormubatekno@gmail.com', 'Tutorial Muba Teknologi');

    $mail->Subject = $_POST['subject'];
    $mail->Subject = $_POST['pesan'];

    if ($mail->send()) {
    echo "<script>
            alert('Email berhasil ditambahkan');
             document.location.href = 'email.php';
           </script>";
 } else {
     echo "<script>
             alert('Email gagal ditambahkan');
             document.location.href = 'email.php';
           </script>";
 }
 exit();
 }
?>

<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        <i class="fas fa-envelope"></i> Kirim Email
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="index.php">Data Barang</a>
                        </li>
                        <li class="breadcrumb-item active">Kirim Email</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <form action="" method="post">

                <div class="mb-3">
                    <label for="email penerima" class="form-label">Email Penerima</label>
                    <input type="text" class="form-control" id="email_penerima"  name="email_penerima"
                        placeholder="Email penerima..." required>
                </div>

                <div class="mb-3">
                    <label for="subject" class="form-label">Subject</label>
                    <input type="number" class="form-control" id="subject" name="subject"
                        placeholder="Subject..." required>
                </div>

                <div class="mb-3">
                    <label for="pesan" class="form-label">Pesan</label>
                    <textarea name="pesan" id="pesan" cols="30"  rows="10"></textarea>
                </div>

                <button type="submit" name="tambah" class="btn btn-primary" style="float:right;
                ">Kirim</button>

            </form>
        </div>
    </section>
</div>

<?php include 'layout/footer.php'; ?>