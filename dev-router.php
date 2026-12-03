<?php
// Local development only:  php -S localhost:8000 -t public dev-router.php
// Mimics nginx "try_files $uri $uri/ /index.php" used on CloudPanel.
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . '/public' . $path;
if ($path !== '/' && is_file($file)) {
    return false;
}
if (is_dir($file) && is_file(rtrim($file, '/') . '/index.php')) {
    require rtrim($file, '/') . '/index.php';
    return true;
}
require __DIR__ . '/public/index.php';
