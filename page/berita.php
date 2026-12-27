<?php
require_once __DIR__ . '/../config/koneksi.php';

$kategori = $_GET['kategori'] ?? 'Berita';

if (!in_array($kategori, ['Berita', 'Kegiatan'], true)) {
    $kategori = 'Berita';
}

$stmt = $koneksi->prepare(
    "SELECT id_berita, judul, kategori, gambar, isi, tanggal
     FROM berita
     WHERE kategori = :kategori
     ORDER BY tanggal DESC, id_berita DESC"
);

$stmt->execute(['kategori' => $kategori]);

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

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --burgundy: #5d121a;
            --burgundy-dark: #3f0b11;
            --gold: #c9a25f;
            --gold-soft: #e2c58d;
            --cream: #f6efe2;
            --card: #fffdf9;
            --text: #2b211e;
            --muted: #5e514b;
        }

        body {
            margin: 0;
            background-color: var(--cream);
            background-image:
                radial-gradient(circle at 0% 20%, rgba(93, 18, 26, 0.08), transparent 36%),
                radial-gradient(circle at 100% 35%, rgba(201, 162, 95, 0.18), transparent 38%);
            color: var(--text);
            font-family: system-ui, -apple-system, sans-serif;
        }

        .navbar {
            background: linear-gradient(90deg, var(--burgundy-dark), var(--burgundy));
            border-bottom: 2px solid var(--gold);
            padding: 15px 0;
        }

        .navbar-content {
            width: min(1220px, 94%);
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
            flex-wrap: wrap;
        }

        .brand {
            color: var(--gold-soft);
            text-decoration: none;
            font-weight: 700;
            font-size: 1.05rem;
            letter-spacing: 0.04em;
            white-space: nowrap;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap;
        }

        .nav-menu a {
            color: rgba(255, 246, 229, 0.86);
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 400;
            padding-bottom: 3px;
            border-bottom: 2px solid transparent;
            white-space: nowrap;
        }

        .nav-menu a.active,
        .nav-menu a:hover {
            color: var(--gold-soft);
            font-weight: 700;
            border-bottom-color: var(--gold);
        }

        .container {
            width: min(1020px, 92%);
            margin: 0 auto;
        }

        .page-heading {
            text-align: center;
            padding: 36px 0 18px;
        }

        .page-heading h1 {
            margin: 0 0 8px;
            color: var(--burgundy);
            font-size: 2.3rem;
        }

        .page-heading p {
            margin: 0;
            color: var(--muted);
        }

        .category-buttons {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            margin: 22px 0 28px;
        }

        .btn-category {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 22px;
            border: 1.5px solid var(--gold);
            border-radius: 30px;
            background: #fff8eb;
            color: var(--burgundy);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-category:hover,
        .btn-category.active {
            background: var(--burgundy);
            color: #fff6e5;
            border-color: var(--gold);
        }

        .news-wrapper h2 {
            display: none;
        }

        .news-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
            padding-bottom: 48px;
        }

        .news-item {
            display: grid;
            grid-template-columns: 310px 1fr;
            gap: 22px;
            align-items: center;
            background: var(--card);
            border: 1.5px solid #d8be8d;
            border-radius: 16px;
            padding: 16px;
            box-shadow: 0 8px 22px rgba(63, 11, 17, 0.08);
        }

        .news-thumbnail {
            width: 100%;
            height: 195px;
            border-radius: 12px;
            overflow: hidden;
            background: #ede2cf;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .news-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .news-information {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
            min-width: 0;
            width: 100%;
        }

        .news-information small {
            background: var(--burgundy);
            color: var(--gold-soft);
            border: 1px solid rgba(201, 162, 95, 0.55);
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .news-information h3 {
            margin: 0;
            color: var(--burgundy-dark);
            font-size: 1.3rem;
        }

        .news-excerpt {
            margin: 0;
            color: var(--muted);
            font-size: 0.93rem;
            line-height: 1.55;
        }

        /* Tombol selengkapnya */

        .news-details {
            margin-top: 5px;
            width: 100%;
        }

        .news-details summary {
            display: inline-block;
            cursor: pointer;
            list-style: none;
            background: var(--burgundy);
            color: #fff6e5;
            border: 1px solid var(--gold);
            padding: 8px 18px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: 0.3s;
        }

        .news-details summary::-webkit-details-marker {
            display: none;
        }

        .news-details summary::after {
            content: " ↓";
        }

        .news-details summary:hover,
        .btn-close-details:hover {
            background: var(--burgundy-dark);
            color: var(--gold-soft);
        }

        /* Hilangkan tombol selengkapnya ketika dibuka */

        .news-details[open] > summary {
            display: none;
        }

        /* Deskripsi lengkap */

        .news-full {
            margin-top: 18px;
            margin-bottom: 0;
            color: var(--muted);
            font-size: 0.93rem;
            line-height: 1.7;
            text-align: justify;
            white-space: pre-line;
        }

        /* Tombol tutup di bagian paling bawah */

        .btn-close-details {
            display: inline-block;
            margin-top: 18px;
            cursor: pointer;
            background: var(--burgundy);
            color: #fff6e5;
            border: 1px solid var(--gold);
            padding: 8px 18px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: 0.3s;
        }

        .empty-news {
            background: var(--card);
            border: 1.5px dashed #d8be8d;
            border-radius: 14px;
            padding: 28px;
            text-align: center;
            color: var(--muted);
        }

        .footer {
            background: linear-gradient(180deg, var(--burgundy), var(--burgundy-dark));
            color: #fff6e5;
            border-top: 3px solid var(--gold);
            text-align: center;
            padding: 30px 0 20px;
        }

        .footer h3,
        .footer p {
            margin: 0 0 6px;
        }

        .footer h3 {
            color: var(--gold-soft);
        }

        .footer-bottom {
            margin-top: 14px;
            font-size: 0.82rem;
            opacity: 0.85;
        }

        @media (max-width: 780px) {
            .news-item {
                grid-template-columns: 1fr;
            }

            .news-thumbnail {
                height: 220px;
            }
        }

        @media (max-width: 480px) {
            .category-buttons {
                gap: 8px;
            }

            .btn-category {
                padding: 9px 17px;
                font-size: 0.85rem;
            }

            .page-heading h1 {
                font-size: 1.8rem;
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
                <a href="informasi.php">Informasi</a>
                <a href="budaya.php">Budaya</a>
                <a href="berita.php" class="active">Kegiatan dan Berita</a>
                <a href="galeri.php">Galeri</a>
                <a href="pendaftaran.php">Pendaftaran</a>
            </nav>

        </div>
    </header>

    <main class="container page-content">

        <div class="page-heading">
            <h1>Berita &amp; Kegiatan</h1>

            <p>
                Informasi terbaru seputar kegiatan dan budaya Sumatera Barat.
            </p>
        </div>

        <div class="category-buttons">

            <a href="berita.php?kategori=Berita"
               class="btn-category <?= $kategori === 'Berita' ? 'active' : '' ?>">

                <i class="fas fa-newspaper"></i>
                Berita

            </a>

            <a href="berita.php?kategori=Kegiatan"
               class="btn-category <?= $kategori === 'Kegiatan' ? 'active' : '' ?>">

                <i class="fas fa-calendar-alt"></i>
                Kegiatan

            </a>

        </div>

        <section class="news-wrapper">

            <h2><?= e($kategori) ?></h2>

            <?php if (count($berita) > 0): ?>

                <div class="news-list">

                    <?php foreach ($berita as $item): ?>

                        <article class="news-item">

                            <div class="news-thumbnail">

                                <?php
                                $folderAsset = __DIR__ . '/../asset/image/';

                                $namaFile = !empty($item['gambar'])
                                    ? basename((string) $item['gambar'])
                                    : 'icon-sumbar.jpeg';

                                if (!is_file($folderAsset . $namaFile)) {
                                    $namaFile = 'icon-sumbar.jpeg';
                                }

                                $srcFoto = '../asset/image/' . rawurlencode($namaFile);
                                ?>

                                <img
                                    src="<?= e($srcFoto) ?>"
                                    alt="<?= e($item['judul']) ?>"
                                    class="news-image">

                            </div>

                            <div class="news-information">

                                <small>
                                    <?= !empty($item['tanggal'])
                                        ? date('d M Y', strtotime($item['tanggal']))
                                        : '-' ?>
                                </small>

                                <h3>
                                    <?= e($item['judul']) ?>
                                </h3>

                                <?php if (!empty($item['isi'])): ?>

                                    <?php
                                    $isiLengkap = trim(strip_tags($item['isi']));
                                    $ringkas = $isiLengkap;

                                    if (strlen($ringkas) > 165) {
                                        $ringkas = substr($ringkas, 0, 165) . '...';
                                    }
                                    ?>

                                    <p class="news-excerpt">
                                        <?= e($ringkas) ?>
                                    </p>

                                    <?php if (strlen($isiLengkap) > 165): ?>

                                        <details class="news-details">

                                            <summary>Selengkapnya</summary>

                                            <p class="news-full">
                                                <?= e($isiLengkap) ?>
                                            </p>

                                            <button
                                                type="button"
                                                class="btn-close-details"
                                                onclick="this.closest('details').open = false">

                                                Tutup Selengkapnya ↑

                                            </button>

                                        </details>

                                    <?php endif; ?>

                                <?php endif; ?>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <p class="empty-news">
                    Belum ada <?= strtolower(e($kategori)) ?> yang tersedia.
                </p>

            <?php endif; ?>

        </section>

    </main>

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

    <script>
        document.querySelectorAll('.news-details').forEach(function(detail) {

            detail.addEventListener('toggle', function() {

                if (this.open) {

                    document.querySelectorAll('.news-details[open]').forEach(function(other) {

                        if (other !== detail) {
                            other.open = false;
                        }

                    });

                }

            });

        });
    </script>

</body>

</html>
