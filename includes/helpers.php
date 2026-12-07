<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';

// ─────────────────────────────────────────────────────────────────────────────
// OTP & Password
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Generate OTP 6 digit acak.
 */
function generateOTP(): string
{
    return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
}

/**
 * Hash OTP menggunakan bcrypt.
 */
function hashOTP(string $otp): string
{
    return password_hash($otp, PASSWORD_BCRYPT);
}

/**
 * Verifikasi OTP mentah dengan hash yang tersimpan.
 */
function verifyOTP(string $otp, string $hash): bool
{
    return password_verify($otp, $hash);
}

/**
 * Hash password pengguna dengan bcrypt.
 */
function hashPassword(string $password): string
{
    return password_hash($password, PASSWORD_BCRYPT);
}

/**
 * Verifikasi password mentah dengan hash yang tersimpan.
 */
function verifyPassword(string $password, string $hash): bool
{
    return password_verify($password, $hash);
}

// ─────────────────────────────────────────────────────────────────────────────
// Input Sanitization
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Sanitasi input: trim + escape HTML special chars.
 *
 * @param mixed $input
 * @return string
 */
function sanitize($input): string
{
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim((string) $input), ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

// ─────────────────────────────────────────────────────────────────────────────
// JWT
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Base64URL encode (RFC 4648 §5).
 */
function base64UrlEncode(string $data): string
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

/**
 * Base64URL decode.
 */
function base64UrlDecode(string $data): string
{
    $remainder = strlen($data) % 4;
    if ($remainder) {
        $data .= str_repeat('=', 4 - $remainder);
    }
    return base64_decode(strtr($data, '-_', '+/'));
}

/**
 * Buat JWT token (HS256).
 *
 * @param array $payload Data payload (akan ditambah iat & exp otomatis)
 * @return string Token JWT
 */
function generateJWT(array $payload): string
{
    $header = base64UrlEncode(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));

    $now              = time();
    $payload['iat']   = $now;
    $payload['exp']   = $now + JWT_EXPIRES;
    $encodedPayload   = base64UrlEncode(json_encode($payload));

    $signature = base64UrlEncode(
        hash_hmac('sha256', $header . '.' . $encodedPayload, JWT_SECRET, true)
    );

    return $header . '.' . $encodedPayload . '.' . $signature;
}

/**
 * Verifikasi JWT token.
 *
 * @param string $token
 * @return array|false Payload jika valid, false jika tidak
 */
function verifyJWT(string $token)
{
    $parts = explode('.', $token);
    if (count($parts) !== 3) {
        return false;
    }

    [$headerB64, $payloadB64, $signatureB64] = $parts;

    // Verifikasi signature
    $expectedSig = base64UrlEncode(
        hash_hmac('sha256', $headerB64 . '.' . $payloadB64, JWT_SECRET, true)
    );

    if (!hash_equals($expectedSig, $signatureB64)) {
        return false;
    }

    $payload = json_decode(base64UrlDecode($payloadB64), true);
    if (!is_array($payload)) {
        return false;
    }

    // Cek expiry
    if (isset($payload['exp']) && $payload['exp'] < time()) {
        return false;
    }

    return $payload;
}

// ─────────────────────────────────────────────────────────────────────────────
// HTTP Response (kompatibel dengan includes/response.php)
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Kirim JSON response generik.
 */
