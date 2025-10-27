<?php
namespace App\Middleware;

class AuthMiddleware {
    const SECRET_KEY = '';

    public static function check() {
        $apiKey = $_GET['api_key'] ?? null;

        if ($apiKey !== self::SECRET_KEY) {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden: invalid api_key']);
            exit();
        }
    }
}
