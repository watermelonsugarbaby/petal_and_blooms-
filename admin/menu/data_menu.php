<?php
include('../../konektor.php');
?>

<div class="col-sm-9 col-sm-offset-3 col-md-10 col-md-offset-2 main">
  <h1 class="page-header">Kelola Menu Navigasi <a href="tambah_menu.php" class="btn btn-success pull-right"><i class="fa fa-plus-circle"></i> Tambah Menu Baru</a></h1>
  <div class="table-responsive">
    <table class="table table-striped">
      <thead>
        <tr>
          <th>Nama Menu</th>
          <th>URL</th>
          <th>Urutan</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php

          $query = mysqli_query($koneksi, "SELECT * FROM menu");
          if (!$query) {
            die("Query gagal: " . mysqli_error($koneksi));
          }
          while($menu_item = mysqli_fetch_array($query)){
            echo "<tr>";
            echo "<td>".$menu_item['nama']."</td>";
            echo "<td>".$menu_item['url']."</td>";
            echo "<td>".$menu_item['urutan']."</td>";
            echo ($menu_item['status'] == 1) ? "<td>Aktif</td>":"<td>Non-aktif</td>";
            echo "<td>";
            echo "<a href='edit_menu.php?id=".$menu_item['id']."' class='btn btn-info btn-sm'><i class='fa fa-edit'></i> Edit</a> ";
            echo "<a href='hapus_menu.php?id=".$menu_item['id']."' class='btn btn-danger btn-sm'><i class='fa fa-trash'></i> Hapus</a>";
            echo "</td>";
            echo "</tr>";
          }

        ?>
      </tbody>
    </table>
  </div>
</div>