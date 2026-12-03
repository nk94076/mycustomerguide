<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
require APP . '/controllers.php';

$path = trim((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
$path = rawurldecode($path);
$segments = $path === '' ? [] : explode('/', $path);
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    ensure_schema();

    switch (true) {
        case $path === '':
            home_page();
            break;

        case $path === 'reviews':
            listing_page('review');
            break;

        case $path === 'blog':
            listing_page('article');
            break;

        case $path === 'categories':
            categories_page();
            break;

        case $segments[0] === 'category' && isset($segments[1]) && count($segments) === 2:
            category_page($segments[1]);
            break;

        case $segments[0] === 'author' && isset($segments[1]) && count($segments) === 2:
            author_page($segments[1]);
            break;

        case $path !== '' && $path === setting('indexnow_key') . '.txt':
            header('Content-Type: text/plain; charset=utf-8');
            echo setting('indexnow_key');
            break;

        case $path === 'search':
            search_page();
            break;

        case $path === 't' && $method === 'POST':
            track_hit();
            break;

        case $path === 'subscribe' && $method === 'POST':
            subscribe_action();
            break;

        case $path === 'sitemap.xml':
            sitemap();
            break;

        case $path === 'feed' || $path === 'rss.xml':
            rss_feed();
            break;

        case count($segments) === 1:
            single_page($segments[0], $method);
            break;

        default:
            not_found();
    }
} catch (PDOException $ex) {
    http_response_code(500);
    error_log('[mycustomerguide] ' . $ex->getMessage());
    echo config('debug')
        ? '<pre>' . e($ex->getMessage()) . '</pre>'
        : '<h1>Something went wrong</h1><p>Please try again in a minute.</p>';
}
