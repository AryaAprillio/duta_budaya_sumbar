<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$adminLogin = isset($_SESSION['admin']);
$halamanAktif = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Duta Budaya Sumatera Barat</title>
    <link rel="stylesheet" href="../asset/css/style.css">
</head>

<body>

    <header class="navbar">
        <div class="container navbar-content">
            <a href="../index.php" class="brand">
                DUTA BUDAYA SUMATERA BARAT
            </a>

            <nav class="nav-menu">
                <a href="../index.php">Beranda</a>
                <a href="../index.php#informasi">Informasi</a>
                <a href="budaya.php">Budaya</a>
                <a href="berita.php">Kegiatan dan Berita</a>
                <a href="../index.php#galeri">Galeri</a>
                <a href="pendaftaran.php">Pendaftaran</a>

                <?php if ($adminLogin): ?>
                    <li>
                        <a href="../admin/index_admin.php">
                            Dashboard Admin
                        </a>
                    </li>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main>