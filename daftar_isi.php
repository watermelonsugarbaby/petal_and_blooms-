<?php include("konektor.php"); ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Patal and Blooms </title>
        <link rel="icon" href="img/df7c07e153ef01a2b08aa70891f3e15c.jpg" />
        <link rel="stylesheet" href="bootstrap/css/bootstrap.css" />
        <link rel="stylesheet" href="bootstrap/css/style.css" />
        <link rel="stylesheet" href="font-awesome/css/font-awesome.css" />
    </head>
    <body>

        <header>
            <?php include("header.php"); ?>
        </header>

        <nav class="navbar navbar-default"><?php include("menu.php"); ?></nav>

        <article>

            <div class="container wrap">
                <div class="row">
                    <div class="col-md-12">

                        <div class='artikel-kop'>
                            <h2><b>Artikel Seputar Bunga</b></h2>
                            <p class='lead'>Baca berbagai informasi menarik dan tips seputar bunga dari Patal and Blooms.</p>
                        </div>

                        <?php

                            $query = mysqli_query($koneksi, "SELECT * FROM informasi_bunga ORDER BY tanggal DESC");
                            $i = 1;

                            // looping Artikel