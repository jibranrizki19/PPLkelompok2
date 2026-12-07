<?php
/**
 * Kirim JSON response standar ke client.
 */

function sendJsonResponse(array $payload, int $httpCode): void
{
    if (!headers_sent()) {
        http_response_code($httpCode);
        header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * Response sukses.
 *
 * @param mixed      $data   Data utama (array, object, null)
 * @param array|null $meta   Meta paginasi atau info tambahan
 * @param int        $code   HTTP status code (default 200)
 */
function success($data = null, ?array $meta = null, int $code = 200): void
{
    $payload = [
        'success' => true,
        'data'    => $data,
    ];
    if ($meta !== null) {
        $payload['meta'] = $meta;
    }
    sendJsonResponse($payload, $code);
}

/**
 * Response error.
 *
 * @param string     $message Pesan error yang dapat dibaca manusia
 * @param int        $code    HTTP status code (default 400)
 * @param array|null $errors  Detail field error (opsional)
 */
function error(string $message, int $code = 400, ?array $errors = null): void
{
    $payload = [
        'success' => false,
        'message' => $message,
    ];
    if ($errors !== null && count($errors) > 0) {
        $payload['errors'] = $errors;
    }
    sendJsonResponse($payload, $code);
}

/**
 * Response 404 Not Found.
 */
function notFound(string $message = 'Resource tidak ditemukan.'): void
{
    error($message, 404);
}

/**
 * Response 401 Unauthorized.
 */
function unauthorized(string $message = 'Autentikasi diperlukan. Silakan login.'): void
{
    error($message, 401);
}

/**
 * Response 403 Forbidden.
 */
function forbidden(string $message = 'Anda tidak memiliki izin untuk mengakses resource ini.'): void
{
    error($message, 403);
}

/**
 * Response 405 Method Not Allowed.
 */
function methodNotAllowed(string $message = 'Method HTTP tidak diizinkan.'): void
{
    error($message, 405);
}

/**
 * Response 422 Unprocessable Entity (validasi gagal).
 */
function validationError(array $errors, string $message = 'Validasi input gagal.'): void
{
    error($message, 422, $errors);
}

/**
 * Response 500 Internal Server Error.
 */
function serverError(string $message = 'Terjadi kesalahan pada server.'): void
{
    error($message, 500);
}
