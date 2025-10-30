<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin'){
    header("location: ../../login.php");
    exit();
}
include('../../konektor.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_bunga = $_POST['nama_bunga'];
    $deskripsi = $_POST['deskripsi'];

    $stmt = mysqli_prepare($koneksi, "INSERT INTO informasi_bunga (nama_bunga, deskripsi) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ss", $nama_bunga, $deskripsi);
    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Gagal menambahkan data.";
    }
    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu Bunga</title>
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
                <h2>Tambah Menu Bunga</h2>
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label for="nama_bunga">Nama Bunga</label>
                        <input type="text" class="form-control" name="nama_bunga" required>
                    </div>
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </form>
            </section>
        </div>
    </div>

    <script src="../../bootstrap/js/jquery.min.js"></script>
    <script src="../../bootstrap/js/bootstrap.min.js"></script>
</body>
</html>