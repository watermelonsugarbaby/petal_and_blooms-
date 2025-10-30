<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin'){
    header("location: ../../login.php");
    exit();
}
include('../../konektor.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password
    $jenis_user = $_POST['jenis_user'];

    $stmt = mysqli_prepare($koneksi, "INSERT INTO user (nama, username, password, jenis_user) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssi", $nama, $username, $password, $jenis_user);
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
    <title>Tambah User</title>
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
                <h2>Tambah User</h2>
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <div class="form-group">
                        <label for="jenis_user">Jenis User</label>
                        <select class="form-control" name="jenis_user" required>
                            <option value="1">Admin</option>
                            <option value="2">User</option>
                            <option value="3">Pimpinan</option>
                        </select>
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