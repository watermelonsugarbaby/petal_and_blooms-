<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('location: ../login.php');
    exit();
}
include('../../konektor.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_pelanggan = mysqli_real_escape_string($koneksi, $_POST['id_pelanggan']);
    $nama_pelanggan = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    $query_update = mysqli_query($koneksi, "UPDATE pelanggan SET
                                            nama_pelanggan = '$nama_pelanggan',
                                            email = '$email',
                                            telepon = '$telepon',
                                            alamat = '$alamat'
                                            WHERE id_pelanggan = '$id_pelanggan'");

    if ($query_update) {
        header("Location: index.php?status=sukses_edit");
    } else {
        header("Location: edit_pelanggan.php?id=" . $id_pelanggan . "&status=gagal_edit&error=" . mysqli_error($koneksi));
    }

    mysqli_close($koneksi);
} else {
    header("Location: index.php");
    exit();
}
?>