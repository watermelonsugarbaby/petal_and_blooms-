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
$query = mysqli_query($koneksi, "SELECT * FROM user WHERE id = $id");
$user = mysqli_fetch_assoc($query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $jenis_user = $_POST['jenis_user'];

    // Update password jika diubah
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($koneksi, "UPDATE user SET nama = ?, username = ?, password = ?, jenis_user = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssssi", $nama, $username, $password, $jenis_user, $id);
    } else {
        $stmt = mysqli_prepare($koneksi, "UPDATE user SET nama = ?, username = ?, jenis_user = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "sssi", $nama, $username, $jenis_user, $id);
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
    <title>Edit User</title>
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
                <h2>Edit User</h2>
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" class="form-control" name="nama" value="<?= $user['nama'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" class="form-control" name="username" value="<?= $user['username'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password (Kosongkan jika tidak ingin diubah)</label>
                        <input type="password" class="form-control" name="password">
                    </div>
                    <div class="form-group">
                        <label for="jenis_user">Jenis User</label>
                        <select class="form-control" name="jenis_user" required>
                            <option value="1" <?= ($user['jenis_user'] == 1) ? 'selected' : '' ?>>Admin</option>
                            <option value="2" <?= ($user['jenis_user'] == 2) ? 'selected' : '' ?>>User</option>
                            <option value="3" <?= ($user['jenis_user'] == 3) ? 'selected' : '' ?>>Pimpinan</option>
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