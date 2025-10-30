<?php include("konektor.php"); ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>patal_and_blooms</title>
        <link rel="icon" href="img/welcome weka.png" />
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

                        <!-- ARTIKEL ------------------->
                        <div class='artikel-kop'>
                            <h2><b>Tentang WEbBlog ini</b></h2>
                        </div>

                        <div class='artikel-isi'>
                            <p>Blog ini adalah blog eksperimen di Labroatorium. Blog ini dibuat dengan PHP dan MySQL.  jangan pernah takut belajar programming 
							semua itu di tentukan tergantung kemauan tinggi giat belajar programming serta latihan dan sering membiasakan membaca, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>

                            <p>Lorem Enak belajar programming php the best. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
                            <br><br>
                        </div>
                        <!-- END ARTIKEL --------------->
                    </div>
                </div>
            </div>

        </article>

        <footer>
            <?php include("footer.php"); ?>
        </footer>

    </body>
</html>