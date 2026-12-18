<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kosongkan seluruh data session
$_SESSION = [];

// Hapus cookie session jika aktif
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Hancurkan session di server
session_destroy();

// Mulai session baru khusus untuk menampilkan pesan logout di login.php
session_start();
$_SESSION['pesan'] = [
    'tipe' => 'success',
    'teks' => 'Anda telah logout.',
];

header('Location: login.php');
exit;