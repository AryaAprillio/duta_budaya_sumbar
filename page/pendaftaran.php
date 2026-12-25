
<?php
require_once __DIR__ . '/../config/koneksi.php';

// Mengambil status pendaftaran dari database
$stmt = $koneksi->prepare(
    "SELECT nilai FROM pengaturan
     WHERE nama_pengaturan = :nama
     LIMIT 1"
);

$stmt->execute(['nama' => 'status_pendaftaran']);
$status = $stmt->fetchColumn();

// Menentukan halaman berdasarkan status
if ($status === 'dibuka') {
    header("Location: pendaftaran_dibuka.php");
    exit;
}

header("Location: pendaftaran_belum_dibuka.php");
exit;
?>
