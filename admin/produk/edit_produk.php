<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin'){
    header("location: ../../login.php");
    exit();
}
include('../../konektor.php');

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = $id");
$produk = mysqli_fetch_assoc($query);

// Ambil data kategori untuk dropdown
$query_kategori = mysqli_query($koneksi, "SELECT id_kategori, nama_kategori FROM kategori");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_produk = $_POST['nama_produk'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $id_kategori = $_POST['id_kategori'];

    // Upload gambar baru (jika ada)
    $gambar = $_FILES['gambar']['name'];
    $tmp_gambar = $_FILES['gambar']['tmp_name'];
    $path_gambar = "../../img/produk/" . $gambar;

    if ($gambar) {
        move_uploaded_file($tmp_gambar, $path_gambar);
        $stmt = mysqli_prepare($koneksi, "UPDATE produk SET nama_produk = ?, deskripsi = ?, harga = ?, gambar = ?, id_kategori = ? WHERE id_produk = ?");
        mysqli_stmt_bind_param($stmt, "ssdssi", $nama_produk, $deskripsi, $harga, $gambar, $id_kategori, $id);
    } else {
        $stmt = mysqli_prepare($koneksi, "UPDATE produk SET nama_produk = ?, deskripsi = ?, harga = ?, id_kategori = ? WHERE id_produk = ?");
        mysqli_stmt_bind_param($stmt, "ssdii", $nama_produk, $deskripsi, $harga, $id_kategori, $id);
    }

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Gagal menyimpan perubahan.";
    }
    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
    <link rel="stylesheet" href="../../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="../admin.css">
</head>
<body>

    <div class="container-fluid">
        <div class="row">
            <aside>
                <?php include('../aside.php'); ?>
            </aside>

            <section id="konten">
                <h2>Edit Produk</h2>
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="nama_produk">Nama Produk</label>
                        <input type="text" class="form-control" name="nama_produk" value="<?= $produk['nama_produk'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" rows="5" required><?= $produk['deskripsi'] ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="harga">Harga</label>
                        <input type="number" class="form-control" name="harga" value="<?= $produk['harga'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="gambar">Gambar</label>
                        <input type="file" class="form-control-file" name="gambar">
                        <img src="../../img/produk/<?= $produk['gambar'] ?>" alt="<?= $produk['nama_produk'] ?>" width="100">
                    </div>
                    <div class="form-group">
                        <label for="id_kategori">Kategori</label>
                        <select class="form-control" name="id_kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php while($kategori = mysqli_fetch_assoc($query_kategori)): ?>
                                <option value="<?= $kategori['id_kategori'] ?>" <?= ($produk['id_kategori'] == $kategori['id_kategori']) ? 'selected' : '' ?>><?= $kategori['nama_kategori'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </form>
            </section>
        </div>
    </div>

    <script src="../../bootstrap/js/jquery.min.js"></script>
    <script src="../../bootstrap/js/bootstrap.min.js"></script>
</body>
</html>