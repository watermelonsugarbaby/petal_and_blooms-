<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin'){
    header("location: ../../login.php");
    exit();
}
include('../../konektor.php');

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// Hapus gambar terkait
$query_gambar = mysqli_query($koneksi, "SELECT gambar FROM produk WHERE id_produk = $id");
$produk = mysqli_fetch_assoc($query_gambar);
$nama_gambar = $produk['gambar'];
$path_gambar = "../../img/produk/" . $nama_gambar;

if (file_exists($path_gambar)) {
    unlink($path_gambar); // Hapus file
}

$stmt = mysqli_prepare($koneksi, "DELETE FROM produk WHERE id_produk = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
if (mysqli_stmt_execute($stmt)) {
    header("Location: index.php");
    exit();
} else {
    echo "Gagal menghapus data.";
}
mysqli_stmt_close($stmt);
?>