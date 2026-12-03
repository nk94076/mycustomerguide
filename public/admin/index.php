<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/app/bootstrap.php';
require APP . '/admin.php';

header('Cache-Control: no-store, private');
header('X-Frame-Options: DENY');
header('X-Robots-Tag: noindex, nofollow');

start_session();
admin_route($_GET['a'] ?? 'dashboard');
