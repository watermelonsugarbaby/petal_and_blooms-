<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "petal_and_blooms";

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>