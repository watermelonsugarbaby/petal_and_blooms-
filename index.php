<?php include("konektor.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Patal and Blooms </title>
    <link rel="icon" href="img/produk/ef781cd3f75f1870f5071f3119237d3f.jpg"  />
    <link rel="stylesheet" href="bootstrap/css/bootstrap.css" />
    <link rel="stylesheet" href="bootstrap/css/style.css" />
    <link rel="stylesheet" href="font-awesome/css/font-awesome.css" />
</head>
<body>

    <header>
        <?php include("header.php"); ?>
    </header>

    <nav class="navbar navbar-default"><?php include("menu.php"); ?></nav>

    <article>

        <div class="container wrap">
            <div class="row">
                <div class="col-md-12">

                    <div class='artikel-kop'>
                        <h2><b>informasi_bunga</b></h2>
                        <p class='lead'>Dapatkan informasi terbaru dan tips menarik seputar dunia bunga dari Patal and Blooms.</p>
                    </div>

                    <?php

                    // Perbaikan: Menambahkan ORDER BY (asumsi ada kolom tanggal lain, atau urutkan berdasarkan ID)
                    $query = mysqli_query($koneksi, "SELECT * FROM informasi_bunga ORDER BY id DESC");

                    if (!$query) {
                        die("Query gagal: " . mysqli_error($koneksi));
                    }

                    // Perbaikan: Menangani jika tidak ada data
                    if (mysqli_num_rows($query) > 0) {
                        while ($bunga = mysqli_fetch_assoc($query)) {
                            echo "<div class='artikel-kop'>";
                            echo "<h3>".$bunga['nama_bunga']."</h3>";
                            // Karena tidak ada kolom tanggal eksplisit, hilangkan atau sesuaikan jika ada kolom lain yang relevan
                            echo "</div>";

                            echo "<div class='artikel-isi'>";
                            // Menampilkan seluruh deskripsi karena tidak ada 'deskripsi_singkat'
                            echo htmlspecialchars(substr($bunga['deskripsi'], 0, 255));
                            echo " [<a href='bunga.php?id=".$bunga['id']."'>Lanjut Baca...</a>]";
                            echo "</div><hr/>";
                        }
                    } else {
                        echo "<p>Belum ada berita atau artikel.</p>";
                    }

                    ?>
                </div>
            </div>
        </div>

    </article>

    <footer>
        <?php include("footer.php"); ?>
    </footer>

</body>
</html>