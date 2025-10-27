<?php
namespace App\Config;

use mysqli;

class Database {
    private static $connection;

    public static function getConnection(): mysqli {
        if (!self::$connection) {
            $host = '';
            $user = '';
            $pass = '';
            $db   = '';

            self::$connection = new mysqli($host, $user, $pass, $db);

            if (self::$connection->connect_errno) {
                throw new \Exception("Database connection failed: " . self::$connection->connect_error);
            }

            self::$connection->set_charset('utf8mb4');
        }

        return self::$connection;
    }
}
