<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('location: ../login.php');
    exit();
}

include('../../konektor.php');

// Query untuk mengambil semua data pesanan dan nama pelanggan
$query_pesanan = mysqli_query($koneksi, "SELECT p.*, pl.nama AS nama_pelanggan
                                            FROM pemesanan p
                                            JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
                                            ORDER BY p.tanggal_pemesanan DESC");

// Pengecekan error query
if (!$query_pesanan) {
    die("Error Query: " . mysqli_error($koneksi));
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Patal and Blooms - Daftar Pesanan</title>
    <link href="../../bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../../bootstrap/css/style-admin.css" rel="stylesheet">
    <link href="../../font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

    <nav><?php include('../navbar.php'); ?></nav>

    <div class="container-fluid">
        <div class="row">
            <aside>
                <?php $pesanan_menu = "class='active'"; ?>
                <?php include('aside.php'); ?> </aside>

            <section id="konten">
                <div class="col-sm-9 col-sm-offset-3 col-md-10 col-md-offset-2 main">
                    <h1 class="page-header">Daftar Pesanan</h1>

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID Pesanan</th>
                                    <th>Nama Pelanggan</th> <th>Tanggal Pemesanan</th>
                                    <th>Total Harga</th>
                                    <th>Status Pembayaran</th>
                                    <th>Status Pengiriman</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (mysqli_num_rows($query_pesanan) > 0) {
                                    while ($pesanan = mysqli_fetch_assoc($query_pesanan)) {
                                        echo "<tr>";
                                        echo "<td>" . htmlspecialchars($pesanan['id_pemesanan']) . "</td>";
                                        echo "<td>" . htmlspecialchars($pesanan['nama_pelanggan']) . "</td>"; // Menampilkan Nama Pelanggan
                                        echo "<td>" . htmlspecialchars($pesanan['tanggal_pemesanan']) . "</td>";
                                        echo "<td>" . htmlspecialchars(number_format($pesanan['total_harga'], 0, ',', '.')) . "</td>";
                                        echo "<td>" . htmlspecialchars($pesanan['status_pembayaran']) . "</td>";
                                        echo "<td>" . htmlspecialchars($pesanan['status_pengiriman']) . "</td>";
                                        echo "<td>";
                                        echo "<a href='lihat_detail.php?id=" . htmlspecialchars($pesanan['id_pemesanan']) . "' class='btn btn-info btn-sm'><i class='fa fa-eye'></i> Detail</a> ";
                                        echo "<a href='proses_pesanan.php?id=" . htmlspecialchars($pesanan['id_pemesanan']) . "' class='btn btn-warning btn-sm'><i class='fa fa-pencil'></i> Proses</a> ";
                                        echo "</td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='7'>Tidak ada data pesanan.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </section>
        </div>
    </div>

    <script src="../../bootstrap/js/jquery.js"></script>
    <script src="../../bootstrap/js/bootstrap.min.js"></script>
    <script src="../../bootstrap/js/holder.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>