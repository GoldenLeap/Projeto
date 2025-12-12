<?php

// Router script para PHP built-in server.
// Use: php -S localhost:8000 -t public public/router.php

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

// Normaliza (evita directory traversal e garante leading slash)
$path = '/' . ltrim($path, '/');

// Se existir arquivo estático dentro de public/, deixa o servidor embutido servi-lo.
$fullPath = __DIR__ . $path;
if ($path !== '/' && is_file($fullPath)) {
    return false;
}

require __DIR__ . '/index.php';
