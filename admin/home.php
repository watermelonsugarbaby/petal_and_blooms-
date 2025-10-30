<?php
include("../konektor.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Home Admin</title>
</head>
<body>

    <div class="col-sm-9 col-sm-offset-3 col-md-10 col-md-offset-2 main">
        <h2>Pesanan Terbaru</h2>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Tanggal Pesanan</th>
                        <th>Nama Pelanggan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query_pesanan_terbaru = mysqli_query($koneksi, "SELECT p.id_pemesanan, p.tanggal_pemesanan, pl.nama_pelanggan, p.status_pengiriman FROM pemesanan p JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan ORDER BY p.tanggal_pemesanan DESC LIMIT 5");

                    if (mysqli_num_rows($query_pesanan_terbaru) > 0) {
                        while ($pesanan = mysqli_fetch_assoc($query_pesanan_terbaru)) {
                            echo "<tr>";
                            echo "<td>" . $pesanan['id_pemesanan'] . "</td>";
                            echo "<td>" . $pesanan['tanggal_pemesanan'] . "</td>";
                            echo "<td>" . $pesanan['nama_pelanggan'] . "</td>";
                            echo "<td>" . $pesanan['status_pengiriman'] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>Tidak ada pesanan terbaru.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>