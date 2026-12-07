<?php
/**
 * KONFIGURASI APLIKASI BOOKSWAPPING
 * ------------------------------------------------------------------
 * FILE INI BELUM DI-SETUP. Isi bagian bertanda (WAJIB DIISI) sebelum
 * mengupload ke hosting. Panduan lengkap ada di PANDUAN-SETUP-LENGKAP.docx.
 *
 * Jangan bagikan JWT_SECRET setelah diisi.
 */

// ===== KONEKSI DATABASE (WAJIB DIISI) =====
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bookswap');
define('APP_URL', 'http://localhost/PPLkelompok2');

// ===== URL APLIKASI (WAJIB DIISI) =====
define('APP_URL', 'https://nama-subdomain-anda.infinityfreeapp.com');

// ===== IDENTITAS APLIKASI =====
define('APP_NAME', 'BookSwapping');
define('APP_VERSION', '1.0.0');
define('TIMEZONE', 'Asia/Jakarta');

// ===== JWT / TOKEN LOGIN =====
// Sudah diisi dengan string acak 64 karakter. Boleh diganti, tapi
// jika diubah setelah ada user login, semua token lama jadi tidak valid.
define('JWT_SECRET', 'eec880bb3204771d4cf5d04ad999cc45ee4abdd677d71d1d17efc60383a1c096');
define('JWT_EXPIRES', 43200); // 12 jam

// ===== UPLOAD FOTO =====
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', APP_URL . '/uploads/');
define('MAX_FILE_SIZE', 2097152); // 2 MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp']);

// ===== OTP LOKAL (TANPA EMAIL / SMTP) =====
define('OTP_LOG_DIR', __DIR__ . '/../storage/otp/');
define('OTP_SHOW_IN_RESPONSE', true);
define('OTP_EXPIRES_MINUTES', 10);
define('OTP_MAX_ATTEMPTS', 5);
define('OTP_RESEND_COOLDOWN', 60);

// ===== PAGINASI =====
define('PER_PAGE', 12);

// ===== KEAMANAN LOGIN =====
define('LOGIN_MAX_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_MINUTES', 5);

date_default_timezone_set(TIMEZONE);
ini_set('display_errors', '0');