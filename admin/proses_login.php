<?php
require_once __DIR__ . '/../config/koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    $_SESSION['pesan'] = ['tipe' => 'warning', 'teks' => 'Username dan password wajib diisi.'];
    header('Location: login.php');
    exit;
}

$db = $pdo ?? $koneksi ?? null;
if (!$db instanceof PDO) {
    $_SESSION['pesan'] = ['tipe' => 'danger', 'teks' => 'Koneksi PDO tidak ditemukan.'];
    header('Location: login.php');
    exit;
}

$stmt = $db->prepare('SELECT id_admin, username, password FROM admin WHERE username = :username LIMIT 1');
$stmt->execute(['username' => $username]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

// Kompatibel dengan password hash maupun plaintext lama di tabel admin
$passwordValid = $admin && (
    password_verify($password, $admin['password']) ||
    hash_equals((string)$admin['password'], $password)
);

if ($passwordValid) {
    session_regenerate_id(true);
    $_SESSION['admin'] = [
        'id_admin' => $admin['id_admin'],
        'username' => $admin['username'],
    ];
    header('Location: index_admin.php');
    exit;
}

$_SESSION['pesan'] = ['tipe' => 'danger', 'teks' => 'Username atau password salah.'];
header('Location: login.php');
exit;