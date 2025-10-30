<div class="col-sm-3 col-md-2 sidebar">

    <ul class="nav nav-sidebar">
        <li <?php echo isset($home)? $home : ""; ?>><a href="../index.php"><i class="fa fa-home fa-lg"></i> Dashboard</a></li>
        <li <?php echo isset($produk)? $produk : ""; ?>><a href="../produk/"><i class="fa fa-gift fa-lg"></i> Produk</a></li>
        <li <?php echo isset($kategori)? $kategori : ""; ?>><a href="../kategori/"><i class="fa fa-tags fa-lg"></i> Kategori</a></li>
        <li <?php echo isset($menu)? $menu : ""; ?>><a href="../menu/"><i class="fa fa-th-list fa-lg"></i> Menu Navigasi</a></li>
        <li <?php echo isset($pesanan)? $pesanan : ""; ?>><a href="../pesanan/"><i class="fa fa-shopping-cart fa-lg"></i> Pesanan</a></li>
        <li <?php echo isset($pelanggan)? $pelanggan : ""; ?>><a href="../pelanggan/"><i class="fa fa-users fa-lg"></i> Pelanggan</a></li>
        <li <?php echo isset($pengguna)? $pengguna : ""; ?>><a href="../users/"><i class="fa fa-user-secret fa-lg"></i> Pengguna Admin</a></li>
    </ul>
</div>