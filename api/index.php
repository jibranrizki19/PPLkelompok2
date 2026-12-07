<?php
/**
 * BookSwapping API Router
 * Entry point untuk semua request API (InfinityFree PHP + MySQL).
 */

declare(strict_types=1);

define('ROOT_DIR', dirname(__DIR__));
define('API_DIR',  __DIR__);

require_once ROOT_DIR . '/includes/config.php';
require_once ROOT_DIR . '/includes/database.php';
require_once ROOT_DIR . '/includes/response.php';

// CORS Headers
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
header('Access-Control-Allow-Origin: ' . ($origin ?: '*'));
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Max-Age: 86400');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Rate Limiting berbasis file
function checkRateLimit(string $key, int $maxRequests = 120, int $windowSeconds = 60): void
{
    $rateDir = ROOT_DIR . '/storage/rate_limits/';
    if (!is_dir($rateDir)) {
        @mkdir($rateDir, 0755, true);
    }
    $file = $rateDir . md5($key) . '.json';
    $now  = time();
    $data = ['count' => 0, 'window_start' => $now];

    if (file_exists($file)) {
        $raw = @file_get_contents($file);
        if ($raw !== false) {
            $data = json_decode($raw, true) ?? $data;
        }
    }
    if ($now - $data['window_start'] >= $windowSeconds) {
        $data = ['count' => 0, 'window_start' => $now];
    }
    $data['count']++;
    @file_put_contents($file, json_encode($data), LOCK_EX);

    if ($data['count'] > $maxRequests) {
        http_response_code(429);
        echo json_encode(['success' => false, 'message' => 'Terlalu banyak request. Silakan coba lagi nanti.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

$clientIp = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? 'unknown';
checkRateLimit('ip_' . $clientIp, 120, 60);

// Parse Request Path
$method     = strtoupper($_SERVER['REQUEST_METHOD']);
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$path       = parse_url($requestUri, PHP_URL_PATH) ?: '/';
$apiPos     = strpos($path, '/api');
if ($apiPos !== false) {
    $path = substr($path, $apiPos + 4);
}
$path = '/' . trim($path, '/');
$routeSegments = array_values(array_filter(explode('/', trim($path, '/')), fn($s) => $s !== ''));

// Compatibility helper for procedural modules
if (!function_exists('jsonResponse')) {
    function jsonResponse(bool $success, $data = null, ?string $message = null, $errors = null, int $code = 200, array $meta = []): void
    {
        http_response_code($code);
        $out = ['success' => $success];
        if ($message !== null) $out['message'] = $message;
        if ($data !== null) $out['data'] = $data;
        if (!empty($meta)) $out['meta'] = $meta;
        if ($errors !== null) $out['errors'] = $errors;
        echo json_encode($out, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

// Health check
if ($method === 'GET' && $path === '/health') {
    success(['status' => 'ok', 'app' => APP_NAME, 'time' => date('c')]);
}

// Auto-install database saat API dipakai pertama kali (kecuali /health).
if (!file_exists(ROOT_DIR . '/storage/install.lock')) {
    if (!defined('BS_INSTALL_SILENT')) define('BS_INSTALL_SILENT', true);
    if (!defined('BS_INSTALL_JSON'))   define('BS_INSTALL_JSON', true);
    require_once ROOT_DIR . '/install.php';
}

// Public community stats
if ($method === 'GET' && $path === '/stats/public') {
    $pdo = Database::getInstance()->getConnection();
    $row = $pdo->query("
        SELECT
            (SELECT COUNT(*) FROM books WHERE status = 'tersedia' AND disembunyikan = 0) AS buku_tersedia,
            (SELECT COUNT(*) FROM transactions WHERE jenis = 'hibah' AND status = 'selesai') AS hibah_selesai,
            (SELECT COUNT(*) FROM transactions WHERE jenis = 'barter' AND status = 'selesai') AS barter_selesai,
            (SELECT COUNT(*) FROM users WHERE peran = 'mahasiswa' AND status_verifikasi = 'terverifikasi') AS mahasiswa_terverifikasi
    ")->fetch(PDO::FETCH_ASSOC);
    success($row);
}

// Admin routes (self-contained in admin.php)
if (($routeSegments[0] ?? '') === 'admin') {
    require_once API_DIR . '/modules/admin.php';
    exit;
}

// Auth routes (self-contained helpers in auth.php)
if (($routeSegments[0] ?? '') === 'auth') {
    $pdo = Database::getInstance()->getConnection();
    require_once API_DIR . '/modules/auth.php';
    exit;
}

// Load shared helpers & auth middleware for all other modules
require_once ROOT_DIR . '/includes/helpers.php';
require_once ROOT_DIR . '/includes/auth.php';

$pdo = Database::getInstance()->getConnection();

// Parse JSON body + GET params
$rawBody  = file_get_contents('php://input');
$jsonBody = json_decode($rawBody, true) ?? [];
$input    = array_merge($_GET, $_POST, is_array($jsonBody) ? $jsonBody : []);

function matchRoute(string $pattern, string $path): ?array
{
    $patternParts = explode('/', trim($pattern, '/'));
    $pathParts    = explode('/', trim($path, '/'));
    if (count($patternParts) !== count($pathParts)) return null;

    $params = [];
    foreach ($patternParts as $i => $part) {
        if (str_starts_with($part, ':')) {
            $params[substr($part, 1)] = $pathParts[$i];
        } elseif ($part !== $pathParts[$i]) {
            return null;
        }
    }
    return $params;
}

// Procedural module shortcuts
$seg0 = $routeSegments[0] ?? '';
if (in_array($seg0, ['wishlists'], true)) {
    require_once API_DIR . '/modules/wishlist.php';
    exit;
}
if ($seg0 === 'notifications') {
    require_once API_DIR . '/modules/notifications.php';
    exit;
}
if ($seg0 === 'reports') {
    require_once API_DIR . '/modules/reports.php';
    exit;
}
if (in_array($seg0, ['jurusan', 'kategori', 'meeting-points', 'mata-kuliah'], true)) {
    require_once API_DIR . '/modules/master.php';
    exit;
}
if ($seg0 === 'users' || ($seg0 === 'me' && ($routeSegments[1] ?? '') !== 'books')) {
    require_once API_DIR . '/modules/profile.php';
    exit;
}

// GET /me/books (lemari buku)
if ($method === 'GET' && $path === '/me/books') {
    $authUser = requireAuth();
    $status = trim((string)($input['status'] ?? ''));
    $where = ["b.user_id = ?"];
    $bind  = [(int)$authUser['id']];
    if (in_array($status, ['tersedia', 'dalam_proses', 'selesai'], true)) {
        $where[] = "b.status = ?";
        $bind[]  = $status;
    }
    $stmt = $pdo->prepare("
        SELECT b.*, j.nama_jurusan, k.nama_kategori, mk.nama_mk AS mata_kuliah,
               (SELECT bp.foto_url FROM book_photos bp WHERE bp.book_id = b.id ORDER BY bp.is_utama DESC, bp.urutan ASC LIMIT 1) AS foto_utama
        FROM books b
        LEFT JOIN jurusan j ON j.id = b.jurusan_id
        LEFT JOIN kategori k ON k.id = b.kategori_id
        LEFT JOIN mata_kuliah mk ON mk.id = b.mata_kuliah_id
        WHERE " . implode(' AND ', $where) . "
        ORDER BY b.created_at DESC
    ");
    $stmt->execute($bind);
    success($stmt->fetchAll(PDO::FETCH_ASSOC));
}

// Function-based routes (books, uploads, transactions)
$routes = [
    ['GET',    '/books',                       'books',        'books_index'],
    ['POST',   '/books',                       'books',        'books_store'],
    ['GET',    '/books/:id',                   'books',        'books_show'],
    ['PUT',    '/books/:id',                   'books',        'books_update'],
    ['PATCH',  '/books/:id/status',            'books',        'books_updateStatus'],
    ['DELETE', '/books/:id',                   'books',        'books_destroy'],
    ['POST',   '/uploads/book-photo',          'books',        'uploads_bookPhoto'],

    ['GET',    '/transactions',                'transactions', 'transactions_index'],
    ['POST',   '/transactions',                'transactions', 'transactions_store'],
    ['GET',    '/transactions/:id',            'transactions', 'transactions_show'],
    ['POST',   '/transactions/:id/respond',    'transactions', 'transactions_respond'],
    ['PATCH',  '/transactions/:id/respond',    'transactions', 'transactions_respond'],
    ['POST',   '/transactions/:id/meeting-point','transactions','transactions_setMeetingPoint'],
    ['PATCH',  '/transactions/:id/meeting-point','transactions','transactions_setMeetingPoint'],
    ['POST',   '/transactions/:id/confirm',    'transactions', 'transactions_confirm'],
    ['PATCH',  '/transactions/:id/confirm',    'transactions', 'transactions_confirm'],
    ['POST',   '/transactions/:id/cancel',     'transactions', 'transactions_cancel'],
    ['PATCH',  '/transactions/:id/cancel',     'transactions', 'transactions_cancel'],
    ['POST',   '/transactions/:id/rating',     'transactions', 'transactions_submitRating'],
];

$matched = false;
$pathFound = false;

foreach ($routes as [$routeMethod, $routePattern, $module, $fn]) {
    $params = matchRoute($routePattern, $path);
    if ($params === null) continue;
    $pathFound = true;
    if ($routeMethod !== $method) continue;

    $matched = true;
    require_once API_DIR . '/modules/' . $module . '.php';
    try {
        $fn($params, $input);
    } catch (PDOException $e) {
        error_log('[PDO] ' . $e->getMessage());
        serverError('Terjadi kesalahan database.');
    } catch (Throwable $e) {
        error_log('[Error] ' . $e->getMessage());
        serverError('Terjadi kesalahan server.');
    }
    break;
}

if (!$matched) {
    if ($pathFound) {
        methodNotAllowed('Method ' . $method . ' tidak diizinkan.');
    } else {
        notFound('Endpoint tidak ditemukan: ' . $method . ' ' . $path);
    }
}
