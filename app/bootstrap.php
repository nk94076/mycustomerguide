<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));
define('APP', ROOT . '/app');
define('PUB', ROOT . '/public');

$configFile = ROOT . '/config/config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    echo '<h1>Setup needed</h1><p>Copy <code>config/config.sample.php</code> to <code>config/config.php</code> and add your database details.</p>';
    exit;
}
$GLOBALS['CONFIG'] = require $configFile;
require APP . '/helpers.php';
require APP . '/migrations.php';
require APP . '/analytics.php';
require APP . '/google.php';

date_default_timezone_set(config('timezone', 'Asia/Kolkata'));

if (config('debug')) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

// Sessions are started lazily (only in admin) so public pages stay cache-friendly.
