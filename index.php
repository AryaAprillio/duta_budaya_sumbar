<?php
require_once __DIR__ . '/config/koneksi.php';

// Mengambil konten welcome banner
$stmtWelcome = $koneksi->prepare(
    "SELECT judul, isi FROM konten_beranda
     WHERE bagian = :bagian LIMIT 1"
);
$stmtWelcome->execute(['bagian' => 'welcome']);
$welcome = $stmtWelcome->fetch();

// Mengambil berita terbaru
$stmtBerita = $koneksi->query(
    "SELECT id_berita, judul, kategori, gambar, isi, tanggal
     FROM berita
     ORDER BY tanggal DESC, id_berita DESC
     LIMIT 3"
);
$berita = $stmtBerita->fetchAll();

// Mengambil informasi budaya
$stmtBudaya = $koneksi->query(
    "SELECT id_budaya, nama_budaya, jenis_budaya, gambar, deskripsi
     FROM budaya
     ORDER BY id_budaya DESC
     LIMIT 4"
);
$budaya = $stmtBudaya->fetchAll();

// Mengambil data galeri
$stmtGaleri = $koneksi->query(
    "SELECT id_galeri, judul, gambar, keterangan
     FROM galeri
     ORDER BY id_galeri DESC
     LIMIT 6"
);
$galeri = $stmtGaleri->fetchAll();

// Mengamankan output HTML
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda | Duta Budaya Sumatera Barat</title>
    <link rel="stylesheet" href="asset/css/style.css">
</head>

<body>

<!-- NAVBAR -->
<header class="navbar">
    <div class="container navbar-content">
        <a href="index.php" class="brand">DUTA BUDAYA SUMATERA BARAT</a>

        <nav class="nav-menu">
            <a href="index.php" class="active">Beranda</a>
            <a href="#informasi">Informasi</a>
            <a href="page/budaya.php">Budaya</a>
            <a href="page/berita.php">Berita dan Kegiatan</a>
            <a href="#galeri">Galeri</a>
            <a href="page/pendaftaran.php">Pendaftaran</a>
        </nav>
    </div>
</header>

