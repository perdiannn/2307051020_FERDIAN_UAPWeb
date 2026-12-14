<?php
/**
 * File        : dashboard.php
 * Deskripsi   : Halaman utama panitia setelah login. Menampilkan ringkasan statistik,
 *               banner acara, daftar alur registrasi ulang (<ol>), daftar sesi (<ul),
 *               tabel rundown acara dengan table merging (rowspan & colspan),
 *               serta kotak ketentuan acara.
 */

require_once 'koneksi.php';

// Proteksi halaman: hanya panitia yang sudah login boleh mengakses
wajibLogin();

// Memanggil fungsi kustom dengan scope global dari koneksi.php
$ringkasan = ambilRingkasanEvent();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | <?= e(JUDUL_EVENT); ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <!-- Elemen Semantik 1: <header> dengan position: sticky -->
    <header class="site-header">
        <div class="header-brand">
            <img src="assets/himakom.png" alt="Logo HIMAKOM Universitas Lampung" width="46" height="52" class="brand-logo">
            <div>
                <h1><?= e(NAMA_EVENT); ?></h1>
                <p>Halo Panitia, <strong><?= e($_SESSION['nama']); ?></strong></p>
            </div>
        </div>

        <!-- Elemen Semantik 2: <nav> -->
        <nav aria-label="Navigasi Utama">
            <ul>
                <li><a href="dashboard.php" class="nav-active">Dashboard</a></li>
                <li><a href="index.php">Data Peserta</a></li>
                <li><a href="tambah.php">Tambah Peserta</a></li>
                <li><a href="https://www.instagram.com/himakomunila/" target="_blank" rel="noopener noreferrer">Profile Himakom</a></li>
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
            </ul>
        </nav>
    </header>

    <!-- Elemen Semantik 3: <main> -->
    <main class="container">
        <!-- Elemen Semantik 4: <section> Hero Banner Profesional -->
        <section class="card hero-section">
            <div class="hero-banner">
                <img src="assets/banner-event.jpg" alt="Banner Rangkaian Seminar dan Workshop Teknologi HIMAKOM" width="1140" height="300" class="banner-img">
                <div class="hero-overlay">
                    <div class="hero-brand-row">
                        <img src="assets/himakom.png" alt="Lambang HIMAKOM Unila" width="56" height="64" class="hero-logo">
                        <div>
                            <span class="hero-kicker">HIMPUNAN MAHASISWA JURUSAN ILMU KOMPUTER</span>
                            <h2><?= e(NAMA_EVENT); ?></h2>
                        </div>
                    </div>
                    <p class="hero-desc">
                        <?= e(JUDUL_EVENT); ?> &mdash; Sistem kendali resmi panitia untuk validasi tiket, pengelolaan peserta, dan rundown kegiatan.
                    </p>
                    <div class="hero-cta">
                        <a href="tambah.php" class="btn btn-primary">+ Tambah Peserta</a>
                        <a href="index.php" class="btn btn-outline-gold">Kelola Data Peserta</a>
                        <a href="#aturan-acara" class="hero-link">Ketentuan Acara &darr;</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section Kartu Ringkasan Statistik -->
        <section class="summary-section" aria-label="Ringkasan Statistik Event">
            <h2 class="section-title">Ringkasan Data Event</h2>
            <div class="summary-grid">
                <article class="card summary-card">
                    <span class="badge-status badge-blue">Aktif</span>
                    <h3>Total Pendaftar</h3>
                    <p class="stat-number"><?= $ringkasan['total_pendaftar']; ?></p>
                    <p class="stat-desc">Peserta Tercatat Aktif</p>
                </article>

                <article class="card summary-card">
                    <span class="badge-status badge-green">Terjual</span>
                    <h3>Total Tiket</h3>
                    <p class="stat-number"><?= $ringkasan['total_tiket']; ?></p>
                    <p class="stat-desc">Akumulasi Jumlah Tiket Peserta</p>
                </article>

                <article class="card summary-card">
                    <!-- <span class="badge-status badge-amber">Mahasiswa</span> -->
                    <h3>Peserta Mahasiswa</h3>
                    <p class="stat-number"><?= $ringkasan['total_mahasiswa']; ?></p>
                    <p class="stat-desc">Kategori Pendaftar Mahasiswa</p>
                </article>

                <article class="card summary-card">
                    <!-- <span class="badge-status badge-purple">Umum</span> -->
                    <h3>Peserta Umum</h3>
                    <p class="stat-number"><?= $ringkasan['total_umum']; ?></p>
                    <p class="stat-desc">Kategori Pendaftar Umum</p>
                </article>
            </div>
        </section>

        <!-- Elemen Semantik 5: <section> dengan <article> Daftar Terurut & Tidak Terurut -->
        <section class="info-grid">
            <!-- Elemen Semantik 6: <article> -->
            <article class="card">
                <h3>Alur Registrasi Ulang Peserta</h3>
                <ol class="styled-list">
                    <li>Peserta menunjukkan kode tiket di meja panitia.</li>
                    <li>Panitia memverifikasi nama peserta dan asal instansi pada halaman <a href="index.php">Data Peserta</a>.</li>
                    <li>Panitia menyerahkan fasilitas tambahan sesuai paket pendaftaran peserta.</li>
                    <li>Peserta memasuki ruangan maksimal 15 menit sebelum sesi dimulai.</li>
                </ol>
            </article>

            <article class="card">
                <h3>Daftar Sesi Workshop &amp; Seminar</h3>
                <ul class="styled-list">
                    <?php foreach ($daftar_sesi as $jam => $judul_sesi): ?>
                        <li><?= e(substr($jam, 0, 5)); ?> WIB &mdash; <?= e($judul_sesi); ?></li>
                    <?php endforeach; ?>
                </ul>
            </article>
        </section>

        <!-- Section Tabel Rundown Acara dengan Table Merging (rowspan & colspan) -->
        <section id="rundown-acara" class="card">
            <h2>Rundown Kegiatan Utama</h2>
            <p class="section-subtitle">Jadwal resmi rangkaian acara seminar dan workshop teknologi <?= e(PENYELENGGARA); ?>.</p>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th rowspan="2">Hari</th>
                            <th colspan="2">Sesi Pagi</th>
                            <th colspan="2">Sesi Siang</th>
                            <th rowspan="2">Lokasi</th>
                        </tr>
                        <tr>
                            <th>Acara</th>
                            <th>Waktu</th>
                            <th>Acara</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Hari ke-1</td>
                            <td>Seminar Nasional AI</td>
                            <td>08:00 - 09:30 WIB</td>
                            <td>Workshop Web Modern</td>
                            <td>13:00 - 14:00 WIB</td>
                            <td>Aula Gedung G</td>
                        </tr>
                        <tr>
                            <td>Hari ke-2</td>
                            <td>Workshop Keamanan Siber</td>
                            <td>09:45 - 10:30 WIB</td>
                            <td>Kompetisi UI/UX</td>
                            <td>13:00 - 14:00 WIB</td>
                            <td>Lab Komputer 1 &amp; 2</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="6">
                                <strong>Catatan:</strong> Peserta wajib melakukan registrasi ulang 30 menit sebelum sesi dimulai.
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>

        <!-- Elemen Semantik 7: <aside> Kotak Ketentuan Acara (Menerapkan float: left dan clear: both) -->
        <aside id="aturan-acara" class="card aturan-wrapper">
            <h2>Ketentuan &amp; Tata Tertib Acara</h2>
            <div class="kotak-ketentuan">
                <h4>Kewajiban Peserta</h4>
                <p>Membawa kartu identitas (KTM/KTP) dan bukti kode tiket yang valid saat melakukan registrasi ulang di lokasi acara.</p>
            </div>
            <div class="kotak-ketentuan">
                <h4>Fasilitas &amp; Konsumsi</h4>
                <p>Sertifikat cetak, modul workshop, dan konsumsi hanya diberikan kepada peserta yang memilih fasilitas terkait saat mendaftar.</p>
            </div>
            <div class="clear-fix"></div>
            <p class="tautan-bawah">
                Butuh informasi lebih lanjut? Kunjungi
                <a href="https://www.instagram.com/himakomunila/" target="_blank" rel="noopener noreferrer">Profile Himakom</a>
                atau kelola langsung <a href="index.php">Daftar Peserta Event</a>.
            </p>
        </aside>
    </main>

    <!-- Elemen Semantik: <footer> -->
    <footer class="site-footer">
        <p>&copy; <?= date('Y'); ?> <?= e(JUDUL_EVENT); ?> | FERDIAN.</p>
    </footer>

    <script src="assets/script.js"></script>
</body>
</html>
