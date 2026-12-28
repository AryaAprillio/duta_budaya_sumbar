<?php
require_once __DIR__ . '/../config/koneksi.php';
// Ambil file panduan terbaru
$stmt = $koneksi->prepare(
    "SELECT nilai FROM pengaturan WHERE nama_pengaturan = ?"
);
$stmt->execute(['file_panduan']);
$filePanduan = $stmt->fetchColumn();

$pathPanduan = $filePanduan
    ? __DIR__ . '/../uploads/pendaftaran/' . basename($filePanduan)
    : null;

$linkPanduan = (
    $filePanduan &&
    basename($filePanduan) === $filePanduan &&
    is_file($pathPanduan)
)
    ? '../uploads/pendaftaran/' . rawurlencode($filePanduan)
    : null;


// Mengambil jadwal pendaftaran
$stmt = $koneksi->prepare(
    "SELECT nilai FROM pengaturan
WHERE nama_pengaturan = :nama
LIMIT 1"
);

$stmt->execute(['nama' => 'jadwal_pendaftaran']);
$jadwal = $stmt->fetchColumn();

// Mengambil informasi tambahan
$stmt = $koneksi->prepare(
    "SELECT nilai FROM pengaturan
WHERE nama_pengaturan = :nama
LIMIT 1"
);

$stmt->execute(['nama' => 'informasi_pendaftaran']);
$informasi = $stmt->fetchColumn();
?>

<?php include 'header.php'; ?>

<main class="registration-main container">

    <!-- BANNER PENDAFTARAN -->
    <section class="registration-hero">
        <span class="registration-label">
            DUTA BUDAYA SUMATERA BARAT
        </span>

        <h1>Jadilah Bagian dari Pelestarian Budaya Sumatera Barat</h1>

        <p>
            Saatnya tunjukkan kepedulian, kreativitas, dan semangatmu
            untuk memperkenalkan kekayaan budaya Sumatera Barat.
        </p>
    </section>


    <!-- INFORMASI PENDAFTARAN -->
    <section class="registration-open-card">

        <div class="registration-icon">
            <img src="../asset/image/rumah_gadang.png"
                alt="Rumah Gadang">
        </div>

        <span class="registration-open-label">
            INFORMASI PENDAFTARAN
        </span>

        <h2>Pendaftaran Sedang Dibuka!</h2>

        <p>
            Kesempatan untuk menjadi bagian dari Duta Budaya
            Sumatera Barat telah tersedia. Silakan baca informasi
            dan persyaratan sebelum mengisi formulir.
        </p>

        <?php if (!empty($jadwal)): ?>
            <div class="registration-schedule">
                <span>Jadwal Pendaftaran</span>
                <strong>
                    <?= htmlspecialchars($jadwal, ENT_QUOTES, 'UTF-8') ?>
                </strong>
            </div>
        <?php endif; ?>

        <?php if (!empty($informasi)): ?>
            <div class="registration-extra-info">
                <?= nl2br(htmlspecialchars($informasi, ENT_QUOTES, 'UTF-8')) ?>
            </div>
        <?php endif; ?>

    </section>


    <!-- PERSYARATAN -->
    <section class="registration-requirements">

        <div class="registration-section-heading">
            <span>01</span>
            <div>
                <h2>Persyaratan Pendaftaran</h2>
                <p>Hal-hal yang perlu dipersiapkan oleh calon peserta.</p>
            </div>
        </div>

        <div class="requirement-list">

            <div class="requirement-item">
                <span class="requirement-number">01</span>
                <p>Merupakan generasi muda yang memiliki kepedulian terhadap budaya Sumatera Barat.</p>
            </div>

            <div class="requirement-item">
                <span class="requirement-number">02</span>
                <p>Memiliki minat dan semangat untuk mempelajari serta melestarikan budaya daerah.</p>
            </div>

            <div class="requirement-item">
                <span class="requirement-number">03</span>
                <p>Bersedia mengikuti seluruh tahapan seleksi yang telah ditentukan oleh panitia.</p>
            </div>

            <div class="requirement-item">
                <span class="requirement-number">04</span>
                <p>Mengisi formulir pendaftaran dengan data yang benar dan lengkap.</p>
            </div>

        </div>

        <p class="requirement-note">
            Catatan: Dan siap nantinya untuk mengikuti wawancara secara langsung di lokasi 
            yang ditentukan.
        </p>

    </section>


    <!-- PANDUAN PENDAFTARAN -->
    <section class="registration-guide">

        <div class="registration-section-heading">
            <span>02</span>
            <div>
                <h2>Panduan Pendaftaran</h2>
                <p>Pelajari panduan sebelum melakukan pendaftaran.</p>
            </div>
        </div>

        <div class="guide-card">
            <div class="guide-icon">PDF</div>

            <div class="guide-content">
                <h3>Panduan Pendaftaran Duta Budaya</h3>
                <p>
                    Silakan unduh dan baca panduan pendaftaran
                    untuk mengetahui informasi lebih lanjut.
                </p>
            </div>

            <?php if ($linkPanduan): ?>
                <a href="<?= htmlspecialchars($linkPanduan, ENT_QUOTES, 'UTF-8') ?>"
                    class="guide-button" target="_blank" rel="noopener">
                    Download Panduan Pendaftaran
                </a>
            <?php else: ?>
                <p class="text-muted">
                    Panduan pendaftaran belum tersedia.
                </p>
            <?php endif; ?>
        </div>

    </section>


    <!-- TOMBOL PENDAFTARAN -->
    <section class="registration-cta">

        <span>SIAP MENJADI BAGIAN DARI KAMI?</span>

        <h2>Mulai Perjalananmu Bersama Duta Budaya</h2>

        <p>
            Lengkapi formulir pendaftaran dan jadilah bagian
            dari generasi pelestari budaya Sumatera Barat.
        </p>

        <a href="formulir_pendaftaran.php"
            class="registration-button">
            Daftar Sekarang
        </a>

    </section>

</main>

<?php include 'footer.php'; ?>