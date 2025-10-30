<?php
session_start();
include('../konektor.php');

if(isset($_POST['login'])){

    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Gunakan prepared statement untuk mencegah SQL injection
    $stmt = mysqli_prepare($koneksi, "SELECT id, username, password FROM user WHERE username = ? AND level = 'admin'");
    mysqli_stmt_bind_param($stmt, "s", $user);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);
        // Verifikasi password menggunakan password_verify()
        if(password_verify($pass, $row['password'])){
            // Login berhasil, catat session
            $_SESSION['username'] = $row['username'];
            // Alihkan ke halaman admin
            header("location: index.php");
            exit();
        } else {
            // Password tidak cocok
            $login_gagal = "Login gagal, periksa username dan password Anda!";
        }
    } else {
        // User tidak terdaftar atau bukan admin
        $login_gagal = "Login gagal, periksa username dan password Anda!";
    }
    mysqli_stmt_close($stmt);
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Patal and Blooms - Login</title>
    <link rel="icon" href="../img/favicon_patal_blooms.png">
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.css" />
    <link rel="stylesheet" href="../bootstrap/css/style-admin.css" />
</head>
<body>

    <div class="container">
        <div class="row">
            <div class="col-md-4 col-md-offset-4">

                <div class="panel panel-default panel-login">
                    <div class="panel-heading">Login Administrator</div>
                    <div class="panel-body">

                        <form role="form" action="" method="POST">
                            <div class="form-group">
                                <label for="username">Username</label>
                                <input type="text" class="form-control" placeholder="Username" name="username" required>
                            </div>
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" class="form-control" placeholder="Password" name="password" required>
                            </div>
                            <?php if(isset($login_gagal)) { ?>
                            <div class="form-group alert alert-danger">
                                <p><i class="fa fa-warning"></i> <?php echo $login_gagal; ?></p>
                            </div>
                            <?php } ?>

                            <button type="submit" name="login" class="btn btn-primary pull-right"><i class="fa fa-sign-in"></i> Masuk</button>
                            <div class="clearfix"></div>
                        </form>

                        </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>