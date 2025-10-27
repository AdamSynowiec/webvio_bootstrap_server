<?php
namespace App\Helpers;

class Response {
    public static function json(array $data, int $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public static function raw(string $json) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo $json;
    }
}
