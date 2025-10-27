<?php
namespace App\Controllers;

use App\Models\Page;
use App\Helpers\Response;
use App\Middleware\AuthMiddleware;

class PageController {
    public static function getPage($slug = null) {
        AuthMiddleware::check();

        $slug = $slug ? (str_starts_with($slug, '/') ? $slug : '/' . $slug) : '/';
        $json = Page::findBySlug($slug);

        if (!$json) {
            return Response::json(['error' => 'Page not found', 'slug' => $slug], 404);
        }

        return Response::raw($json); // zakładamy, że dane są już w JSON
    }
}
