<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

ini_set('display_errors', '0');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
$method = $_SERVER['REQUEST_METHOD'];
if ($method !== 'GET' && $method !== 'HEAD') {
    header('Allow: GET, HEAD');
    http_response_code(405);
    exit;
}

try {
    $image = one('SELECT image_data FROM site_images WHERE image_key = ?', ['home-hero']);
} catch (Throwable $error) {
    if ($error instanceof PDOException && (int)($error->errorInfo[1] ?? 0) === 1146) {
        // Existing installations can show the same picture while awaiting the schema upgrade.
        header('Location: assets/gym-interior.webp', true, 302);
        exit;
    }
    error_log('FORM Club homepage image is unavailable: ' . $error->getCode());
    http_response_code(503);
    exit;
}

if ($image === null) {
    http_response_code(404);
    exit;
}
$bytes = $image['image_data'];
header('Content-Type: image/webp');
header('Content-Length: ' . strlen($bytes));
header('Server-Timing: db;dur=' . number_format(($GLOBALS['db_ns'] ?? 0) / 1e6, 3, '.', ''));
if ($method === 'GET') {
    echo $bytes;
}
