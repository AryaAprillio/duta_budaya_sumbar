
<?php
require_once __DIR__ . '/../config/koneksi.php';

$error = '';

function uploadBerkas($file, $jenis, $folder, $wajib = false) {
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        if ($wajib) throw new Exception("$jenis wajib diunggah.");
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5 * 1024 * 1024) {
        throw new Exception("$jenis gagal diunggah atau melebihi 5 MB.");
    }

    $format = [
        'cv' => ['pdf' => 'application/pdf'],
        'sertifikat' => [
            'pdf' => 'application/pdf',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png'
        ]
    ];

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);

    if (!isset($format[$jenis][$ext]) || $format[$jenis][$ext] !== $mime) {
        throw new Exception("Format $jenis tidak valid.");
    }

    $nama = bin2hex(random_bytes(16)) . ".$ext";

    if (!move_uploaded_file($file['tmp_name'], "$folder/$nama")) {
        throw new Exception("Gagal menyimpan $jenis.");
    }

    return $nama;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_lengkap'] ?? '');
    $jk = $_POST['jenis_kelamin'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $hp = trim($_POST['no_hp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $tersimpan = [];

    try {
        if (!$nama || !$jk || !$email || !$hp || !$alamat) {
            throw new Exception('Semua data diri wajib diisi.');
        }

        if (!in_array($jk, ['Laki-laki', 'Perempuan'], true)) {
            throw new Exception('Jenis kelamin tidak valid.');
        }

        if (strlen($nama) > 150 || strlen($email) > 150 || strlen($hp) > 20) {
            throw new Exception('Data yang dimasukkan terlalu panjang.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Format email tidak valid.');
        }

        $folder = __DIR__ . '/../uploads/pendaftaran';

        if (!is_dir($folder) || !is_writable($folder)) {
            throw new Exception('Folder upload tidak tersedia.');
        }

        $cv = uploadBerkas($_FILES['cv_file'] ?? null, 'cv', $folder, true);
        if ($cv) $tersimpan[] = $cv;

        $sertifikat = uploadBerkas($_FILES['sertifikat_file'] ?? null, 'sertifikat', $folder);
        if ($sertifikat) $tersimpan[] = $sertifikat;

        $stmt = $koneksi->prepare(
            "INSERT INTO pendaftaran
            (nama_lengkap, jenis_kelamin, email, no_hp, alamat,
             tanggal_daftar, status, cv_file, sertifikat_file)
            VALUES (?, ?, ?, ?, ?, NOW(), 'Menunggu', ?, ?)"
        );

        $stmt->execute([$nama, $jk, $email, $hp, $alamat, $cv, $sertifikat]);

        header('Location: pendaftaran_berhasil.php');
        exit;

    } catch (Throwable $e) {
        foreach ($tersimpan as $file) {
            if (is_file("$folder/$file")) unlink("$folder/$file");
        }

        error_log($e->getMessage());
        $error = $e instanceof PDOException
            ? 'Pendaftaran gagal disimpan. Silakan coba kembali.'
            : $e->getMessage();
    }
}
?>

<?php include 'header.php'; ?>

<main class="registration-main container">

    <section class="registration-hero">
        <span class="registration-label">DUTA BUDAYA SUMATERA BARAT</span>
        <h1>Formulir Pendaftaran</h1>
        <p>Lengkapi data diri dan unggah berkas persyaratan untuk mengikuti seleksi Duta Budaya Sumatera Barat.</p>
    </section>

    <section class="registration-form-card">
        <div class="form-heading">
            <span>FORMULIR CALON PESERTA</span>
            <h2>Data Diri dan Berkas Persyaratan</h2>
            <p>Silakan isi seluruh informasi dengan benar.</p>
        </div>

        <?php if ($error): ?>
            <div class="form-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="registration-form">

            <div class="registration-input-group">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap"
                    maxlength="150" placeholder="Masukkan nama lengkap"
                    value="<?= htmlspecialchars($_POST['nama_lengkap'] ?? '') ?>" required>
            </div>

            <div class="registration-input-group">
                <label for="jenis_kelamin">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="Laki-laki" <?= (($_POST['jenis_kelamin'] ?? '') === 'Laki-laki') ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="Perempuan" <?= (($_POST['jenis_kelamin'] ?? '') === 'Perempuan') ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>

            <div class="registration-input-group">
                <label for="email">Alamat Email</label>
                <input type="email" id="email" name="email" maxlength="150"
                    placeholder="Contoh: nama@email.com"
                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>

            <div class="registration-input-group">
                <label for="no_hp">Nomor WhatsApp</label>
                <input type="tel" id="no_hp" name="no_hp" maxlength="20"
                    placeholder="Masukkan nomor WhatsApp"
                    value="<?= htmlspecialchars($_POST['no_hp'] ?? '') ?>" required>
            </div>

            <div class="registration-input-group">
                <label for="alamat">Alamat Lengkap</label>
                <textarea id="alamat" name="alamat" rows="4"
                    placeholder="Masukkan alamat lengkap" required><?= htmlspecialchars($_POST['alamat'] ?? '') ?></textarea>
            </div>

            <div class="registration-upload-section">
                <h3>Berkas Persyaratan</h3>
                <p class="upload-description">Unggah berkas sesuai format yang ditentukan.</p>

                <div class="registration-input-group">
                    <label for="cv_file">CV / Daftar Riwayat Hidup <span class="required-label">Wajib</span></label>
                    <input type="file" id="cv_file" name="cv_file"
                        accept=".pdf,application/pdf" required>
                    <small>Format PDF, maksimal 5 MB.</small>
                </div>

                <div class="registration-input-group">
                    <label for="sertifikat_file">Sertifikat Pendukung <span class="optional-label">Opsional</span></label>
                    <input type="file" id="sertifikat_file" name="sertifikat_file"
                        accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png">
                    <small>Format PDF, JPG, atau PNG. Maksimal 5 MB.</small>
                </div>
            </div>

            <div class="form-notice">
                <strong>Perhatian:</strong> Pastikan data diri dan berkas yang diunggah sudah benar sebelum mengirimkan formulir.
            </div>

            <button type="submit" class="registration-submit-button">Kirim Pendaftaran</button>

            <a href="pendaftaran_dibuka.php" class="form-back-link">
                Kembali ke Informasi Pendaftaran
            </a>

        </form>
    </section>

</main>

<?php include 'footer.php'; ?>
