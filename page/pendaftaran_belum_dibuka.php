<?php
require_once __DIR__ . '/../config/koneksi.php';

$stmt = $koneksi->prepare(
    "SELECT nilai FROM pengaturan
     WHERE nama_pengaturan = :nama
     LIMIT 1"
);
$stmt->execute(['nama' => 'jadwal_pendaftaran']);
$jadwal = $stmt->fetchColumn();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran | Duta Budaya Sumbar</title>
    <link rel="stylesheet" href="../asset/css/style.css">
</head>
<body class="registration-page">

<?php include 'header.php'; ?>

<main class="registration-main container">

    <section class="registration-hero">
        <span class="registration-label">DUTA BUDAYA SUMATERA BARAT</span>

        <h1>Wujudkan Peranmu dalam Melestarikan Budaya</h1>

        <p>
            Jadilah bagian dari generasi muda yang peduli,
            mengenal, dan memperkenalkan kekayaan budaya
            Sumatera Barat.
        </p>
    </section>

    <section class="registration-status-card">

        <div class="status-icon">✦</div>

        <span class="status-label">INFORMASI PENDAFTARAN</span>

        <h2>Pendaftaran Belum Dibuka</h2>

        <p>
            Terima kasih atas antusiasme kamu untuk bergabung
            bersama Duta Budaya Sumatera Barat. Saat ini
            pendaftaran belum dibuka.
        </p>

        <?php if (!empty($jadwal)): ?>
            <div class="registration-schedule">
                <span>Jadwal Pendaftaran</span>
                <strong><?= htmlspecialchars($jadwal, ENT_QUOTES, 'UTF-8') ?></strong>
            </div>
        <?php endif; ?>

        <a href="../index.php" class="registration-button">
            Kembali ke Beranda
        </a>

    </section>

    <div class="registration-note">
        <span>✦</span>
        Terus ikuti informasi resmi Duta Budaya Sumatera Barat.
    </div>

</main>

<?php include 'footer.php'; ?>