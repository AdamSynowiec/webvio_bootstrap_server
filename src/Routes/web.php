<?php
use Steampixel\Route;
use App\Controllers\PageController;

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

Route::add('/page(?:/(.*))?', [PageController::class, 'getPage'], ['get']);
