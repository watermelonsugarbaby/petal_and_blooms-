<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('location: ../login.php');
    exit();
}

include('../../konektor.php');

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_pemesanan = mysqli_real_escape_string($koneksi, $_GET['id']);

    // Query untuk mengambil detail pesanan dan informasi terkait (JOIN dengan tabel pelanggan)
    $query_detail = mysqli_query($koneksi, "SELECT p.*, pl.nama AS nama_pelanggan, pl.email AS email_pelanggan, pl.telepon AS telepon_pelanggan
                                            FROM pemesanan p
                                            JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
                                            WHERE p.id_pemesanan = '$id_pemesanan'");

    // Query untuk mengambil detail item pesanan
    $query_item = mysqli_query($koneksi, "SELECT dp.*, pr.nama_produk, pr.harga AS harga_satuan
                                          FROM detail_pemesanan dp
                                          JOIN produk pr ON dp.id_produk = pr.id_produk
                                          WHERE dp.id_pemesanan = '$id_pemesanan'");

    if (mysqli_num_rows($query_detail) == 0) {
        echo "<div class='alert alert-warning'>Data pesanan tidak ditemukan. <a href='index.php'>Kembali ke Daftar Pesanan</a></div>";
        exit();
    }

    $detail = mysqli_fetch_assoc($query_detail);

} else {
    header('location: index.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Patal and Blooms - Detail Pesanan</title>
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
                <?php include('aside.php'); ?>
            </aside>

            <section id="konten">
                <div class="col-sm-9 col-sm-offset-3 col-md-10 col-md-offset-2 main">
                    <h1 class="page-header">Detail Pesanan #<?php echo htmlspecialchars($detail['id_pemesanan']); ?></h1>

                    <h3>Informasi Pelanggan</h3>
                    <p>Nama: <?php echo htmlspecialchars($detail['nama_pelanggan']); ?></p>
                    <p>Email: <?php echo htmlspecialchars($detail['email_pelanggan']); ?></p>
                    <p>Telepon: <?php echo htmlspecialchars($detail['telepon_pelanggan']); ?></p>

                    <h3>Informasi Pesanan</h3>
                    <p>Tanggal Pemesanan: <?php echo htmlspecialchars($detail['tanggal_pemesanan']); ?></p>
                    <p>Total Harga: <?php echo htmlspecialchars(number_format($detail['total_harga'], 0, ',', '.')); ?></p>
                    <p>Status Pembayaran: <?php echo htmlspecialchars($detail['status_pembayaran']); ?></p>
                    <p>Status Pengiriman: <?php echo htmlspecialchars($detail['status_pengiriman']); ?></p>
                    <p>Alamat Pengiriman: <?php echo nl2br(htmlspecialchars($detail['alamat_pengiriman'])); ?></p>

                    <h3>Detail Item Pesanan</h3>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nama Produk</th>
                                    <th>Jumlah</th>
                                    <th>Harga Satuan</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $total_item_harga = 0;
                                if (mysqli_num_rows($query_item) > 0) {
                                    while ($item = mysqli_fetch_assoc($query_item)) {
                                        $subtotal = $item['jumlah'] * $item['harga_satuan'];
                                        $total_item_harga += $subtotal;
                                        echo "<tr>";
                                        echo "<td>" . htmlspecialchars($item['nama_produk']) . "</td>";
                                        echo "<td>" . htmlspecialchars($item['jumlah']) . "</td>";
                                        echo "<td>" . htmlspecialchars(number_format($item['harga_satuan'], 0, ',', '.')) . "</td>";
                                        echo "<td>" . htmlspecialchars(number_format($subtotal, 0, ',', '.')) . "</td>";
                                        echo "</tr>";
                                    }
                                    echo "<tr><td colspan='3' class='text-right'><strong>Total Harga Item:</strong></td><td><strong>" . htmlspecialchars(number_format($total_item_harga, 0, ',', '.')) . "</strong></td></tr>";
                                } else {
                                    echo "<tr><td colspan='4'>Tidak ada item dalam pesanan ini.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <a href="index.php" class="btn btn-default">Kembali ke Daftar Pesanan</a>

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