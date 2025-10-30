<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('location: ../login.php');
    exit();
}
include('../../konektor.php');

if (isset($_GET['id'])) {
    $id_pelanggan = mysqli_real_escape_string($koneksi, $_GET['id']);
    $query_delete = mysqli_query($koneksi, "DELETE FROM pelanggan WHERE id_pelanggan = '$id_pelanggan'");

    if ($query_delete) {
        header("Location: index.php?status=sukses_hapus");
    } else {
        header("Location: index.php?status=gagal_hapus&error=" . mysqli_error($koneksi));
    }

    mysqli_close($koneksi);
} else {
    header("Location: index.php");
    exit();
}
?>