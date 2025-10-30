<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('location: ../login.php');
    exit();
}
include('../../konektor.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_pelanggan = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    $query_insert = mysqli_query($koneksi, "INSERT INTO pelanggan (nama_pelanggan, email, telepon, alamat)
                                           VALUES ('$nama_pelanggan', '$email', '$telepon', '$alamat')");

    if ($query_insert) {
        header("Location: index.php?status=sukses_tambah");
    } else {
        header("Location: tambah_pelanggan.php?status=gagal_tambah&error=" . mysqli_error($koneksi));
    }

    mysqli_close($koneksi);
} else {
    header("Location: index.php");
    exit();
}
?>