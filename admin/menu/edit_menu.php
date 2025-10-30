.php");
    exit();
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM informasi_bunga WHERE id = $id");
$bunga = mysqli_fetch_assoc($query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_bunga = $_POST['nama_bunga'];
    $deskripsi = $_POST['deskripsi'];

    $stmt = mysqli_prepare($koneksi, "UPDATE informasi_bunga SET nama_bunga = ?, deskripsi = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssi", $nama_bunga, $deskripsi, $id);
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
    <title>Edit Menu Bunga</title>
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
                <h2>Edit Menu Bunga</h2>
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label for="nama_bunga">Nama Bunga</label>
                        <input type="text" class="form-control" name="nama_bunga" value="<?= $bunga['nama_bunga'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" rows="5" required><?= $bunga['deskripsi'] ?></textarea>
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