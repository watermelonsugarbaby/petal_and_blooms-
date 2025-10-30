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

                    <?php

                    if(isset($_GET['id']) && !empty($_GET['id'])){
                        $id = $_GET['id'];
                        $stmt = mysqli_prepare($koneksi, "SELECT * FROM produk WHERE id_produk = ?");
                        mysqli_stmt_bind_param($stmt, "i", $id);
                        mysqli_stmt_execute($stmt);
                        $result = mysqli_stmt_get_result($stmt);

                        if($result && mysqli_num_rows($result) > 0){
                            $produk = mysqli_fetch_assoc($result);

                            echo "<div class='artikel-kop'>";
                            echo "<h2><b>".htmlspecialchars($produk['nama_produk'])."</b></h2>";
                            echo "</div>";

                            echo "<div class='row'>";
                            echo "<div class='col-md-6'>";
                            if (!empty($produk['gambar'])) {
                                echo "<img src='img/produk/" . htmlspecialchars($produk['gambar']) . "' alt='" . htmlspecialchars($produk['nama_produk']) . "' style='width:100%'>";
                            } else {
                                echo "<img src='img/default_product.png' alt='Produk' style='width:100%'>";
                            }
                            echo "</div>";

                            echo "<div class='col-md-6'>";
                            echo "<div class='artikel-isi'>";
                            echo "<p>".htmlspecialchars($produk['deskripsi'])."</p>";
                            echo "<p>Harga: Rp " . number_format($produk['harga'], 0, ',', '.') . "</p>";
                            echo "</div>";
                            echo "</div>";
                            echo "</div>";

                        } else {
                            echo "<p>Produk tidak ditemukan.</p>";
                        }
                    } else {
                        echo "<p>Silakan pilih produk untuk melihat detail.</p>";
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