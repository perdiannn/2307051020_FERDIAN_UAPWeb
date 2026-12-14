<?php
/**
 * File        : logout.php
 * Deskripsi   : Menghapus seluruh data session panitia dan mengarahkan
 *               kembali ke halaman autentikasi (auth.php).
 */

require_once 'koneksi.php';

// Mengosongkan seluruh variabel session
$_SESSION = [];

// Menghapus cookie session jika tersedia
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Mengakhiri session di server
session_destroy();

// Redirect ke halaman login dengan pesan status
header('Location: auth.php?pesan=logout_berhasil');
exit;
?>
