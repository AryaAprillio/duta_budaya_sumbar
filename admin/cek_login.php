
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin']) || !is_array($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
