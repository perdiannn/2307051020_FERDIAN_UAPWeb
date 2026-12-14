<?php
/**
 * File        : edit.php
 * Deskripsi   : Halaman Update (Ubah Data Peserta Event).
 *               Mengambil data lama berdasarkan $_GET['id'], menampilkannya
 *               kembali pada form (selected pada select, checked pada radio,
 *               dan in_array() pada checkbox), lalu menyimpan perubahan via UPDATE.
 */

require_once 'koneksi.php';

// Proteksi session panitia
wajibLogin();

// Mengambil ID peserta dari parameter GET (atau POST saat form disubmit)
$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    header('Location: index.php?status=tidak_ditemukan');
    exit;
}

// Mengambil data lama dari database menggunakan prepared statement
$stmt_ambil = $koneksi->prepare('SELECT * FROM peserta_event WHERE id = ? LIMIT 1');
$stmt_ambil->bind_param('i', $id);
$stmt_ambil->execute();
$hasil_ambil = $stmt_ambil->get_result();

if (!$hasil_ambil || $hasil_ambil->num_rows === 0) {
    $stmt_ambil->close();
    header('Location: index.php?status=tidak_ditemukan');
    exit;
}

$data_lama = $hasil_ambil->fetch_assoc();
$stmt_ambil->close();

$pesan_error = '';

// Mengisi nilai awal form dari data lama
$kode_tiket = $data_lama['kode_tiket'];
$nama_peserta = $data_lama['nama_peserta'];
$instansi = $data_lama['instansi'];
$jumlah_tiket = (int) $data_lama['jumlah_tiket'];
$jenis_peserta = $data_lama['jenis_peserta'];
$fasilitas_lama = array_map('trim', explode(',', (string) $data_lama['fasilitas']));
$tanggal_daftar = $data_lama['tanggal_daftar'];
$jam_sesi = substr((string) $data_lama['jam_sesi'], 0, 5);

// Memproses perubahan data ketika form dikirim dengan method POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_tiket = trim($_POST['kode_tiket'] ?? '');
    $nama_peserta = trim($_POST['nama_peserta'] ?? '');
    $instansi = trim($_POST['instansi'] ?? '');
    $jumlah_tiket = (int) ($_POST['jumlah_tiket'] ?? 1);
    $jenis_peserta = trim($_POST['jenis_peserta'] ?? '');
    $fasilitas_lama = isset($_POST['fasilitas']) && is_array($_POST['fasilitas']) ? $_POST['fasilitas'] : [];
    $tanggal_daftar = trim($_POST['tanggal_daftar'] ?? '');
    $jam_sesi = trim($_POST['jam_sesi'] ?? '');

    if (
        $kode_tiket === '' ||
        $nama_peserta === '' ||
        $instansi === '' ||
        $jumlah_tiket < 1 ||
        $jenis_peserta === '' ||
        $tanggal_daftar === '' ||
        $jam_sesi === ''
    ) {
        $pesan_error = 'Semua field wajib tidak boleh kosong.';
    } else {
        $fasilitas_string = !empty($fasilitas_lama)
            ? implode(', ', $fasilitas_lama)
            : 'Tanpa Fasilitas Tambahan';

        // Menyimpan perubahan ke MySQL menggunakan UPDATE prepared statement
        $sql_update = 'UPDATE peserta_event
                        SET kode_tiket = ?,
                            nama_peserta = ?,
                            instansi = ?,
                            jumlah_tiket = ?,
                            jenis_peserta = ?,
                            fasilitas = ?,
                            tanggal_daftar = ?,
                            jam_sesi = ?
                        WHERE id = ?';

        $stmt_update = $koneksi->prepare($sql_update);
        $stmt_update->bind_param(
            'sssissssi',
            $kode_tiket,
            $nama_peserta,
            $instansi,
            $jumlah_tiket,
            $jenis_peserta,
            $fasilitas_string,
            $tanggal_daftar,
            $jam_sesi,
            $id
        );

        if ($stmt_update->execute()) {
            $stmt_update->close();
            header('Location: index.php?status=edit_sukses');
            exit;
        } else {
            $pesan_error = 'Gagal memperbarui data peserta.';
            $stmt_update->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peserta | <?= e(JUDUL_EVENT); ?></title>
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
                <li><a href="index.php" class="nav-active">Data Peserta</a></li>
                <li><a href="tambah.php">Tambah Peserta</a></li>
                <li><a href="https://www.instagram.com/himakomunila/" target="_blank" rel="noopener noreferrer">Profile Himakom</a></li>
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <section class="card form-card">
            <div class="page-header-row">
                <div>
                    <h2>Edit Data Peserta</h2>
                    <p class="section-subtitle">Perbarui informasi pendaftaran peserta.</p>
                </div>
                <a href="index.php" class="btn btn-outline">Kembali ke Data Peserta</a>
            </div>

            <?php if ($pesan_error !== ''): ?>
                <div class="alert alert-error" role="alert"><?= e($pesan_error); ?></div>
            <?php endif; ?>

            <form action="edit.php?id=<?= $id; ?>" method="POST" class="form-layout">
                <!-- Input Hidden untuk ID data dan nama panitia pengubah -->
                <input type="hidden" name="id" value="<?= $id; ?>">
                <input type="hidden" name="panitia_pencatat" value="<?= e($_SESSION['nama']); ?>">

                <fieldset>
                    <legend>Ubah Identitas &amp; Tiket Peserta</legend>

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
                                required
                            >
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
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="instansi">Instansi / Asal Kampus</label>
                            <select id="instansi" name="instansi" required>
                                <option value="">-- Pilih --</option>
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
                    <legend>Ubah Kategori, Fasilitas &amp; Jadwal Sesi</legend>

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
                            <span class="label-title">Fasilitas Tambahan</span>
                            <div class="choice-group">
                                <?php foreach ($daftar_fasilitas as $fas): ?>
                                    <label class="choice-item">
                                        <input
                                            type="checkbox"
                                            name="fasilitas[]"
                                            value="<?= e($fas); ?>"
                                            <?= in_array($fas, $fasilitas_lama, true) ? 'checked' : ''; ?>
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
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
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
