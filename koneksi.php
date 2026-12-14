<?php
/**
 * File        : koneksi.php
 * Deskripsi   : Konfigurasi koneksi database MySQL (db_uap_simevent),
 *               deklarasi konstanta, tipe data array, fungsi kustom
 *               dengan scope global & static, serta helper proteksi session.
 */

// Memulai session jika belum aktif agar $_SESSION dapat digunakan di semua halaman
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================================================
// 1. KONSTANTA EVENT & KONFIGURASI DATABASE (define & const)
// ============================================================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_uap_simevent');

define('NAMA_EVENT', 'SIM-EVENT HIMAKOM');
const JUDUL_EVENT = 'Sistem Manajemen Event & Pendaftaran Peserta';
const PENYELENGGARA = 'Himpunan Mahasiswa Jurusan Ilmu Komputer';

// ============================================================================
// 2. KONEKSI DATABASE MYSQLI
// ============================================================================
// Menonaktifkan throw exception default agar error ditangani secara terkontrol
mysqli_report(MYSQLI_REPORT_OFF);

$koneksi = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$koneksi) {
    die('Koneksi ke database <strong>' . DB_NAME . '</strong> gagal: ' . htmlspecialchars(mysqli_connect_error()));
}

// Mengatur encoding karakter menjadi utf8mb4 agar mendukung karakter khusus dengan baik
mysqli_set_charset($koneksi, 'utf8mb4');

// ============================================================================
// 3. TIPE DATA ARRAY (Daftar Instansi, Sesi, Fasilitas, dan Saran Kode Tiket)
// ============================================================================
$daftar_instansi = [
    'Universitas Lampung',
    'Institut Teknologi Sumatera',
    'Universitas Teknokrat Indonesia',
    'Universitas Bandar Lampung',
    'Universitas Mitra Indonesia',
    'IIB Darmajaya',
    'Universitas Saburai',
    'Politeknik Negeri Lampung',
    'Universitas Islam Negeri Raden Intan Lampung',
    'Universitas Malahayati',
    'Umum / Perusahaan',
    'Lainnya'
];

$daftar_sesi = [
    '08:00:00' => '09:30 WIB - Seminar Nasional AI',
    '09:45:00' => '10:30 WIB - Workshop Keamanan Siber',
    '13:00:00' => '14:00 WIB - Workshop Web Modern & UI/UX'
];

$daftar_fasilitas = [
    'Sertifikat Cetak',
    'Modul Workshop',
    'Makan Siang'
];

$daftar_kode_tiket = [
    'EVT-VIP-01',
    'EVT-REG-02',
    'EVT-MHS-03',
    'EVT-UMM-04',
    'EVT-WRK-05'
];

// ============================================================================
// 4. FUNGSI KUSTOM DENGAN VARIABLE SCOPE GLOBAL & STATIC
// ============================================================================

/**
 * Fungsi 1 (Variable Scope: GLOBAL)
 * Mengambil ringkasan statistik peserta dari database menggunakan variabel
 * $koneksi dan $daftar_instansi yang berada di scope global.
 *
 * @return array Ringkasan total pendaftar, total tiket, peserta mahasiswa, dan jumlah instansi acuan
 */
function ambilRingkasanEvent(): array
{
    global $koneksi, $daftar_instansi;

    $ringkasan = [
        'total_pendaftar' => 0,
        'total_tiket' => 0,
        'total_mahasiswa' => 0,
        'total_umum' => 0,
        'jumlah_instansi_acuan' => count($daftar_instansi)
    ];

    $sql = "SELECT 
                COUNT(*) AS total_pendaftar,
                COALESCE(SUM(jumlah_tiket), 0) AS total_tiket,
                COALESCE(SUM(CASE WHEN jenis_peserta = 'Mahasiswa' THEN 1 ELSE 0 END), 0) AS total_mahasiswa,
                COALESCE(SUM(CASE WHEN jenis_peserta = 'Umum' THEN 1 ELSE 0 END), 0) AS total_umum
            FROM peserta_event";

    $hasil = mysqli_query($koneksi, $sql);
    if ($hasil) {
        $data = mysqli_fetch_assoc($hasil);
        if ($data) {
            $ringkasan['total_pendaftar'] = (int) $data['total_pendaftar'];
            $ringkasan['total_tiket'] = (int) $data['total_tiket'];
            $ringkasan['total_mahasiswa'] = (int) $data['total_mahasiswa'];
            $ringkasan['total_umum'] = (int) $data['total_umum'];
        }
        mysqli_free_result($hasil);
    }

    return $ringkasan;
}

/**
 * Fungsi 2 (Variable Scope: STATIC)
 * Menghasilkan nomor urut otomatis untuk baris tabel HTML.
 * Variabel $nomor bertipe static sehingga nilainya tetap diingat
 * di antara pemanggilan fungsi tanpa harus memakai variabel global.
 *
 * @param bool $reset Jika true, mengembalikan penghitung ke 0
 * @return int Nomor urut berikutnya
 */
function nomorUrutOtomatis(bool $reset = false): int
{
    static $nomor = 0;

    if ($reset) {
        $nomor = 0;
        return 0;
    }

    $nomor++;
    return $nomor;
}

/**
 * Fungsi Helper Proteksi Halaman (Session Management)
 * Memastikan hanya panitia yang sudah login yang dapat mengakses
 * halaman dashboard dan pengelolaan data peserta.
 */
function wajibLogin(): void
{
    if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
        header('Location: auth.php?pesan=wajib_login');
        exit;
    }
}

/**
 * Fungsi Helper Keamanan Output HTML (XSS Prevention)
 * Membersihkan string sebelum dicetak ke halaman HTML.
 */
function e(?string $teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}
?>
