<?php
session_start();

if(isset($_SESSION['username'])){

    include('konektor.php');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Halaman dashboard administrator Patal and Blooms.">
    <meta name="author" content="Patal and Blooms">
    <link rel="icon" href="../img/favicon_patal_blooms.png">

    <title>Admin Patal and Blooms - Dashboard</title>

    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="bootstrap/css/style-admin.css" rel="stylesheet">
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet">

</head>

<body>

    <nav><?php include("navbar.php"); ?></nav>

    <div class="container-fluid">
      <div class="row">
          <aside>
              <?php $dashboard = "class='active'"; ?>
              <?php include('aside.php'); ?>
          </aside>

          <section id="konten">
              <h1>Selamat Datang di Dashboard Admin Patal and Blooms</h1>
              <p>Pantau dan kelola toko bunga Anda dengan mudah di sini.</p>

              <div class="row placeholders">
                  <div class="col-xs-6 col-sm-3 placeholder">
                      <img src="../img/icon_produk.png" width="200" height="200" class="img-responsive" alt="Produk">
                      <h4><?php
                          $query_produk = mysqli_query($koneksi, "SELECT COUNT(*) AS total_produk FROM produk");
                          $data_produk = mysqli_fetch_assoc($query_produk);
                          echo $data_produk['total_produk'];
                      ?></h4>
                      <span class="text-muted">Total Produk</span>
                      <p><a href="produk/" class="btn btn-sm btn-primary">Lihat Detail</a></p>
                  </div>
                  <div class="col-xs-6 col-sm-3 placeholder">
                      <img src="../img/icon_pesanan.png" width="200" height="200" class="img-responsive" alt="Pesanan">
                      <h4><?php
                          $query_pesanan = mysqli_query($koneksi, "SELECT COUNT(*) AS total_pesanan FROM pemesanan");
                          $data_pesanan = mysqli_fetch_assoc($query_pesanan);
                          echo $data_pesanan['total_pesanan'];
                      ?></h4>
                      <span class="text-muted">Total Pesanan</span>
                      <p><a href="pesanan/" class="btn btn-sm btn-primary">Lihat Detail</a></p>
                  </div>
                  <div class="col-xs-6 col-sm-3 placeholder">
                      <img src="../img/icon_pelanggan.png" width="200" height="200" class="img-responsive" alt="Pelanggan">
                      <h4><?php
                          $query_pelanggan = mysqli_query($koneksi, "SELECT COUNT(*) AS total_pelanggan FROM pelanggan");
                          $data_pelanggan = mysqli_fetch_assoc($query_pelanggan);
                          echo $data_pelanggan['total_pelanggan'];
                      ?></h4>
                      <span class="text-muted">Total Pelanggan</span>
                      <p><a href="pelanggan/" class="btn btn-sm btn-primary">Lihat Detail</a></p>
                  </div>
                  <div class="col-xs-6 col-sm-3 placeholder">
                      <img src="../img/icon_pengguna.png" width="200" height="200" class="img-responsive" alt="Pengguna Admin">
                      <h4><?php
                          $query_pengguna = mysqli_query($koneksi, "SELECT COUNT(*) AS total_pengguna FROM user WHERE level='admin'");
                          $data_pengguna = mysqli_fetch_assoc($query_pengguna);
                          echo $data_pengguna['total_pengguna'];
                      ?></h4>
                      <span class="text-muted">Admin Terdaftar</span>
                      <p><a href="users/" class="btn btn-sm btn-primary">Lihat Detail</a></p>
                  </div>
              </div>

              <h2>Pesanan Terbaru</h2>
              <div class="table-responsive">
                  <table class="table table-striped">
                      <thead>
                          <tr>
                              <th>#</th>
                              <th>Pelanggan</th>
                              <th>Tanggal Pesan</th>
                              <th>Total Harga</th>
                              <th>Status Pembayaran</th>
                              <th>Status Pengiriman</th>
                          </tr>
                      </thead>
                      <tbody>
                          <?php
                          $query_latest_orders = mysqli_query($koneksi, "SELECT p.id_pemesanan, pl.nama_pelanggan, p.tanggal_pemesanan, p.total_harga, p.status_pembayaran, p.status_pengiriman
                                                                       FROM pemesanan p
                                                                       JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
                                                                       ORDER BY p.tanggal_pemesanan DESC
                                                                       LIMIT 5");
                          while ($order = mysqli_fetch_array($query_latest_orders)){
                              echo "<tr>";
                              echo "<td>".$order['id_pemesanan']."</td>";
                              echo "<td>".$order['nama_pelanggan']."</td>";
                              echo "<td>".$order['tanggal_pemesanan']."</td>";
                              echo "<td>Rp. ".number_format($order['total_harga'], 0, ',', '.')."</td>";
                              echo "<td>".$order['status_pembayaran']."</td>";
                              echo "<td>".$order['status_pengiriman']."</td>";
                              echo "</tr>";
                          }
                          ?>
                      </tbody>
                  </table>
              </div>
          </section>

      </div>
    </div>

    <script src="bootstrap/js/jquery.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script src="bootstrap/js/holder.js"></script>
</body>
</html>

<?php
} else {
    header('location: ../login.php');
}
?>