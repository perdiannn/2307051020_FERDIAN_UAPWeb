<?php
/**
 * File        : index.php
 * Deskripsi   : Halaman Read, Search, dan Filter Data Peserta Event.
 *               Menampilkan seluruh data dari tabel peserta_event menggunakan
 *               perulangan while (mysqli_fetch_assoc), mendukung pencarian GET
 *               ($_GET['cari']), serta bonus filter berdasarkan instansi dan
 *               jenis peserta menggunakan parameter GET.
 */

require_once 'koneksi.php';

// Proteksi session panitia
wajibLogin();

// Mengambil parameter GET untuk pencarian dan filter bonus
$cari = trim($_GET['cari'] ?? '');
$filter_instansi = trim($_GET['instansi'] ?? '');
$filter_jenis = trim($_GET['jenis_peserta'] ?? '');

// Menyusun query dinamis secara aman menggunakan prepared statement
$sql = 'SELECT * FROM peserta_event WHERE 1=1';
$types = '';
$params = [];

if ($cari !== '') {
    $sql .= ' AND (kode_tiket LIKE ? OR nama_peserta LIKE ? OR instansi LIKE ? OR fasilitas LIKE ?)';
    $keyword = '%' . $cari . '%';
    $types .= 'ssss';
    $params[] = $keyword;
    $params[] = $keyword;
    $params[] = $keyword;
    $params[] = $keyword;
}

if ($filter_instansi !== '') {
    $sql .= ' AND instansi = ?';
    $types .= 's';
    $params[] = $filter_instansi;
}

if ($filter_jenis !== '') {
    $sql .= ' AND jenis_peserta = ?';
    $types .= 's';
    $params[] = $filter_jenis;
}

$sql .= ' ORDER BY id DESC';

$stmt = $koneksi->prepare($sql);
if ($types !== '') {
    // Mengikat parameter secara dinamis sesuai jumlah kondisi filter
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Menentukan pesan notifikasi status operasi CRUD
$pesan_status = '';
$tipe_status = 'success';
if (isset($_GET['status'])) {
    switch ($_GET['status']) {
        case 'tambah_sukses':
            $pesan_status = 'Data peserta baru berhasil ditambahkan.';
            break;
        case 'edit_sukses':
            $pesan_status = 'Perubahan data peserta berhasil disimpan.';
            break;
        case 'hapus_sukses':
            $pesan_status = 'Data peserta berhasil dihapus dari sistem.';
            break;
        case 'tidak_ditemukan':
            $pesan_status = 'Data peserta tidak ditemukan atau ID tidak valid.';
            $tipe_status = 'error';
            break;
    }
}

// Mereset penghitung nomor urut static sebelum merender tabel
nomorUrutOtomatis(true);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peserta | <?= e(JUDUL_EVENT); ?></title>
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
        <section class="card">
            <div class="page-header-row">
                <div>
                    <h2>Daftar Peserta Terdaftar</h2>
                    <p class="section-subtitle">Kelola data peserta seminar dan workshop berdasarkan pencarian maupun filter.</p>
                </div>
                <a href="tambah.php" class="btn btn-primary">+ Tambah Peserta Baru</a>
            </div>

            <?php if ($pesan_status !== ''): ?>
                <div class="alert alert-<?= $tipe_status; ?>" role="status"><?= e($pesan_status); ?></div>
            <?php endif; ?>

            <!-- Form Pencarian & Filter Data menggunakan method="GET" -->
            <form action="index.php" method="GET" class="filter-bar">
                <div class="filter-group filter-search">
                    <label for="cari">Pencarian Peserta</label>
                    <input
                        type="search"
                        id="cari"
                        name="cari"
                        value="<?= e($cari); ?>"
                        placeholder="Cari kode tiket, nama peserta, atau instansi..."
                    >
                </div>

                <div class="filter-group">
                    <label for="filter_instansi">Filter Perguruan Tinggi</label>
                    <select id="filter_instansi" name="instansi">
                        <option value="">-- Semua Perguruan Tinggi --</option>
                        <?php foreach ($daftar_instansi as $inst): ?>
                            <option value="<?= e($inst); ?>" <?= $filter_instansi === $inst ? 'selected' : ''; ?>>
                                <?= e($inst); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="filter_jenis">Filter Jenis Peserta</label>
                    <select id="filter_jenis" name="jenis_peserta">
                        <option value="">-- Semua Jenis --</option>
                        <option value="Mahasiswa" <?= $filter_jenis === 'Mahasiswa' ? 'selected' : ''; ?>>Mahasiswa</option>
                        <option value="Umum" <?= $filter_jenis === 'Umum' ? 'selected' : ''; ?>>Umum</option>
                    </select>
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">Cari &amp; Filter</button>
                    <a href="index.php" class="btn btn-outline">Reset</a>
                </div>
            </form>

            <!-- Tabel Data Peserta (Menggunakan #tabel-peserta untuk :nth-child(even)) -->
            <div class="table-responsive">
                <table id="tabel-peserta" class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Tiket</th>
                            <th>Nama Peserta</th>
                            <th>Perguruan Tinggi</th>
                            <th>Jumlah Tiket</th>
                            <th>Jenis</th>
                            <th>Fasilitas</th>
                            <th>Tanggal &amp; Jam Sesi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <!-- Memanggil fungsi custom dengan variable scope static -->
                                    <td><?= nomorUrutOtomatis(); ?></td>
                                    <td><span class="ticket-code"><?= e($row['kode_tiket']); ?></span></td>
                                    <td><?= e($row['nama_peserta']); ?></td>
                                    <td><?= e($row['instansi']); ?></td>
                                    <td class="text-center"><?= (int) $row['jumlah_tiket']; ?></td>
                                    <td>
                                        <span class="pill <?= $row['jenis_peserta'] === 'Mahasiswa' ? 'pill-mhs' : 'pill-umum'; ?>">
                                            <?= e($row['jenis_peserta']); ?>
                                        </span>
                                    </td>
                                    <td><?= e($row['fasilitas']); ?></td>
                                    <td>
                                        <?= e($row['tanggal_daftar']); ?><br>
                                        <small><?= e(substr($row['jam_sesi'], 0, 5)); ?> WIB</small>
                                    </td>
                                    <td class="action-cell">
                                        <a href="edit.php?id=<?= (int) $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a
                                            href="hapus.php?id=<?= (int) $row['id']; ?>"
                                            class="btn btn-sm btn-danger btn-hapus"
                                            data-nama="<?= e($row['nama_peserta']); ?>"
                                        >Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center empty-row">
                                    Belum ada data peserta yang sesuai dengan pencarian atau filter.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <p>&copy; <?= date('Y'); ?> <?= e(JUDUL_EVENT); ?> | FERDIAN.</p>
    </footer>

    <script src="assets/script.js"></script>
</body>
</html>
<?php
$stmt->close();
?>
