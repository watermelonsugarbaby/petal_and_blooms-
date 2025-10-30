<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('location: ../login.php');
    exit();
}
include('../../konektor.php');

$query_pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY nama_pelanggan ASC");

// Pengecekan error query
if (!$query_pelanggan) {
    die("Error Query: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Daftar Pelanggan</title>
    <link rel="stylesheet" href="../../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../font-awesome/css/font-awesome.css">
    <link rel="stylesheet" href="../assets/css/style-admin.css">
</head>
<body>
    <nav><?php include('../navbar.php'); ?></nav>
    <div class="container-fluid">
        <div class="row">
            <aside><?php $pelanggan_menu = "class='active'"; include('../aside.php'); ?></aside>
            <section id="konten" class="col-sm-9 col-sm-offset-3 col-md-10 col-md-offset-2 main">
                <h1 class="page-header">Daftar Pelanggan</h1>
                <p><a href="tambah_pelanggan.php" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Pelanggan Baru</a></p>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Alamat</th>
                                <th>Tanggal Daftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($query_pelanggan) > 0) {
                                while ($pelanggan = mysqli_fetch_assoc($query_pelanggan)) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($pelanggan['id_pelanggan']) . "</td>";
                                    echo "<td>" . htmlspecialchars($pelanggan['nama_pelanggan']) . "</td>";
                                    echo "<td>" . htmlspecialchars($pelanggan['email']) . "</td>";
                                    echo "<td>" . htmlspecialchars($pelanggan['telepon']) . "</td>";
                                    echo "<td>" . htmlspecialchars($pelanggan['alamat']) . "</td>";
                                    echo "<td>" . htmlspecialchars($pelanggan['tanggal_daftar']) . "</td>";
                                    echo "<td>
                                            <a href='edit_pelanggan.php?id=" . htmlspecialchars($pelanggan['id_pelanggan']) . "' class='btn btn-warning btn-sm'><i class='fa fa-pencil'></i> Edit</a>
                                            <a href='hapus_pelanggan.php?id=" . htmlspecialchars($pelanggan['id_pelanggan']) . "' class='btn btn-danger btn-sm' onclick=\"return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')\"><i class='fa fa-trash'></i> Hapus</a>
                                        </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='7'>Tidak ada data pelanggan.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
    <script src="../../bootstrap/js/jquery.js"></script>
    <script src="../../bootstrap/js/bootstrap.min.js"></script>
</body>
</html>