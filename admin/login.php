 <?php
require_once __DIR__ . '/../config/koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Dinonaktifkan sementara agar halaman login tetap bisa dibuka
// if (isset($_SESSION['admin'])) {
//     header('Location: index_admin.php');
//     exit;
// }


$allowedTypes = ['success', 'danger', 'warning', 'info'];
$pesan = null;
if (isset($_SESSION['pesan']) && is_array($_SESSION['pesan'])) {
    $tipe = $_SESSION['pesan']['tipe'] ?? 'info';
    if (!in_array($tipe, $allowedTypes, true)) {
        $tipe = 'info';
    }
    $teks = (string)($_SESSION['pesan']['teks'] ?? '');
    $pesan = ['tipe' => $tipe, 'teks' => $teks];
    unset($_SESSION['pesan']);
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Duta Budaya Sumatera Barat</title>
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <style>
        body.login-bg {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            background:
                linear-gradient(rgba(20, 12, 12, 0.45), rgba(20, 12, 12, 0.45)),
                url('../assets/img/rumah-gadang.jpg') center center / cover no-repeat fixed;
        }

        .login-card {
            background-color: #6e161e;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .login-subtitle {
            color: rgba(255, 255, 255, 0.85);
        }

        .btn-login-gold {
            background-color: #c9a25f;
            border-color: #c9a25f;
            color: #ffffff;
            font-weight: 600;
        }

        .btn-login-gold:hover,
        .btn-login-gold:focus {
            background-color: #b58f4e;
            border-color: #b58f4e;
            color: #ffffff;
        }
    </style>
</head>

<body class="login-bg">
    <div class="container" style="max-width: 400px;">
        <div class="card shadow-lg login-card">
            <div class="card-body p-4">
                <h3 class="text-center mb-1">Duta Budaya Sumbar</h3>
                <p class="text-center login-subtitle mb-4">Silakan login untuk melanjutkan</p>

                <?php if ($pesan !== null) : ?>
                    <div class="alert alert-<?= htmlspecialchars($pesan['tipe'], ENT_QUOTES, 'UTF-8') ?>" role="alert">
                        <?= htmlspecialchars($pesan['teks'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <form action="proses_login.php" method="post" autocomplete="off">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username"
                            name="username" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password"
                            name="password" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-login-gold w-100">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>