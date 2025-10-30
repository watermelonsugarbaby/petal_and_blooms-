<div class="col-sm-9 col-sm-offset-3 col-md-10 col-md-offset-2 main">
    <h1 class="page-header">Kelola Pengguna Admin <a class="btn btn-success pull-right" href="tambah_user.php"><i class="fa fa-plus-circle fa-lg"></i> Tambah Pengguna Baru</a></h1>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php

                // ambil data user dari database menggunakan prepared statement
                $stmt = mysqli_prepare($koneksi, "SELECT id_user, username, nama_lengkap, email FROM user");

                if ($stmt) {
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);

                    while ($data = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($data['username']) . "</td>";
                        echo "<td>" . htmlspecialchars($data['nama_lengkap']) . "</td>";
                        echo "<td>" . htmlspecialchars($data['email']) . "</td>";
                        echo "<td>";
                        echo "<a href='edit_user.php?id=" . htmlspecialchars($data['id_user']) . "' class='btn btn-info btn-sm'><i class='fa fa-edit'></i> Edit</a> ";
                        echo "<a href='hapus_user.php?id=" . htmlspecialchars($data['id_user']) . "' class='btn btn-danger btn-sm' onclick=\"return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')\"><i class='fa fa-trash'></i> Hapus</a>";
                        echo "</td>";
                        echo "</tr>";
                    }

                    mysqli_stmt_close($stmt);
                } else {
                    echo "<tr><td colspan='4' class='text-danger'>Terjadi kesalahan dalam memproses data pengguna.</td></tr>";
                    // Log error di server untuk debugging lebih lanjut
                    error_log("Gagal menyiapkan statement SQL: " . mysqli_error($koneksi));
                }

                ?>
            </tbody>
        </table>
    </div>
</div>