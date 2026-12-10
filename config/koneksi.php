
<?php

$host = "localhost";
$dbname = "duta_budaya_sumbar";
$username = "root";
$password = ""; // Sesuaikan jika MySQL menggunakan password

try {

    $koneksi = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $koneksi->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $koneksi->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {

    error_log("Database connection error: " . $e->getMessage());

    exit("Koneksi database gagal. Periksa konfigurasi database.");

}
