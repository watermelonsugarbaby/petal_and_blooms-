<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin'){
    header("location: ../login.php");
    exit();
}
include('../../konektor.php');

$query = "SELECT p.*, k.nama_kategori FROM produk p LEFT JOIN kategori k ON p.id_kategori = k.id_kategori";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Produk</title>
    <link rel="stylesheet" href="../../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="../admin.css">
</head>
<body>

    <div class="container-fluid">
        <div class="row">
            <aside>
                <?php $produk = "class='active'"; ?>
                <?php include('../aside.php'); ?>
            </aside>

            <section id="konten">
                <h2>Data Produk</h2>
                <a href="tambah_produk.php" class="btn btn-primary">Tambah Produk</a>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID Produk</th>
                            <th>Nama Produk</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th>Gambar</th>
                            <th>Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $row['id_produk'] ?></td>
                            <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                            <td><?= substr(htmlspecialchars($row['deskripsi']), 0, 100) . "..." ?></td>
                            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                            <td><img src="../../img/produk/<?= $row['gambar'] ?>" alt="<?= $row['nama_produk'] ?>" width="50"></td>
                            <td><?= $row['nama_kategori'] ?></td>
                            <td>
                                <a href="edit_produk.php?id=<?= $row['id_produk'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="hapus_produk.php?id=<?= $row['id_produk'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </section>
        </div>
    </div>

    <script src="../../bootstrap/js/jquery.min.js"></script>
    <script src="../../bootstrap/js/bootstrap.min.js"></script>
</body>
</html>