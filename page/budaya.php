
<?php
require_once __DIR__ . '/../config/koneksi.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    $stmt = $koneksi->query("SELECT id_budaya FROM budaya ORDER BY id_budaya ASC LIMIT 1");
    $pertama = $stmt->fetch();

    if (!$pertama) {
        exit("Belum ada data budaya.");
    }

    $id = (int) $pertama['id_budaya'];
}

$stmt = $koneksi->prepare("SELECT * FROM budaya WHERE id_budaya = :id LIMIT 1");
$stmt->execute(['id' => $id]);
$budaya = $stmt->fetch();

if (!$budaya) {
    http_response_code(404);
    exit("Informasi budaya tidak ditemukan.");
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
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

        .budaya-hero {
            min-height: 590px;
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
            background: #4b1015;
            color: #e5d0a0;
        }

        .hero-image-placeholder {
            position: absolute;
            inset: 0;
            background: #673139;
            border: 2px dashed #d8c69e;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                rgba(55, 12, 15, .75),
                rgba(55, 12, 15, .35),
                rgba(55, 12, 15, .10)
            );
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            padding: 70px 7%;
            max-width: 750px;
        }

        .hero-subtitle {
            display: block;
            font-size: 26px;
            font-style: italic;
            color: #ead5a5;
            margin-bottom: 15px;
        }

        .hero-content h1 {
            font-size: clamp(55px, 7vw, 90px);
            line-height: 1.05;
            color: #e9bc68;
            margin: 15px 0 25px;
            font-weight: bold;
        }

        .hero-line {
            width: 330px;
            max-width: 100%;
            height: 2px;
            background: #d8b46b;
            margin: 25px 0;
        }

        .hero-content p {
            font-size: 23px;
            color: #fff4e6;
            margin-top: 20px;
        }

        .tentang-budaya {
            padding: 85px 0;
            background: #f3ebdd;
        }

        .judul-budaya {
            text-align: center;
            font-size: clamp(28px, 3.5vw, 40px);
            color: #651b20;
            margin: 0 0 55px;
            font-weight: bold;
        }

        .tentang-content {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 50px;
            align-items: center;
        }

        .tentang-text p {
            font-size: 19px;
            line-height: 1.9;
            text-align: justify;
            margin-bottom: 20px;
            color: #422b27;
        }

        .image-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #8b7560;
            background: #e8dfd0;
            border: 2px dashed #c8ae7d;
            border-radius: 14px;
            font-size: 15px;
            padding: 20px;
        }

        .tentang-placeholder {
            height: 370px;
        }

        .sejarah-budaya {
            padding: 85px 0;
            background: #4b1015;
            color: #f7eddd;
        }

        .judul-emas {
            color: #e8c77e;
        }

        .sejarah-content {
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            align-items: center;
            gap: 45px;
        }

        .sejarah-placeholder {
            height: 400px;
            background: #673139;
            color: #e8d1b0;
            border-color: #d8c69e;
        }

        .sejarah-text p {
            font-size: 18px;
            line-height: 1.9;
            text-align: justify;
            color: #f7eddd;
            margin-bottom: 20px;
        }

        .sejarah-text blockquote {
            border-left: 4px solid #d8c69e;
            background: rgba(255,255,255,.08);
            padding: 20px;
            margin: 25px 0;
            font-size: 21px;
            font-style: italic;
            color: #e8c77e;
        }

        .keunikan-budaya {
            padding: 85px 0;
            background: #f3ebdd;
        }

        .keunikan-intro {
            text-align: center;
            font-size: 18px;
            color: #695047;
            margin-top: -30px;
            margin-bottom: 45px;
        }

        .budaya-card-wrapper {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .budaya-card {
            overflow: hidden;
            background: #fff;
            border: 1px solid #d8c69e;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(65, 30, 20, .08);
        }

        .card-image-placeholder {
            height: 230px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 15px;
            background: #e8dfd0;
            border-bottom: 2px dashed #c8ae7d;
            color: #8b7560;
        }

        .card-body {
            padding: 22px;
        }

        .card-body h3 {
            font-size: 22px;
            color: #651b20;
            margin: 0 0 15px;
        }

        .card-body p {
            color: #59413a;
            line-height: 1.8;
            font-size: 16px;
        }

        .detail-budaya {
            margin-top: 65px;
            padding: 35px;
            background: #fff;
            border: 1px solid #d8c69e;
            border-radius: 14px;
        }

        .detail-budaya h2 {
            color: #651b20;
            font-size: 30px;
            margin-top: 0;
        }

        .jenis-budaya {
            display: inline-block;
            padding: 7px 15px;
            background: #f3ebdd;
            color: #7b542d;
            border-radius: 20px;
            font-size: 14px;
        }

        .detail-budaya p {
            font-size: 17px;
            line-height: 1.9;
            color: #49332d;
            text-align: justify;
        }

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

            .budaya-hero {
                min-height: 470px;
            }

            .hero-content {
                padding: 40px 25px;
            }

            .hero-content h1 {
                font-size: 50px;
            }

            .hero-subtitle {
                font-size: 20px;
            }

            .hero-content p {
                font-size: 17px;
            }

            .tentang-budaya,
            .sejarah-budaya,
            .keunikan-budaya {
                padding: 55px 0;
            }

            .tentang-content,
            .sejarah-content {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .tentang-text p,
            .sejarah-text p {
                font-size: 16px;
            }

            .tentang-placeholder,
            .sejarah-placeholder {
                height: 260px;
            }

            .budaya-card-wrapper {
                grid-template-columns: 1fr;
            }

            .card-image-placeholder {
                height: 220px;
            }

            .detail-budaya {
                padding: 22px;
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

    <section class="budaya-hero">

        <div class="hero-image-placeholder"></div>
        <div class="hero-overlay"></div>

        <div class="hero-content">

            <span class="hero-subtitle">
                Mengenal Lebih Dekat
            </span>

            <h1>
                Budaya<br>
                Minangkabau
            </h1>

            <div class="hero-line"></div>

            <p>
                "Warisan Budaya, Identitas Bangsa"
            </p>

        </div>
    </section>

    <section class="tentang-budaya">

        <div class="budaya-container">

            <h2 class="judul-budaya">
                ✥ Tentang Budaya Minangkabau ✥
            </h2>

            <div class="tentang-content">

                <div class="tentang-text">

                    <p>
                        Budaya Minangkabau merupakan salah satu
                        warisan budaya luhur Indonesia yang berasal
                        dari masyarakat Sumatera Barat. Budaya ini
                        dikenal dengan adat istiadatnya yang kuat,
                        sistem kekerabatan matrilineal, serta
                        berbagai tradisi yang diwariskan secara
                        turun-temurun.
                    </p>

                    <p>
                        Kehidupan masyarakat Minangkabau tidak
                        terlepas dari nilai adat, agama, kesenian,
                        bahasa, dan kebersamaan. Setiap tradisi
                        memiliki makna tersendiri yang mencerminkan
                        identitas serta kebijaksanaan masyarakatnya.
                    </p>

                    <p>
                        Keberagaman budaya tersebut menjadi kekayaan
                        yang harus terus dijaga dan dilestarikan
                        oleh generasi muda agar tetap dikenal
                        sepanjang masa.
                    </p>

                </div>

                <div class="image-placeholder tentang-placeholder">
                    TEMPAT GAMBAR BUDAYA MINANGKABAU
                </div>

            </div>
        </div>
    </section>

    <section class="sejarah-budaya">

        <div class="budaya-container">

            <h2 class="judul-budaya judul-emas">
                ✥ Sejarah Minangkabau ✥
            </h2>

            <div class="sejarah-content">

                <div class="image-placeholder sejarah-placeholder">
                    TEMPAT GAMBAR SEJARAH MINANGKABAU
                </div>

                <div class="sejarah-text">

                    <p>
                        Minangkabau memiliki sejarah panjang yang
                        berkembang di wilayah Sumatera Barat.
                        Masyarakatnya memiliki sistem adat dan
                        kehidupan sosial yang diwariskan dari
                        generasi ke generasi.
                    </p>

                    <p>
                        Salah satu ciri khas masyarakat Minangkabau
                        adalah sistem kekerabatan matrilineal,
                        yaitu garis keturunan yang mengikuti pihak
                        ibu. Sistem ini menjadikan perempuan
                        memiliki kedudukan penting dalam kehidupan
                        keluarga dan adat.
                    </p>

                    <p>
                        Dalam kehidupan sehari-hari, masyarakat
                        Minangkabau juga berpegang pada filosofi:
                    </p>

                    <blockquote>
                        "Adat Basandi Syarak, Syarak Basandi
                        Kitabullah."
                    </blockquote>

                    <p>
                        Filosofi tersebut menggambarkan hubungan
                        erat antara adat istiadat dan ajaran agama
                        dalam kehidupan masyarakat Minangkabau.
                    </p>

                </div>
            </div>
        </div>
    </section>

    <section class="keunikan-budaya">

        <div class="budaya-container">

            <h2 class="judul-budaya">
                ✥ Keunikan Budaya Minangkabau ✥
            </h2>

            <p class="keunikan-intro">
                Mengenal berbagai bentuk warisan budaya
                masyarakat Minangkabau.
            </p>

            <div class="budaya-card-wrapper">

                <div class="budaya-card">

                    <div class="card-image-placeholder">
                        TEMPAT GAMBAR RUMAH GADANG
                    </div>

                    <div class="card-body">
                        <h3>Rumah Gadang</h3>

                        <p>
                            Rumah adat Minangkabau dengan bentuk
                            atap bergonjong yang menjadi simbol
                            identitas dan kebersamaan masyarakat.
                        </p>
                    </div>

                </div>

                <div class="budaya-card">

                    <div class="card-image-placeholder">
                        TEMPAT GAMBAR PAKAIAN ADAT
                    </div>

                    <div class="card-body">
                        <h3>Pakaian Adat</h3>

                        <p>
                            Busana tradisional Minangkabau yang
                            memiliki keindahan motif, warna,
                            serta makna dalam setiap perlengkapannya.
                        </p>
                    </div>

                </div>

                <div class="budaya-card">

                    <div class="card-image-placeholder">
                        TEMPAT GAMBAR TARI TRADISIONAL
                    </div>

                    <div class="card-body">
                        <h3>Tari Tradisional</h3>

                        <p>
                            Kesenian tari yang menggambarkan
                            nilai kehidupan, kebudayaan, dan
                            identitas masyarakat Minangkabau.
                        </p>
                    </div>

                </div>

            </div>

            <div class="detail-budaya">

                <h2><?= e($budaya['nama_budaya']) ?></h2>

                <span class="jenis-budaya">
                    <?= e($budaya['jenis_budaya'] ?? 'Budaya Minangkabau') ?>
                </span>

                <p>
                    <?= nl2br(e($budaya['deskripsi'])) ?>
                </p>

            </div>

        </div>
    </section>

    <footer class="footer">

        <div class="budaya-container">

            <h3>DUTA BUDAYA SUMATERA BARAT</h3>

            <p>
                Mengenal budaya, tradisi, dan warisan Sumatera Barat.
            </p>

            <div class="footer-bottom">
                &copy; <?= date('Y') ?> Duta Budaya Sumbar.
                All Rights Reserved.
            </div>

        </div>

    </footer>

</body>
</html>
