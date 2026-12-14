<?php
/**
 * File        : auth.php
 * Deskripsi   : Halaman Registrasi dan Login Panitia SIM-EVENT.
 *               Menerapkan validasi input tidak kosong, minimal 6 karakter password,
 *               password_hash(), password_verify(), prepared statement, dan session.
 */

require_once 'koneksi.php';

// Jika panitia sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header('Location: dashboard.php');
    exit;
}

$pesan_error = '';
$pesan_sukses = '';
$mode_aktif = $_GET['mode'] ?? 'login'; // Menentukan tab form awal (login atau register)

// Menampilkan notifikasi jika user diarahkan dari halaman terproteksi atau baru logout
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] === 'wajib_login') {
        $pesan_error = 'Silakan login terlebih dahulu untuk mengakses sistem.';
    } elseif ($_GET['pesan'] === 'logout_berhasil') {
        $pesan_sukses = 'Sesi Anda telah berakhir. Silakan login kembali untuk mengakses sistem.';
    }
}

// Memproses request POST dari form Login maupun form Registrasi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';


    // PROSES REGISTRASI PANITIA BARU
    if ($aksi === 'register') {
        $mode_aktif = 'register';
        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $konfirmasi_password = $_POST['konfirmasi_password'] ?? '';

        // Validasi input tidak boleh kosong
        if ($nama === '' || $email === '' || $password === '' || $konfirmasi_password === '') {
            $pesan_error = 'Semua kolom registrasi wajib diisi.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan_error = 'Format alamat email tidak valid.';
        } elseif (strlen($password) < 6) {
            // Ketentuan soal: password minimal 6 karakter
            $pesan_error = 'Password minimal harus terdiri dari 6 karakter.';
        } elseif ($password !== $konfirmasi_password) {
            $pesan_error = 'Konfirmasi password tidak cocok.';
        } else {
            // Cek apakah nama sudah terdaftar (karena kolom nama bersifat UNIQUE)
            $stmt_cek = $koneksi->prepare('SELECT id FROM users WHERE nama = ? LIMIT 1');
            $stmt_cek->bind_param('s', $nama);
            $stmt_cek->execute();
            $hasil_cek = $stmt_cek->get_result();

            if ($hasil_cek && $hasil_cek->num_rows > 0) {
                $pesan_error = 'Nama sudah digunakan. Silakan pilih nama lain.';
            } else {
                // Hash password dengan algoritma aman bawaan PHP sebelum disimpan
                $password_hash = password_hash($password, PASSWORD_DEFAULT);

                // Simpan akun panitia baru menggunakan prepared statement
                $stmt_insert = $koneksi->prepare('INSERT INTO users (nama, email, password) VALUES (?, ?, ?)');
                $stmt_insert->bind_param('sss', $nama, $email, $password_hash);

                if ($stmt_insert->execute()) {
                    $pesan_sukses = 'Registrasi berhasil! Silakan login menggunakan akun panitia Anda.';
                    $mode_aktif = 'login';
                } else {
                    $pesan_error = 'Terjadi kesalahan saat menyimpan data registrasi.';
                }
                $stmt_insert->close();
            }
            $stmt_cek->close();
        }
    }


    // PROSES LOGIN PANITIA
    if ($aksi === 'login') {
        $mode_aktif = 'login';
        $identitas = trim($_POST['nama'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validasi input tidak kosong dan panjang password minimal 6 karakter
        if ($identitas === '' || $password === '') {
            $pesan_error = 'Nama/Email panitia dan password wajib diisi.';
        } elseif (strlen($password) < 6) {
            $pesan_error = 'Password minimal terdiri dari 6 karakter.';
        } else {
            // Prepared statement untuk mencari akun berdasarkan nama atau email
            $stmt_login = $koneksi->prepare('SELECT id, nama, email, password FROM users WHERE nama = ? OR email = ? LIMIT 1');
            $stmt_login->bind_param('ss', $identitas, $identitas);
            $stmt_login->execute();
            $hasil_login = $stmt_login->get_result();

            if ($hasil_login && $hasil_login->num_rows === 1) {
                $user = $hasil_login->fetch_assoc();

                // Verifikasi kecocokan password input dengan hash di database
                if (password_verify($password, $user['password'])) {
                    // Regenerasi session ID untuk mencegah session fixation
                    session_regenerate_id(true);

                    // Simpan data panitia ke $_SESSION sesuai ketentuan
                    $_SESSION['login'] = true;
                    $_SESSION['user_id'] = (int) $user['id'];
                    $_SESSION['nama'] = $user['nama'];
                    $_SESSION['email'] = $user['email'];

                    header('Location: dashboard.php');
                    exit;
                } else {
                    $pesan_error = 'Password yang Anda masukkan salah.';
                }
            } else {
                $pesan_error = 'Akun tidak ditemukan. Silakan registrasi terlebih dahulu.';
            }
            $stmt_login->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autentikasi Panitia | <?= e(JUDUL_EVENT); ?></title>
    <!-- CSS External wajib dihubungkan dengan tag <link> -->
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="site-header">
        <div class="header-brand">
            <img src="assets/himakom.png" alt="Logo HIMAKOM Universitas Lampung" width="46" height="52" class="brand-logo">
            <div>
                <h1><?= e(NAMA_EVENT); ?></h1>
                <p><?= e(PENYELENGGARA); ?></p>
            </div>
        </div>
        <nav aria-label="Navigasi Autentikasi">
            <ul>
                <li><a href="auth.php?mode=login">Login Panitia</a></li>
                <li><a href="auth.php?mode=register">Registrasi Panitia</a></li>
                <li><a href="https://www.instagram.com/himakomunila/" target="_blank" rel="noopener noreferrer">Profile Himakom</a></li>
            </ul>
        </nav>
    </header>

    <main class="auth-container">
        <section class="card auth-card">
            <div class="hero-banner hero-banner-auth">
                <img src="assets/banner-event.jpg" alt="Banner Seminar dan Workshop Teknologi HIMAKOM" width="780" height="220" class="banner-img">
                <div class="hero-overlay">
                    <div class="hero-brand-row">
                        <img src="assets/himakom.png" alt="Lambang HIMAKOM Unila" width="48" height="54" class="hero-logo">
                        <div>
                            <span class="hero-kicker">HIMAKOM &bull; UNIVERSITAS LAMPUNG</span>
                            <h2>Portal Autentikasi Panitia</h2>
                        </div>
                    </div>
                    <p class="hero-desc">Masuk atau daftarkan akun panitia untuk mengelola pendaftaran peserta SIM-EVENT.</p>
                </div>
            </div>

            <?php if ($pesan_error !== ''): ?>
                <div class="alert alert-error" role="alert"><?= e($pesan_error); ?></div>
            <?php endif; ?>

            <?php if ($pesan_sukses !== ''): ?>
                <div class="alert alert-success" role="status"><?= e($pesan_sukses); ?></div>
            <?php endif; ?>

            <div class="auth-forms-grid">
                <!-- FORM LOGIN PANITIA -->
                <article id="panel-login" class="auth-panel <?= $mode_aktif === 'login' ? 'is-active' : ''; ?>">
                    <form action="auth.php?mode=login" method="POST" class="form-layout">
                        <input type="hidden" name="aksi" value="login">
                        <fieldset>
                            <legend>Form Login Panitia</legend>

                            <div class="form-group">
                                <label for="login_nama">Nama / Email Panitia</label>
                                <input type="text" id="login_nama" name="nama" placeholder="Masukkan nama atau email panitia" required>
                            </div>

                            <div class="form-group">
                                <label for="login_password">Password</label>
                                <input type="password" id="login_password" name="password" minlength="6" placeholder="Minimal 6 karakter" required>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">Masuk</button>
                            </div>
                        </fieldset>
                    </form>
                </article>

                <!-- FORM REGISTRASI PANITIA -->
                <article id="panel-register" class="auth-panel <?= $mode_aktif === 'register' ? 'is-active' : ''; ?>">
                    <form action="auth.php?mode=register" method="POST" class="form-layout">
                        <input type="hidden" name="aksi" value="register">
                        <fieldset>
                            <legend>Form Registrasi Panitia Baru</legend>

                            <div class="form-group">
                                <label for="reg_nama">Nama Panitia</label>
                                <input type="text" id="reg_nama" name="nama" maxlength="50" placeholder="Nama Lengkap" required>
                            </div>

                            <div class="form-group">
                                <label for="reg_email">Email Panitia</label>
                                <input type="email" id="reg_email" name="email" maxlength="100" placeholder="panitia@gmail.com" required>
                            </div>

                            <div class="form-group">
                                <label for="reg_password">Password (Minimal 6 Karakter)</label>
                                <input type="password" id="reg_password" name="password" minlength="6" placeholder="Minimal 6 karakter" required>
                            </div>

                            <div class="form-group">
                                <label for="reg_konfirmasi">Konfirmasi Password</label>
                                <input type="password" id="reg_konfirmasi" name="konfirmasi_password" minlength="6" placeholder="Ulangi password" required>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-secondary">Daftar Akun Panitia</button>
                            </div>
                        </fieldset>
                    </form>
                </article>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <p>&copy; <?= date('Y'); ?> <?= e(JUDUL_EVENT); ?> | FERDIAN.</p>
    </footer>

    <!-- JavaScript External dihubungkan dengan tag <script src> -->
    <script src="assets/script.js"></script>
</body>
</html>