<main class="container main-content">

    <!-- WELCOME BANNER -->
    <section class="welcome-banner">
        <div class="welcome-text">
            <span class="welcome-label">WEBSITE RESMI</span>

            <h1>
                <?= e($welcome['judul'] ?? 'Duta Budaya Sumatera Barat') ?>
            </h1>

            <p>
                <?= e($welcome['isi'] ?? 'Mengenal dan melestarikan budaya Sumatera Barat.') ?>
            </p>

            <a href="#informasi" class="btn-primary">
                Jelajahi Website
            </a>
        </div>
    </section>

    <!-- INFORMASI WEBSITE -->
    <section id="informasi" class="information-section">
        <div class="section-heading">
            <h2>Informasi Website</h2>
            <p>Temukan berbagai informasi mengenai Duta Budaya Sumatera Barat.</p>
        </div>

        <div class="card-container">
            <article class="info-card">
                <div class="card-icon">📰</div>
                <h3>Profil Duta Budaya</h3>
                <p>Kenali sejarah, visi, misi, dan perjalanan Duta Budaya Sumatera Barat.</p>
                <a href="page/profil.php">Selengkapnya →</a>
            </article>

            <article class="info-card">
                <div class="card-icon">📰</div>
                <h3>Berita dan Kegiatan</h3>
                <p>Dapatkan informasi terbaru mengenai kegiatan Duta Budaya.</p>
                <a href="page/berita.php">Selengkapnya →</a>
            </article>

            <article class="info-card">
                <div class="card-icon">📷</div>
                <h3>Budaya Sumatera Barat</h3>
                <p>Jelajahi kekayaan tradisi, kesenian, adat, dan budaya Minangkabau.</p>
                <a href="page/budaya.php">Selengkapnya →</a>
            </article>

            <article class="info-card">
                <div class="card-icon">📰</div>
                <h3>Pendaftaran</h3>
                <p>Temukan informasi persyaratan dan proses pendaftaran Duta Budaya.</p>
                <a href="page/pendaftaran.php">Selengkapnya →</a>
            </article>
        </div>
    </section>

    <!-- BERITA TERBARU -->
    <section class="dynamic-section" id="berita">
        <div class="section-heading">
            <h2>Berita dan Kegiatan Terbaru</h2>
            <p>Informasi terbaru Duta Budaya Sumatera Barat.</p>
        </div>

        <div class="content-grid">
            <?php if ($berita): ?>
                <?php foreach ($berita as $item): ?>
                    <article class="content-card">
                        <?php if (!empty($item['gambar'])): ?>
                            <img
                                src="<?= e($item['gambar']) ?>"
                                alt="<?= e($item['judul']) ?>"
                                class="content-image"
                            >
                        <?php else: ?>
                            <div class="image-placeholder">📷</div>
                        <?php endif; ?>

                        <div class="content-card-body">
                            <span class="category"><?= e($item['kategori']) ?></span>
                            <h3><?= e($item['judul']) ?></h3>
                            <p><?= e($item['isi']) ?></p>
                            <small><?= e($item['tanggal']) ?></small>

                            <a href="page/detail_berita.php?id=<?= (int) $item['id_berita'] ?>">
                                Baca Selengkapnya →
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Belum ada berita yang tersedia.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- INFORMASI BUDAYA -->
    <section class="dynamic-section" id="budaya">
        <div class="section-heading">
            <h2>Budaya Sumatera Barat</h2>
            <p>Mengenal kekayaan budaya daerah Sumatera Barat.</p>
        </div>

        <div class="content-grid">
            <?php if ($budaya): ?>
                <?php foreach ($budaya as $item): ?>
                    <article class="content-card">
                        <?php if (!empty($item['gambar'])): ?>
                            <img
                                src="<?= e($item['gambar']) ?>"
                                alt="<?= e($item['nama_budaya']) ?>"
                                class="content-image"
                            >
                        <?php else: ?>
                            <div class="image-placeholder">📷</div>
                        <?php endif; ?>

                        <div class="content-card-body">
                            <span class="category"><?= e($item['jenis_budaya']) ?></span>
                            <h3><?= e($item['nama_budaya']) ?></h3>
                            <p><?= e($item['deskripsi']) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Belum ada informasi budaya.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- GALERI -->
    <section class="dynamic-section" id="galeri">
        <div class="section-heading">
            <h2>Galeri Kegiatan</h2>
            <p>Dokumentasi kegiatan Duta Budaya Sumatera Barat.</p>
        </div>

        <div class="gallery-grid">
            <?php if ($galeri): ?>
                <?php foreach ($galeri as $item): ?>
                    <article class="gallery-card">
                        <?php if (!empty($item['gambar'])): ?>
                            <img
                                src="<?= e($item['gambar']) ?>"
                                alt="<?= e($item['judul']) ?>"
                            >
                        <?php else: ?>
                            <div class="image-placeholder">📷</div>
                        <?php endif; ?>

                        <h3><?= e($item['judul']) ?></h3>
                        <p><?= e($item['keterangan']) ?></p>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Belum ada foto galeri.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- PENDAFTARAN -->
    <section class="registration-section" id="pendaftaran">
        <h2>Ingin Menjadi Duta Budaya?</h2>
        <p>
            Dapatkan informasi mengenai persyaratan dan proses pendaftaran
            Duta Budaya Sumatera Barat.
        </p>

        <a href="page/pendaftaran.php" class="btn-primary">
            Informasi Pendaftaran
        </a>
    </section>

</main>

<!-- FOOTER -->
<footer class="footer">
    <div class="container footer-content">
        <h3>Duta Budaya Sumatera Barat</h3>

        <p>
            Wadah informasi dan pengenalan kebudayaan Sumatera Barat.
        </p>

        <div class="footer-bottom">
            &copy; <?= date('Y') ?> Duta Budaya Sumatera Barat.
            Seluruh hak cipta dilindungi.
        </div>
    </div>
