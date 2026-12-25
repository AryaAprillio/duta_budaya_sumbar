<?php
require_once __DIR__ . '/../config/koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Wajib login sebelum masuk halaman admin
if (!isset($_SESSION['admin']) || !is_array($_SESSION['admin'])) {
    $_SESSION['pesan'] = [
        'tipe' => 'warning',
        'teks' => 'Silakan login terlebih dahulu.',
    ];
    header('Location: login.php');
    exit;
}

$adminUsername = (string)($_SESSION['admin']['username'] ?? 'Admin');

// Ambil ringkasan data (aman untuk PDO maupun MySQLi)
$counts = [
    'anggota'     => 0,
    'berita'      => 0,
    'budaya'      => 0,
    'buku'        => 0,
    'galeri'      => 0,
    'pendaftaran' => 0,
];

$db = $pdo ?? $koneksi ?? null;

if ($db instanceof PDO) {
    foreach (array_keys($counts) as $table) {
        try {
            $stmt = $db->query("SELECT COUNT(*) FROM `{$table}`");
            $counts[$table] = (int)$stmt->fetchColumn();
        } catch (Throwable $e) {
            $counts[$table] = 0;
        }
    }
} elseif ($db instanceof mysqli) {
    foreach (array_keys($counts) as $table) {
        $res = @$db->query("SELECT COUNT(*) AS total FROM `{$table}`");
        if ($res) {
            $row = $res->fetch_assoc();
            $counts[$table] = (int)($row['total'] ?? 0);
        }
    }
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin | Duta Budaya Sumatera Barat</title>
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <style>
        html,
        body {
            background-color: #ffffff !important;
            min-height: 100vh;
            margin: 0;
        }
    </style>
</head>

<body class="bg-white">
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #6e161e;">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="index_admin.php">
                Admin Duta Budaya Sumbar
            </a>
            <div class="d-flex align-items-center gap-3">
                <span class="text-light small">
                    Login sebagai: <strong><?= htmlspecialchars($adminUsername, ENT_QUOTES, 'UTF-8') ?></strong>
                </span>
                <a href="../index.php" class="btn btn-outline-light btn-sm">Lihat Web</a>
                <a href="logout.php" class="btn btn-warning btn-sm">Logout</a>
                <a href="pengaturan_pendaftaran.php" class="btn btn-danger">
                    Pengaturan Pendaftaran
                </a>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <div class="mb-4">
            <h1 class="h4 mb-1">Dashboard Admin</h1>
            <p class="text-muted mb-0">Ringkasan data pada database <code>Duta Budaya Sumbar</code>.</p>
        </div>

        <div class="row g-3 mb-4">
            <?php
            $cards = [
                'anggota'     => 'Anggota',
                'berita'      => 'Berita',
                'budaya'      => 'Budaya',
                'buku'        => 'Buku',
                'galeri'      => 'Galeri',
                'pendaftaran' => 'Pendaftaran',
            ];
            foreach ($cards as $key => $label) :
            ?>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="card bg-white border shadow-sm h-100">
                        <div class="card-body text-center">
                            <div class="text-muted small"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></div>
                            <div class="fs-4 fw-bold mt-1"><?= (int)$counts[$key] ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="card bg-white border shadow-sm">
            <div class="card-body">
                <h2 class="h6 mb-3">Menu Cepat</h2>
                <div class="d-flex flex-wrap gap-2">
                    <a href="../page/berita.php" class="btn btn-outline-secondary btn-sm">Halaman Berita</a>
                    <a href="../page/budaya.php" class="btn btn-outline-secondary