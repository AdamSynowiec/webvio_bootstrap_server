<?php
namespace App\Models;

use App\Config\Database;

class Page {
    public static function findBySlug(string $slug): ?string {
        $mysqli = Database::getConnection();
        $stmt = $mysqli->prepare("SELECT json_data FROM pages WHERE slug = ? LIMIT 1");
        $stmt->bind_param("s", $slug);
        $stmt->execute();
        $stmt->bind_result($json_data);
        $stmt->fetch();
        $stmt->close();

        return $json_data ?: null;
    }
}
