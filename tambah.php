<?php
/**
 * File        : tambah.php
 * Deskripsi   : Halaman Create (Tambah Data Peserta Event).
 *               Menerapkan Advance Form (fieldset, legend, text, number, date,
 *               time, hidden, radio, checkbox, select, datalist, required, POST)
 *               dan menggabungkan array checkbox fasilitas dengan implode(", ", ...).
 */

require_once 'koneksi.php';

// Proteksi session panitia
wajibLogin();

$pesan_error = '';

// Menyimpan input lama jika terjadi validasi gagal
$kode_tiket = trim($_POST['kode_tiket'] ?? '');
$nama_peserta = trim($_POST['nama_peserta'] ?? '');
$instansi = trim($_POST['instansi'] ?? '');
$jumlah_tiket = (int) ($_POST['jumlah_tiket'] ?? 1);
$jenis_peserta = trim($_POST['jenis_peserta'] ?? 'Mahasiswa');
$fasilitas_terpilih = isset($_POST['fasilitas']) && is_array($_POST['fasilitas']) ? $_POST['fasilitas'] : [];
$tanggal_daftar = trim($_POST['tanggal_daftar'] ?? date('Y-m-d'));
$jam_sesi = trim($_POST['jam_sesi'] ?? '08:00');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validasi seluruh kolom wajib
    if (
        $kode_tiket === '' ||
        $nama_peserta === '' ||
        $instansi === '' ||
        $jumlah_tiket < 1 ||
        $jenis_peserta === '' ||
        $tanggal_daftar === '' ||
        $jam_sesi === ''
    ) {
        $pesan_error = 'Semua field bertanda wajib harus diisi dengan benar.';
    } else {
        // Menggabungkan array checkbox fasilitas menjadi string dengan implode(", ", ...)
        $fasilitas_string = !empty($fasilitas_terpilih)
            ? implode(', ', $fasilitas_terpilih)
            : 'Tanpa Fasilitas Tambahan';

        // Menyiapkan query INSERT menggunakan prepared statement
        $sql = 'INSERT INTO peserta_event 
                (kode_tiket, nama_peserta, instansi, jumlah_tiket, jenis_peserta, fasilitas, tanggal_daftar, jam_sesi)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)';

        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param(
            'sssissss',
            $kode_tiket,
            $nama_peserta,
            $instansi,
            $jumlah_tiket,
            $jenis_peserta,
            $fasilitas_string,
            $tanggal_daftar,
            $jam_sesi
        );

        if ($stmt->execute()) {
            $stmt->close();
            header('Location: index.php?status=tambah_sukses');
            exit;
        } else {
            $pesan_error = 'Gagal menyimpan data peserta ke database.';
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peserta | <?= e(JUDUL_EVENT); ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="site-header">
        <div class="header-brand">
            <img src="assets/himakom.png" alt="Logo HIMAKOM Universitas Lampung" width="46" height="52" class="brand-logo">
            <div>
                <h1><?= e(NAMA_EVENT); ?></h1>
                <p>Panitia: <strong><?= e($_SESSION['nama']); ?></strong></p>
            </div>
        </div>

        <nav aria-label="Navigasi Utama">
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="index.php">Data Peserta</a></li>
                <li><a href="tambah.php" class="nav-active">Tambah Peserta</a></li>
                <li><a href="https://www.instagram.com/himakomunila/" target="_blank" rel="noopener noreferrer">Profile Himakom</a></li>
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <section class="card form-card">
            <div class="page-header-row">
                <div>
                    <h2>Tambah Pendaftaran Peserta</h2>
                    <p class="section-subtitle">Lengkapi formulir pendaftaran peserta baru secara akurat.</p>
                </div>
                <a href="index.php" class="btn btn-outline">Kembali ke Data Peserta</a>
            </div>

            <?php if ($pesan_error !== ''): ?>
                <div class="alert alert-error" role="alert"><?= e($pesan_error); ?></div>
            <?php endif; ?>

            <form action="tambah.php" method="POST" class="form-layout">
                <!-- Input Hidden: menyimpan nama panitia yang mencatat data -->
                <input type="hidden" name="panitia_pencatat" value="<?= e($_SESSION['nama']); ?>">

                <fieldset>
                    <legend>Informasi Identitas &amp; Tiket Peserta</legend>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="kode_tiket">Kode Tiket</label>
                            <input
                                type="text"
                                id="kode_tiket"
                                name="kode_tiket"
                                list="saran_kode_tiket"
                                maxlength="20"
                                value="<?= e($kode_tiket); ?>"
                                placeholder="Pilih atau ketik kode tiket"
                                required
                            >
                            <!-- Datalist saran kode tiket -->
                            <datalist id="saran_kode_tiket">
                                <?php foreach ($daftar_kode_tiket as $kode): ?>
                                    <option value="<?= e($kode); ?>">
                                <?php endforeach; ?>
                            </datalist>
                        </div>

                        <div class="form-group">
                            <label for="nama_peserta">Nama Lengkap Peserta</label>
                            <input
                                type="text"
                                id="nama_peserta"
                                name="nama_peserta"
                                maxlength="100"
                                value="<?= e($nama_peserta); ?>"
                                placeholder="Masukkan nama lengkap peserta"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="instansi">Instansi / Asal Kampus</label>
                            <select id="instansi" name="instansi" required>
                                <option value="">-- Pilih Instansi / Kampus --</option>
                                <?php foreach ($daftar_instansi as $inst): ?>
                                    <option value="<?= e($inst); ?>" <?= $instansi === $inst ? 'selected' : ''; ?>>
                                        <?= e($inst); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="jumlah_tiket">Jumlah Tiket</label>
                            <input
                                type="number"
                                id="jumlah_tiket"
                                name="jumlah_tiket"
                                min="1"
                                max="20"
                                value="<?= $jumlah_tiket; ?>"
                                required
                            >
                        </div>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Kategori, Fasilitas &amp; Jadwal Sesi</legend>

                    <div class="form-grid">
                        <div class="form-group">
                            <span class="label-title">Jenis Peserta</span>
                            <div class="choice-group">
                                <label class="choice-item">
                                    <input
                                        type="radio"
                                        name="jenis_peserta"
                                        value="Mahasiswa"
                                        <?= $jenis_peserta === 'Mahasiswa' ? 'checked' : ''; ?>
                                        required
                                    >
                                    Mahasiswa
                                </label>
                                <label class="choice-item">
                                    <input
                                        type="radio"
                                        name="jenis_peserta"
                                        value="Umum"
                                        <?= $jenis_peserta === 'Umum' ? 'checked' : ''; ?>
                                        required
                                    >
                                    Umum
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <span class="label-title">Fasilitas Tambahan (Minimal pilih sesuai kebutuhan)</span>
                            <div class="choice-group">
                                <?php foreach ($daftar_fasilitas as $fas): ?>
                                    <label class="choice-item">
                                        <input
                                            type="checkbox"
                                            name="fasilitas[]"
                                            value="<?= e($fas); ?>"
                                            <?= in_array($fas, $fasilitas_terpilih, true) ? 'checked' : ''; ?>
                                        >
                                        <?= e($fas); ?>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="tanggal_daftar">Tanggal Daftar</label>
                            <input
                                type="date"
                                id="tanggal_daftar"
                                name="tanggal_daftar"
                                value="<?= e($tanggal_daftar); ?>"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="jam_sesi">Jam Sesi Acara</label>
                            <input
                                type="time"
                                id="jam_sesi"
                                name="jam_sesi"
                                value="<?= e($jam_sesi); ?>"
                                required
                            >
                        </div>
                    </div>
                </fieldset>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Simpan Data Peserta</button>
                    <a href="index.php" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </section>
    </main>

    <footer class="site-footer">
        <p>&copy; <?= date('Y'); ?> <?= e(JUDUL_EVENT); ?> | FERDIAN.</p>
    </footer>

    <script src="assets/script.js"></script>
</body>
</html>
