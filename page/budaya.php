
<?php
require_once __DIR__ . '/../config/koneksi.php';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$stmt = $koneksi->query("
    SELECT id_budaya, nama_budaya, jenis_budaya, gambar, deskripsi, urutan
    FROM budaya
    ORDER BY urutan ASC, id_budaya ASC
");

$daftarBudaya = $stmt->fetchAll(PDO::FETCH_ASSOC);

$folderGambar = '../uploads/budaya/';

function gambarBudaya($gambar, $folderGambar)
{
    $gambar = trim((string) $gambar);

    if ($gambar === '') {
        return '';
    }

    if (preg_match('~^(https?://|/)~i', $gambar)) {
        return $gambar;
    }

    if (strpos($gambar, '../') === 0) {
        return $gambar;
    }

    return $folderGambar . rawurlencode($gambar);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Budaya Minangkabau | Duta Budaya Sumatera Barat</title>

    <style>
        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 85px;
        }

        body {
            margin: 0;
            background: #f3ebdd;
            color: #421d19;
            font-family: Georgia, 'Times New Roman', serif;
        }

        .budaya-container {
            width: 90%;
            max-width: 1200px;
            margin: auto;
        }

        /* NAVBAR */

        .navbar {
            background: #4b1015;
            border-bottom: 2px solid #d8c69e;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-content {
            width: 90%;
            max-width: 1200px;
            margin: auto;
            min-height: 65px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
        }

        .brand {
            color: #e5d0a0;
            font-size: 14px;
            font-weight: bold;
            letter-spacing: .5px;
            text-decoration: none;
            white-space: nowrap;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav-menu a {
            color: #f5eee4;
            text-decoration: none;
            font-family: Arial, sans-serif;
            font-size: 13px;
            padding: 10px 0;
            transition: .3s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: #e5d0a0;
            border-bottom: 2px solid #e5d0a0;
        }

        /* BAGIAN BUDAYA */

        .budaya-section {
            padding: 85px 0;
            background: #f3ebdd;
        }

        .budaya-section:nth-child(even) {
            background: #4b1015;
        }

        .budaya-content {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 50px;
            align-items: center;
        }

        .budaya-section:nth-child(even) .budaya-content {
            grid-template-columns: .9fr 1.1fr;
        }

        .budaya-text h2 {
            font-size: clamp(30px, 3.5vw, 42px);
            line-height: 1.3;
            color: #651b20;
            margin: 0 0 20px;
        }

        .budaya-section:nth-child(even) .budaya-text h2 {
            color: #e8c77e;
        }

        .kategori-budaya {
            display: inline-block;
            padding: 8px 17px;
            background: #e8dfd0;
            color: #7b542d;
            border-radius: 20px;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .budaya-section:nth-child(even) .kategori-budaya {
            background: #673139;
            color: #e8d1b0;
        }

        .budaya-text p {
            font-size: 19px;
            line-height: 1.9;
            text-align: justify;
            color: #422b27;
            margin: 15px 0 0;
        }

        .budaya-section:nth-child(even) .budaya-text p {
            color: #f7eddd;
        }

        /* GAMBAR BUDAYA */

        .budaya-image {
            height: 370px;
            width: 100%;
            overflow: hidden;
            border: 2px dashed #c8ae7d;
            border-radius: 14px;
            background: #e8dfd0;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #8b7560;
            font-size: 15px;
            padding: 20px;
        }

        .budaya-section:nth-child(even) .budaya-image {
            background: #673139;
            border-color: #d8c69e;
            color: #e8d1b0;
        }

        .budaya-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* DATA KOSONG */

        .data-kosong {
            padding: 80px 20px;
            text-align: center;
            background: #f3ebdd;
            color: #651b20;
            font-size: 18px;
        }

        /* FOOTER */

        .footer {
            background: #4b1015;
            color: #f5eee4;
            text-align: center;
            padding: 45px 0;
            border-top: 2px solid #d8c69e;
        }

        .footer h3 {
            color: #e5d0a0;
        }

        .footer-bottom {
            border-top: 1px solid rgba(216,198,158,.3);
            padding-top: 20px;
            margin-top: 25px;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {

            .navbar-content {
                flex-direction: column;
                gap: 12px;
                padding: 15px 0;
            }

            .nav-menu {
                display: flex;
                flex-wrap: nowrap;
                overflow-x: auto;
                width: 100%;
                gap: 18px;
                padding-bottom: 8px;
            }

            .nav-menu a {
                white-space: nowrap;
                font-size: 12px;
            }

            .budaya-section {
                padding: 55px 0;
            }

            .budaya-content,
            .budaya-section:nth-child(even) .budaya-content {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .budaya-text h2 {
                font-size: 29px;
            }

            .budaya-text p {
                font-size: 16px;
            }

            .budaya-image {
                height: 260px;
            }
        }
    </style>

</head>

<body>

    <header class="navbar">

        <div class="navbar-content">

            <a href="../index.php" class="brand">
                DUTA BUDAYA SUMATERA BARAT
            </a>

            <nav class="nav-menu">

                <a href="../index.php">Beranda</a>

                <a href="../index.php#informasi">Informasi</a>

                <a href="budaya.php" class="active">Budaya</a>

                <a href="berita.php">Kegiatan dan Berita</a>

                <a href="galeri.php">Galeri</a>

                <a href="pendaftaran.php">Pendaftaran</a>

            </nav>

        </div>

    </header>

    <?php if (!empty($daftarBudaya)): ?>

        <?php foreach ($daftarBudaya as $index => $item): ?>

            <?php
            $gambar = gambarBudaya(
                $item['gambar'],
                $folderGambar
            );
            ?>

            <section class="budaya-section">

                <div class="budaya-container">

                    <div class="budaya-content">

                        <?php if ($index % 2 == 0): ?>

                            <div class="budaya-text">

                                <h2>
                                    ✥ <?= e($item['nama_budaya']) ?> ✥
                                </h2>

                                <span class="kategori-budaya">
                                    <?= e($item['jenis_budaya']) ?>
                                </span>

                                <p>
                                    <?= nl2br(e($item['deskripsi'])) ?>
                                </p>

                            </div>

                            <div class="budaya-image">

                                <?php if ($gambar !== ''): ?>

                                    <img
                                        src="<?= e($gambar) ?>"
                                        alt="<?= e($item['nama_budaya']) ?>"
                                        loading="lazy"
                                    >

                                <?php else: ?>

                                    TEMPAT GAMBAR
                                    <?= e($item['nama_budaya']) ?>

                                <?php endif; ?>

                            </div>

                        <?php else: ?>

                            <div class="budaya-image">

                                <?php if ($gambar !== ''): ?>

                                    <img
                                        src="<?= e($gambar) ?>"
                                        alt="<?= e($item['nama_budaya']) ?>"
                                        loading="lazy"
                                    >

                                <?php else: ?>

                                    TEMPAT GAMBAR
                                    <?= e($item['nama_budaya']) ?>

                                <?php endif; ?>

                            </div>

                            <div class="budaya-text">

                                <h2>
                                    ✥ <?= e($item['nama_budaya']) ?> ✥
                                </h2>

                                <span class="kategori-budaya">
                                    <?= e($item['jenis_budaya']) ?>
                                </span>

                                <p>
                                    <?= nl2br(e($item['deskripsi'])) ?>
                                </p>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            </section>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="data-kosong">
            Belum ada data budaya yang tersedia.
        </div>

    <?php endif; ?>

    <footer class="footer">

        <div class="budaya-container">

            <h3>DUTA BUDAYA SUMATERA BARAT</h3>

            <div class="footer-bottom">

                &copy; <?= date('Y') ?> Duta Budaya Sumbar.
                All Rights Reserved.

            </div>

        </div>

    </footer>

</body>

</html>
