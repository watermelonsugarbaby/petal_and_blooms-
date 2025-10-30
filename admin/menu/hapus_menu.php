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

$stmt = mysqli_prepare($koneksi, "DELETE FROM informasi_bunga WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
if (mysqli_stmt_execute($stmt)) {
    header("Location: index.php");
    exit();
} else {
    echo "Gagal menghapus data.";
}
mysqli_stmt_close($stmt);
?>