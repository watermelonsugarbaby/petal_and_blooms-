<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('location: ../login.php');
    exit();
}

include('../../konektor.php');

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_pemesanan = mysqli_real_escape_string($koneksi, $_GET['id']);

    // Ambil data pesanan saat ini untuk ditampilkan di form
    $query_pesanan = mysqli_query($koneksi, "SELECT id_pemesanan, status_pembayaran, status_pengiriman FROM pemesanan WHERE id_pemesanan = '$id_pemesanan'");

    if (mysqli_num_rows($query_pesanan) == 0) {
        echo "<div class='alert alert-warning'>Data pesanan tidak ditemukan. <a href='index.php'>Kembali ke Daftar Pesanan</a></div>";
        exit();
    }

    $pesanan = mysqli_fetch_assoc($query_pesanan);

    if (isset($_POST['simpan_status'])) {
        $status_pembayaran_baru = mysqli_real_escape_string($koneksi, $_POST['status_pembayaran']);
        $status_pengiriman_baru = mysqli_real_escape_string($koneksi, $_POST['status_pengiriman']);

        $query_update = mysqli_query($koneksi, "UPDATE pemesanan SET status_pembayaran = '$status_pembayaran_baru', status_pengiriman = '$status_pengiriman_baru' WHERE id_pemesanan = '$id_pemesanan'");

        if ($query_update) {
            echo "<div class='alert alert-success'>Status pesanan berhasil diubah. <a href='index.php'>Kembali ke Daftar Pesanan</a></div>";
        } else {
            echo "<div class='alert alert-danger'>Gagal mengubah status pesanan: " . mysqli_error($koneksi) . "</div>";
        }
    }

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
    <title>Admin Patal and Blooms - Proses Pesanan</title>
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
                    <h1 class="page-header">Proses Pesanan #<?php echo htmlspecialchars($pesanan['id_pemesanan']); ?></h1>

                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="status_pembayaran">Status Pembayaran</label>
                            <select class="form-control" id="status_pembayaran" name="status_pembayaran">
                                <option value="belum_bayar" <?php if ($pesanan['status_pembayaran'] == 'belum_bayar') echo 'selected'; ?>>Belum Dibayar</option>
                                <option value="sudah_bayar" <?php if ($pesanan['status_pembayaran'] == 'sudah_bayar') echo 'selected'; ?>>Sudah Dibayar</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="status_pengiriman">Status Pengiriman</label>
                            <select class="form-control" id="status_pengiriman" name="status_pengiriman">
                                <option value="diproses" <?php if ($pesanan['status_pengiriman'] == 'diproses') echo 'selected'; ?>>Diproses</option>
                                <option value="dikirim" <?php if ($pesanan['status_pengiriman'] == 'dikirim') echo 'selected'; ?>>Dikirim</option>
                                <option value="selesai" <?php if ($pesanan['status_pengiriman'] == 'selesai') echo 'selected'; ?>>Selesai</option>
                            </select>
                        </div>
                        <button type="submit" name="simpan_status" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Perubahan</button>
                        <a href="index.php" class="btn btn-default">Batal</a>
                    </form>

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