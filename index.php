<?php

require_once __DIR__ . "/vendor/autoload.php";

use Steampixel\Route;

// Ustaw nagłówki CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

require_once __DIR__ . '/src/Routes/web.php';

// Uruchom router
Route::run('/api/1.0');
