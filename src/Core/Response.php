<?php
namespace App\Core;

class Response {
    public static function json(bool $success, string $message, mixed $data = null, int $statusCode = 200): void {
        if (ob_get_length()) ob_clean();
        if (!headers_sent()) {
            http_response_code($statusCode);
            header('Content-Type: application/json; charset=utf-8');
        }
        echo json_encode([
            'success' => $success,
            'message' => $message,
            'data'    => $data
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_INVALID_UTF8_SUBSTITUTE);
        exit;
    }
}
