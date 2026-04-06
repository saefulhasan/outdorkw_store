<?php
// ============ CONFIGURASI KONEKSI DATABASE ============
// Ubah sesuai lingkungan Anda
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'spk_outdoor_kw');
define('DB_USER', 'root');
define('DB_PASS', '');

// Nama brand aplikasi
define('APP_NAME', 'SPK Outdoor KW - SAW vs AHP');

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Error reporting saat pengembangan (non-production)
ini_set('display_errors', 1);
error_reporting(E_ALL);