function response(array $data, int $code = 200): void
{
    if (!headers_sent()) {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * Kirim JSON error response.
 */
function errorResponse(string $message, int $code = 400, ?array $errors = null): void
{
    $payload = ['success' => false, 'message' => $message];
    if ($errors !== null) {
        $payload['errors'] = $errors;
    }
    response($payload, $code);
}

// ─────────────────────────────────────────────────────────────────────────────
// Email
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Catat pesan/OTP ke file lokal. Tidak memakai PHPMailer maupun mail().
 */
function sendEmail(string $to, string $toName, string $subject, string $body): bool
{
    $dir = defined('OTP_LOG_DIR') ? OTP_LOG_DIR : __DIR__ . '/../storage/otp/';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }

    $cleanName = str_replace(["\r", "\n"], ' ', $toName);
    $cleanTo   = str_replace(["\r", "\n"], ' ', $to);
    $cleanBody = str_replace(["\r", "\n"], ' ', strip_tags($body));
    $line = sprintf(
        "[%s] %s <%s> | %s | %s\n",
        date('Y-m-d H:i:s'), $cleanName, $cleanTo, $subject, $cleanBody
    );

    @file_put_contents($dir . 'messages.log', $line, FILE_APPEND | LOCK_EX);
    error_log('[BookSwapping Mail] ' . trim($line));
    return true;
}

// ─────────────────────────────────────────────────────────────────────────────
// WhatsApp & Phone
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Generate link WhatsApp wa.me.
 */
function generateWhatsAppLink(string $phone, string $message): string
{
    $formattedPhone = formatPhone($phone);
    return 'https://wa.me/' . $formattedPhone . '?text=' . rawurlencode($message);
}

/**
 * Normalisasi nomor telepon ke format internasional 628xxx.
 */
function formatPhone(string $phone): string
{
    $phone = preg_replace('/\D/', '', $phone);

    if (str_starts_with($phone, '0')) {
        $phone = '62' . substr($phone, 1);
    } elseif (str_starts_with($phone, '8')) {
        $phone = '62' . $phone;
    } elseif (!str_starts_with($phone, '62')) {
        $phone = '62' . $phone;
    }

    return $phone;
}

// ─────────────────────────────────────────────────────────────────────────────
// Rating
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Hitung ulang rating_rata dan jumlah_rating user dari tabel ratings, lalu update.
 */
function calcRating(int $userId): void
{
    $db = Database::getInstance();

    $result = $db->fetch(
        "SELECT COUNT(*) AS jml, IFNULL(AVG(bintang), 0) AS rata
         FROM ratings
         WHERE penerima_id = ?",
        [$userId]
    );

    $jumlah = (int)   ($result['jml']  ?? 0);
    $rata   = (float) ($result['rata'] ?? 0.0);
    $rata   = round($rata, 2);

    $db->execute(
        "UPDATE users SET rating_rata = ?, jumlah_rating = ? WHERE id = ?",
        [$rata, $jumlah, $userId]
    );
}

// ─────────────────────────────────────────────────────────────────────────────
// String & URL
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Buat slug URL-friendly dari teks.
 */
function slugify(string $text): string
{
    // Lowercase
    $text = mb_strtolower($text, 'UTF-8');
    // Ganti karakter non-ascii dengan padanan latin jika memungkinkan
    $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;
    // Ganti spasi dan karakter khusus dengan strip
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    // Hapus strip di awal/akhir
    return trim($text, '-');
}

/**
 * Normalisasi judul buku untuk fuzzy matching wishlist.
 */
function normalizeTitle(string $title): string
{
    $title = mb_strtolower($title, 'UTF-8');
    // Hapus tanda baca
    $title = preg_replace('/[^\p{L}\p{N}\s]/u', '', $title);
    // Kompres spasi
    $title = preg_replace('/\s+/', ' ', $title);
    return trim($title);
}

// ─────────────────────────────────────────────────────────────────────────────
// Pagination
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Buat array meta paginasi standar.
 *
 * @param int $total   Total semua record
 * @param int $page    Halaman saat ini (1-based)
 * @param int $perPage Jumlah item per halaman
 * @return array
 */
function paginateMeta(int $total, int $page, int $perPage = PER_PAGE): array
{
    $totalPages = (int) ceil($total / $perPage);
    return [
        'total'        => $total,
        'per_page'     => $perPage,
        'current_page' => $page,
        'last_page'    => max(1, $totalPages),
        'from'         => $total === 0 ? 0 : (($page - 1) * $perPage) + 1,
        'to'           => min($page * $perPage, $total),
    ];
}

// ─────────────────────────────────────────────────────────────────────────────
// Auto-match Wishlist
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Cari wishlist yang cocok dengan buku baru, insert ke wishlist_matches,
 * dan buat notifikasi untuk pemilik wishlist.
 *
 * @param int $bookId ID buku yang baru ditambahkan
 */
function autoMatch(int $bookId): void
{
    $db = Database::getInstance();

    $book = $db->fetch(
        "SELECT b.id, b.judul, b.kategori_id, b.mata_kuliah_id, b.user_id, b.status
         FROM books b
         WHERE b.id = ?",
        [$bookId]
    );

    if (!$book || $book['status'] !== 'tersedia') {
        return;
    }

    $normalizedTitle = normalizeTitle($book['judul']);

    $wishlists = $db->fetchAll(
        "SELECT w.id, w.user_id, w.judul_dicari, w.kategori_id, w.mata_kuliah_id
         FROM wishlists w
         WHERE w.user_id != ? AND w.aktif = 1",
        [$book['user_id']]
    );

    foreach ($wishlists as $wishlist) {
        $score = 0;

        $normalizedWishTitle = normalizeTitle($wishlist['judul_dicari']);
        similar_text($normalizedTitle, $normalizedWishTitle, $titlePercent);
        if ($titlePercent >= 70) {
            $score += 60;
        } elseif ($titlePercent >= 50) {
            $score += 30;
        }

        if (!empty($wishlist['kategori_id']) && (int)$wishlist['kategori_id'] === (int)$book['kategori_id']) {
            $score += 20;
        }

        if (!empty($wishlist['mata_kuliah_id']) && (int)$wishlist['mata_kuliah_id'] === (int)$book['mata_kuliah_id']) {
            $score += 10;
        }

        if ($score < 50) {
            continue;
        }

        $existing = $db->fetch(
            "SELECT id FROM wishlist_matches WHERE wishlist_id = ? AND book_id = ?",
            [$wishlist['id'], $bookId]
        );
        if ($existing) {
            continue;
        }

        $db->execute(
            "INSERT INTO wishlist_matches (wishlist_id, book_id, notified_at, created_at)
             VALUES (?, ?, NOW(), NOW())",
            [$wishlist['id'], $bookId]
        );

        $pesan  = 'Buku yang cocok dengan wishlist Anda tersedia: ' . $book['judul'];
        $tautan = '/pages/books/detail.php?id=' . (int)$bookId;
        $db->execute(
            "INSERT INTO notifications (user_id, jenis, pesan, tautan)
             VALUES (?, 'auto_match', ?, ?)",
            [$wishlist['user_id'], $pesan, $tautan]
        );
    }
}
