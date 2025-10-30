<div class="col-sm-3 col-md-2 sidebar">
    <ul class="nav nav-sidebar">
        <li <?php echo isset($home)? $home : ""; ?>><a href="../index.php"><i class="fa fa-home fa-lg"></i> Beranda</a></li>
        <li <?php echo isset($produk)? $produk : ""; ?>><a href="../produk.php"><i class="fa fa-gift fa-lg"></i> Produk</a></li>
        <li class="<?php echo isset($kategori) ? $kategori : ''; ?> dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><i class="fa fa-tags fa-lg"></i> Kategori <span class="caret"></span></a>
            <ul class="dropdown-menu">
            <?php
                    // Contoh kode untuk mengambil kategori dari database
                    // PERHATIKAN BARIS DI BAWAH INI
                    include('../../konektor.php');
                    $query_kategori = mysqli_query($koneksi, "SELECT id_kategori, nama_kategori FROM kategori");
                    while ($kategori_item = mysqli_fetch_array($query_kategori)){
                        echo "<li><a href='../kategori.php?id=".$kategori_item['id_kategori']."'>".$kategori_item['nama_kategori']."</a></li>";
                    }
                ?>
            </ul>
        </li>
        <li <?php echo isset($tentang_kami)? $tentang_kami : ""; ?>><a href="../tentang_kami.php"><i class="fa fa-info-circle fa-lg"></i> Tentang Kami</a></li>
        <li <?php echo isset($kontak)? $kontak : ""; ?>><a href="../kontak.php"><i class="fa fa-envelope fa-lg"></i> Kontak</a></li>
        <li <?php echo isset($keranjang)? $keranjang : ""; ?>><a href="../keranjang.php"><i class="fa fa-shopping-cart fa-lg"></i> Keranjang</a></li>
        <?php if (isset($_SESSION['pelanggan_id'])): ?>
            <li <?php echo isset($akun_saya)? $akun_saya : ""; ?>><a href="../akun_saya.php"><i class="fa fa-user fa-lg"></i> Akun Saya</a></li>
            <li><a href="../logout_pelanggan.php"><i class="fa fa-sign-out fa-lg"></i> Logout</a></li>
        <?php else: ?>
            <li <?php echo isset($login)? $login : ""; ?>><a href="../login.php"><i class="fa fa-sign-in fa-lg"></i> Login</a></li>
            <li <?php echo isset($daftar)? $daftar : ""; ?>><a href="../daftar.php"><i class="fa fa-user-plus fa-lg"></i> Daftar</a></li>
        <?php endif; ?>
    </ul>
</div>