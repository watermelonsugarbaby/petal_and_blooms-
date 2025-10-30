<?php
include 'konektor.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama     = $_POST['nama'];
    $userid   = $_POST['username'];
    $pass     = $_POST['pasword'];
    $konfpass = $_POST['konfpass'];
    $jenis    = $_POST['jenis_user'];
    $akses    = $_POST['hak_akses'];
    $alamat   = $_POST['alamat'];
    $telp     = $_POST['telp'];
    $aktiv    = $_POST['aktiv'];

    if ($pass != $konfpass) {
        $error = "Konfirmasi password tidak cocok!";
    } else {
        // 1. Hash Password
        $hashed_password = password_hash($pass, PASSWORD_DEFAULT); // Gunakan password_hash()

        // 2. Prepared Statement
        $stmt = mysqli_prepare($koneksi, "INSERT INTO user (nama, username, password, jenis_user, hak_akses, alamat, telp, aktiv) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssssssss", $nama, $userid, $hashed_password, $jenis, $akses, $alamat, $telp, $aktiv); // Gunakan $hashed_password

        if (mysqli_stmt_execute($stmt)) {
            header("Location:login.php");
            exit;
        } else {
            $error = "Gagal menyimpan data!";
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registrasi User</title>
    <style>
        body {
            font-family: Arial;
            background: url('img/bg_login.jpg');
            background-size: cover;
        }

        .form-registrasi {
            width: 400px;
            margin: 100px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h3 {
            text-align: center;
            color: #003366;
        }

        .error {
            color: red;
            font-size: