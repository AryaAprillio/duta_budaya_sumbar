<?php

require_once __DIR__ . '/../config/koneksi.php';

// Mengambil seluruh berita dari database
$stmt = $koneksi->query(
    "SELECT id_berita, judul, kategori, gambar, isi, tanggal
     FROM berita
     ORDER BY tanggal DESC, id_berita DESC"
);

$berita = $stmt->fetchAll();

function e($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Berita dan Kegiatan | Duta Budaya Sumbar</title>

    <link rel="stylesheet" href="../asset/css/style.css">
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="container navbar-content">

            <a href="../index.php" class="brand">
                DUTA BUDAYA SUMBAR
            </a>

            <nav class="nav-menu">
                <a href="../index.php">Beranda</a>
                <a href="berita.php" class="active">Berita dan Kegiatan</a>
                <a href="budaya.php">Budaya</a>
                <a href="pendaftaran.php">Pendaftaran</a>
                <a href="kontak.php">Kontak</a>
                <a href="../admin/login.php">Admin</a>
            </nav>

        </div>
    </header>


    <!-- JUDUL HALAMAN -->
    <main class="container page-content">

        <div class="page-heading">
            <h1>Halaman Berita & Informasi</h1>

            <p>
                Pengunjung melihat daftar berita,
                kegiatan, dan informasi terbaru.
            </p>
        </div>


        <!-- DAFTAR BERITA -->
        <section class="news-wrapper">

            <h2>Berita & Informasi</h2>

            <?php if (count($berita) > 0): ?>

                <div class="news-list">

                    <?php foreach ($berita as $item): ?>

                        <article class="news-item">

                            <div class="news-thumbnail">

                                <?php if (!empty($item['gambar'])): ?>

                                    <img
                                        src="../uploads/berita/<?= htmlspecialchars(basename($item['gambar'])) ?>"
                                        alt="<?= htmlspecialchars($item['judul']) ?>"
                                        class="news-image">

                                <?php else: ?>

                                    <p>Empty</p>

                                <?php endif; ?>

                            </div>


                            <div class="news-information">

                                <h3>
                                    <?= e($item['judul']) ?>
                                </h3>

                                <small>
                                    <?= !empty($item['tanggal'])
                                        ? date('d M Y', strtotime($item['tanggal']))
                                        : '-' ?>
                                </small>

                            </div>


                            <div class="news-action">

                                <a
                                    href="detail_berita.php?id=<?= (int) $item['id_berita'] ?>"
                                    class="btn-read">
                                    Baca
                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <p class="empty-news">
                    Belum ada berita yang tersedia.
                </p>

            <?php endif; ?>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="footer">

        <div class="container footer-content">

            <h3>Duta Budaya Sumatera Barat</h3>

            <p>
                Mengenal budaya, tradisi,
                dan warisan Sumatera Barat.
            </p>

            <div class="footer-bottom">
                &copy; <?= date('Y') ?>
                Duta Budaya Sumatera Barat.
            </div>

        </div>

    </footer>

</body>

</html>