</footer>

</body>
</html>

<?php
require_once __DIR__ . '/config/koneksi.php';

// Mengambil konten welcome banner
$stmtWelcome = $koneksi->prepare(
    "SELECT judul, isi FROM konten_beranda
     WHERE bagian = :bagian LIMIT 1"
);
$stmtWelcome->execute(['bagian' => 'welcome']);
$welcome = $stmtWelcome->fetch();

// Mengambil berita terbaru
$stmtBerita = $koneksi->query(
    "SELECT id_berita, judul, kategori, gambar, isi, tanggal
     FROM berita
     ORDER BY tanggal DESC, id_berita DESC
     LIMIT 3"
);
$berita = $stmtBerita->fetchAll();

// Mengambil informasi budaya
$stmtBudaya = $koneksi->query(
    "SELECT id_budaya, nama_budaya, jenis_budaya, gambar, deskripsi
     FROM budaya
     ORDER BY id_budaya DESC
     LIMIT 4"
);
$budaya = $stmtBudaya->fetchAll();

// Mengambil data galeri
$stmtGaleri = $koneksi->query(
    "SELECT id_galeri, judul, gambar, keterangan
     FROM galeri
     ORDER BY id_galeri DESC
     LIMIT 6"
);
$galeri = $stmtGaleri->fetchAll();

// Mengamankan output HTML
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berandaaa | Duta Budaya Sumatera Barat</title>
    <link rel="stylesheet" href="asset/css/style.css">
</head>

<body>

<!-- NAVBAR -->
<header class="navbar">
    <div class="container navbar-content">
        <a href="index.php" class="brand">DUTA BUDAYA SUMBAR PNP</a>

        <nav class="nav-menu">
            <a href="index.php" class="active">Beranda</a>
            <a href="#informasi">Informasi</a>
            <a href="page/budaya.php">Budaya</a>
            <a href="page/berita.php">Berita dan Kegiatan</a>
            <a href="#galeri">Galeri</a>
            <a href="page/pendaftaran.php">Pendaftaran</a>
        </nav>
    </div>
</header>

