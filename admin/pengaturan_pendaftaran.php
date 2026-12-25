
<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/cek_login.php';

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$db = $koneksi;
$folder = __DIR__ . '/../uploads/pendaftaran/';
$pesan = $_SESSION['pesan_pengaturan'] ?? '';
unset($_SESSION['pesan_pengaturan']);

// Ambil pengaturan
$stmt = $db->query("SELECT nama_pengaturan, nilai FROM pengaturan");
$data = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$status = $data['status_pendaftaran'] ?? 'ditutup';
$jadwal = $data['jadwal_pendaftaran'] ?? '';
$fileLama = $data['file_panduan'] ?? '';

if (empty($_SESSION['csrf_pengaturan'])) {
    $_SESSION['csrf_pengaturan'] = bin2hex(random_bytes(32));
}

// Proses penyimpanan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_pengaturan'], $_POST['csrf_token'] ?? '')) {
        exit('Permintaan tidak valid.');
    }

    $statusBaru = $_POST['status_pendaftaran'] ?? '';
    $jadwalBaru = trim($_POST['jadwal_pendaftaran'] ?? '');
    $file = $_FILES['file_panduan'] ?? null;
    $fileBaru = null;

    if (!in_array($statusBaru, ['dibuka', 'ditutup'], true)) {
        $_SESSION['pesan_pengaturan'] = 'Status pendaftaran tidak valid.';
    } else {
        try {
            // Validasi dan upload PDF jika ada file baru
            if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
                if ($file['error'] !== UPLOAD_ERR_OK ||
                    $file['size'] > 5 * 1024 * 1024 ||
                    (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']) !== 'application/pdf') {
                    throw new RuntimeException('File harus PDF dan maksimal 5 MB.');
                }

                if (!is_dir($folder) && !mkdir($folder, 0755, true)) {
                    throw new RuntimeException('Folder upload gagal dibuat.');
                }

                $fileBaru = 'panduan_' . bin2hex(random_bytes(12)) . '.pdf';

                if (!move_uploaded_file($file['tmp_name'], $folder . $fileBaru)) {
                    throw new RuntimeException('Upload file gagal.');
                }
            }

            $db->beginTransaction();

            $pengaturan = [
                'status_pendaftaran' => $statusBaru,
                'jadwal_pendaftaran' => $jadwalBaru
            ];

            if ($fileBaru !== null) {
                $pengaturan['file_panduan'] = $fileBaru;
            }

            $cek = $db->prepare(
                "SELECT id_pengaturan FROM pengaturan WHERE nama_pengaturan = ?"
            );
            $update = $db->prepare(
                "UPDATE pengaturan SET nilai = ? WHERE nama_pengaturan = ?"
            );
            $insert = $db->prepare(
                "INSERT INTO pengaturan (nama_pengaturan, nilai) VALUES (?, ?)"
            );

            foreach ($pengaturan as $nama => $nilai) {
                $cek->execute([$nama]);

                if ($cek->fetch()) {
                    $update->execute([$nilai, $nama]);
                } else {
                    $insert->execute([$nama, $nilai]);
                }
            }

            $db->commit();

            // Hapus file lama setelah database berhasil diperbarui
            if ($fileBaru && $fileLama &&
                basename($fileLama) === $fileLama &&
                is_file($folder . $fileLama)) {
                unlink($folder . $fileLama);
            }

            $_SESSION['pesan_pengaturan'] = 'Pengaturan berhasil disimpan.';
        } catch (Throwable $error) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            if ($fileBaru && is_file($folder . $fileBaru)) {
                unlink($folder . $fileBaru);
            }

            error_log($error->getMessage());
            $_SESSION['pesan_pengaturan'] = $error instanceof RuntimeException
                ? $error->getMessage()
                : 'Pengaturan gagal disimpan.';
        }
    }

    header('Location: pengaturan_pendaftaran.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengaturan Pendaftaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width:750px">
        <div class="card-body p-4">
            <h3 class="mb-4">Pengaturan Pendaftaran</h3>

            <?php if ($pesan): ?>
                <div class="alert alert-info"><?= e($pesan) ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token"
                       value="<?= e($_SESSION['csrf_pengaturan']) ?>">

                <div class="mb-3">
                    <label class="form-label">Status Pendaftaran</label>
                    <select name="status_pendaftaran" class="form-select" required>
                        <option value="dibuka" <?= $status === 'dibuka' ? 'selected' : '' ?>>
                            Buka Pendaftaran
                        </option>
                        <option value="ditutup" <?= $status === 'ditutup' ? 'selected' : '' ?>>
                            Tutup Pendaftaran
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jadwal Pendaftaran</label>
                    <input type="text" name="jadwal_pendaftaran"
                           class="form-control" value="<?= e($jadwal) ?>"
                           placeholder="Contoh: 1 Januari - 31 Januari 2027">
                </div>

                <div class="mb-3">
                    <label class="form-label">File Panduan Pendaftaran (PDF)</label>

                    <?php if ($fileLama && basename($fileLama) === $fileLama && is_file($folder . $fileLama)): ?>
                        <p>
                            <a href="../uploads/pendaftaran/<?= rawurlencode($fileLama) ?>"
                               target="_blank">Lihat panduan saat ini</a>
                        </p>
                    <?php else: ?>
                        <p class="text-muted">Belum ada file panduan.</p>
                    <?php endif; ?>

                    <input type="file" name="file_panduan"
                           class="form-control" accept=".pdf,application/pdf">
                    <small class="text-muted">PDF maksimal 5 MB. Kosongkan jika tidak ingin mengganti file.</small>
                </div>

                <button type="submit" class="btn btn-danger">Simpan Pengaturan</button>
                <a href="index_admin.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
