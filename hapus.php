<?php
/**
 * File        : hapus.php
 * Deskripsi   : Halaman Delete Data Peserta berdasarkan $_GET['id'].
 *               Memastikan ada konfirmasi sebelum menghapus data (baik melalui
 *               dialog konfirmasi di script.js maupun halaman konfirmasi server-side),
 *               lalu melakukan redirect kembali ke index.php.
 */

require_once 'koneksi.php';

// Proteksi session panitia
wajibLogin();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header('Location: index.php?status=tidak_ditemukan');
    exit;
}

// Mengecek keberadaan data peserta yang akan dihapus
$stmt_cek = $koneksi->prepare('SELECT id, kode_tiket, nama_peserta, instansi FROM peserta_event WHERE id = ? LIMIT 1');
$stmt_cek->bind_param('i', $id);
$stmt_cek->execute();
$hasil = $stmt_cek->get_result();

if (!$hasil || $hasil->num_rows === 0) {
    $stmt_cek->close();
    header('Location: index.php?status=tidak_ditemukan');
    exit;
}

$peserta = $hasil->fetch_assoc();
$stmt_cek->close();

// Jika konfirmasi penghapusan sudah disetujui (?konfirmasi=ya)
if (isset($_GET['konfirmasi']) && $_GET['konfirmasi'] === 'ya') {
    $stmt_hapus = $koneksi->prepare('DELETE FROM peserta_event WHERE id = ?');
    $stmt_hapus->bind_param('i', $id);
    $stmt_hapus->execute();
    $stmt_hapus->close();

    header('Location: index.php?status=hapus_sukses');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Hapus | <?= e(JUDUL_EVENT); ?></title>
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
    </header>

    <main class="container">
        <section class="card confirm-card">
            <h2>Konfirmasi Penghapusan Data</h2>
            <p>Apakah Anda yakin ingin menghapus data peserta berikut ini?</p>
            <ul class="styled-list">
                <li><strong>Kode Tiket:</strong> <?= e($peserta['kode_tiket']); ?></li>
                <li><strong>Nama Peserta:</strong> <?= e($peserta['nama_peserta']); ?></li>
                <li><strong>Instansi:</strong> <?= e($peserta['instansi']); ?></li>
            </ul>
            <div class="form-actions">
                <a href="hapus.php?id=<?= $id; ?>&konfirmasi=ya" class="btn btn-danger">Ya, Hapus Permanen</a>
                <a href="index.php" class="btn btn-outline">Batal</a>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <p>&copy; <?= date('Y'); ?> <?= e(JUDUL_EVENT); ?> | FERDIAN.</p>
    </footer>

    <script src="assets/script.js"></script>
</body>
</html>