<main class="container main-content">

    <!-- WELCOME BANNER -->
    <section class="welcome-banner">
        <div class="welcome-text">
            <span class="welcome-label">WEBSITE RESMI</span>

            <h1>
                <?= e($welcome['judul'] ?? 'Duta Budaya Sumatera Barat') ?>
            </h1>

            <p>
                <?= e($welcome['isi'] ?? 'Mengenal dan melestarikan budaya Sumatera Barat.') ?>
            </p>

            <a href="#informasi" class="btn-primary">
                Jelajahi Website
            </a>
        </div>
    </section>

    <!-- INFORMASI WEBSITE -->
    <section id="informasi" class="information-section">
        <div class="section-heading">
            <h2>Informasi Website</h2>
            <p>Temukan berbagai informasi mengenai Duta Budaya Sumatera Barat.</p>
        </div>

        <div class="card-container">
            <article class="info-card">
                <div class="card-icon">📰</div>
                <h3>Profil Duta Budaya</h3>
                <p>Kenali sejarah, visi, misi, dan perjalanan Duta Budaya Sumatera Barat.</p>
                <a href="page/profil.php">Selengkapnya →</a>
            </article>

            <article class="info-card">
                <div class="card-icon">📰</div>
                <h3>Berita dan Kegiatan</h3>
                <p>Dapatkan informasi terbaru mengenai kegiatan Duta Budaya.</p>
                <a href="page/berita.php">Selengkapnya →</a>
            </article>

            <article class="info-card">
                <div class="card-icon">📷</div>
                <h3>Budaya Sumatera Barat</h3>
                <p>Jelajahi kekayaan tradisi, kesenian, adat, dan budaya Minangkabau.</p>
                <a href="page/budaya.php">Selengkapnya →</a>
            </article>

            <article class="info-card">
                <div class="card-icon">📰</div>
                <h3>Pendaftaran</h3>
                <p>Temukan informasi persyaratan dan proses pendaftaran Duta Budaya.</p>
                <a href="page/pendaftaran.php">Selengkapnya →</a>
            </article>
        </div>
    </section>

    <!-- BERITA TERBARU -->
    <section class="dynamic-section" id="berita">
        <div class="section-heading">
            <h2>Berita dan Kegiatan Terbaru</h2>
            <p>Informasi terbaru Duta Budaya Sumatera Barat.</p>
        </div>

        <div class="content-grid">
            <?php if ($berita): ?>
                <?php foreach ($berita as $item): ?>
                    <article class="content-card">
                        <?php if (!empty($item['gambar'])): ?>
                            <img
                                src="<?= e($item['gambar']) ?>"
                                alt="<?= e($item['judul']) ?>"
                                class="content-image"
                            >
                        <?php else: ?>
                            <div class="image-placeholder">📷</div>
                        <?php endif; ?>

                        <div class="content-card-body">
                            <span class="category"><?= e($item['kategori']) ?></span>
                            <h3><?= e($item['judul']) ?></h3>
                            <p><?= e($item['isi']) ?></p>
                            <small><?= e($item['tanggal']) ?></small>

                            <a href="page/detail_berita.php?id=<?= (int) $item['id_berita'] ?>">
                                Baca Selengkapnya →
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Belum ada berita yang tersedia.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- INFORMASI BUDAYA -->
    <section class="dynamic-section" id="budaya">
        <div class="section-heading">
            <h2>Budaya Sumatera Barat</h2>
            <p>Mengenal kekayaan budaya daerah Sumatera Barat.</p>
        </div>

        <div class="content-grid">
            <?php if ($budaya): ?>
                <?php foreach ($budaya as $item): ?>
                    <article class="content-card">
                        <?php if (!empty($item['gambar'])): ?>
                            <img
                                src="<?= e($item['gambar']) ?>"
                                alt="<?= e($item['nama_budaya']) ?>"
                                class="content-image"
                            >
                        <?php else: ?>
                            <div class="image-placeholder">📷</div>
                        <?php endif; ?>

                        <div class="content-card-body">
                            <span class="category"><?= e($item['jenis_budaya']) ?></span>
                            <h3><?= e($item['nama_budaya']) ?></h3>
                            <p><?= e($item['deskripsi']) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Belum ada informasi budaya.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- GALERI -->
    <section class="dynamic-section" id="galeri">
        <div class="section-heading">
            <h2>Galeri Kegiatan</h2>
            <p>Dokumentasi kegiatan Duta Budaya Sumatera Barat.</p>
        </div>

        <div class="gallery-grid">
            <?php if ($galeri): ?>
                <?php foreach ($galeri as $item): ?>
                    <article class="gallery-card">
                        <?php if (!empty($item['gambar'])): ?>
                            <img
                                src="<?= e($item['gambar']) ?>"
                                alt="<?= e($item['judul']) ?>"
                            >
                        <?php else: ?>
                            <div class="image-placeholder">📷</div>
                        <?php endif; ?>

                        <h3><?= e($item['judul']) ?></h3>
                        <p><?= e($item['keterangan']) ?></p>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Belum ada foto galeri.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- PENDAFTARAN -->
    <section class="registration-section" id="pendaftaran">
        <h2>Ingin Menjadi Duta Budaya?</h2>
        <p>
            Dapatkan informasi mengenai persyaratan dan proses pendaftaran
            Duta Budaya Sumatera Barat.
        </p>

        <a href="page/pendaftaran.php" class="btn-primary">
            Informasi Pendaftaran
        </a>
    </section>

</main>

<!-- FOOTER -->
<footer class="footer">
    <div class="container footer-content">
        <h3>Duta Budaya Sumatera Barat</h3>

        <p>
            Wadah informasi dan pengenalan kebudayaan Sumatera Barat.
        </p>

        <div class="footer-bottom">
            &copy; <?= date('Y') ?> Duta Budaya Sumatera Barat.
            Seluruh hak cipta dilindungi.
        </div>
    </div>
</footer>

</body>
</html>
