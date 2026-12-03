<?php
declare(strict_types=1);

/**
 * One-time installer: creates tables, the first admin user and (optionally) demo content.
 * It refuses to run again once an admin user exists.
 */
require dirname(__DIR__) . '/app/bootstrap.php';

header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

$error = '';
$done = false;

try {
    db();
} catch (PDOException $ex) {
    $error = 'Cannot connect to the database. Check the db settings in config/config.php. (' . $ex->getMessage() . ')';
}

$installed = false;
if (!$error) {
    try {
        $installed = (int)val('SELECT COUNT(*) FROM users') > 0;
    } catch (PDOException $ex) {
        $installed = false; // tables don't exist yet
    }
}

if (!$error && !$installed && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $pass = (string)($_POST['password'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter your name and a valid email.';
    } elseif (strlen($pass) < 8) {
        $error = 'Password must be at least 8 characters.';
    } else {
        try {
            $sql = (string)file_get_contents(ROOT . '/database/schema.sql');
            $sql = preg_replace('/^\s*--.*$/m', '', $sql);
            foreach (array_filter(array_map('trim', explode(';', $sql))) as $stmt) {
                db()->exec($stmt);
            }

            run_migrations();
            q("INSERT INTO users (name, email, password_hash, slug, job_title, role) VALUES (?,?,?,?,?, 'admin')",
                [$name, $email, password_hash($pass, PASSWORD_DEFAULT), slugify($name), 'Founder & Lead Reviewer']);
            $uid = (int)db()->lastInsertId();

            $seed = require ROOT . '/database/seed.php';
            $withDemo = !empty($_POST['demo']);

            $catIds = [];
            foreach ($seed['categories'] as [$cn, $cs, $cd, $ci, $cc, $co]) {
                q('INSERT IGNORE INTO categories (name, slug, description, icon, color, sort_order) VALUES (?,?,?,?,?,?)', [$cn, $cs, $cd, $ci, $cc, $co]);
                $catIds[$cs] = (int)val('SELECT id FROM categories WHERE slug = ?', [$cs]);
            }

            foreach ($seed['posts'] as $p) {
                // Pages (About, Contact, Privacy…) are always created; demo reviews/guides only when ticked.
                if ($p['type'] !== 'page' && !$withDemo) continue;
                if (row('SELECT id FROM posts WHERE slug = ?', [$p['slug']])) continue;
                $when = date('Y-m-d H:i:s', strtotime('-' . (int)($p['days_ago'] ?? 30) . ' days'));
                q('INSERT INTO posts (type, title, slug, excerpt, content, category_id, author_id, status, featured, product_name, rating, price,
                      affiliate_url, affiliate_label, pros, cons, specs, verdict, offers, how_tested, faqs, published_at, created_at)
                   VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                    $p['type'], $p['title'], $p['slug'], $p['excerpt'] ?? null, $p['content'],
                    isset($p['cat']) ? ($catIds[$p['cat']] ?? null) : null, $uid, 'published', (int)($p['featured'] ?? 0),
                    $p['product_name'] ?? null, $p['rating'] ?? null, $p['price'] ?? null,
                    $p['affiliate_url'] ?? null, $p['affiliate_label'] ?? null,
                    $p['pros'] ?? null, $p['cons'] ?? null, $p['specs'] ?? null, $p['verdict'] ?? null,
                    $p['offers'] ?? null, $p['how_tested'] ?? null, $p['faqs'] ?? null, $when, $when,
                ]);
            }

            if ($withDemo) {
                foreach ($seed['comments'] as [$slug, $cname, $rating, $body]) {
                    $pid = val('SELECT id FROM posts WHERE slug = ?', [$slug]);
                    if ($pid) {
                        q("INSERT INTO comments (post_id, name, rating, body, status) VALUES (?,?,?,?, 'approved')", [$pid, $cname, $rating, $body]);
                    }
                }
            }
            $done = true;
        } catch (Throwable $ex) {
            $error = 'Install failed: ' . $ex->getMessage();
        }
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Install · <?= e(site('name')) ?></title>
<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body class="a-login-page">
<div class="a-login" style="max-width:440px">
  <span class="a-logo">MyCustomer<b>Guide</b></span>
  <?php if ($done): ?>
    <h1>🎉 All set!</h1>
    <p>Your website is installed. <b>For safety, delete <code>public/install.php</code> from the server</b> (it is already locked, but removing it is cleaner).</p>
    <a class="a-btn a-btn-primary" href="/admin/">Go to admin panel →</a>
    <a class="a-back" href="/">View website</a>
  <?php elseif ($installed): ?>
    <h1>Already installed</h1>
    <p>An admin account already exists, so the installer is locked.</p>
    <a class="a-btn a-btn-primary" href="/admin/">Go to admin login →</a>
  <?php else: ?>
    <h1>Install website</h1>
    <?php if ($error): ?><div class="a-flash error"><?= e($error) ?></div><?php endif; ?>
    <?php if (!str_starts_with($error, 'Cannot connect')): ?>
    <form method="post" style="display:flex;flex-direction:column;gap:14px">
      <p class="a-sub" style="margin:0">Create your admin account. Database: <b><?= e(config('db.name')) ?></b> ✓</p>
      <label>Your name<input type="text" name="name" required value="<?= e($_POST['name'] ?? '') ?>"></label>
      <label>Admin email<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
      <label>Password (min 8)<input type="password" name="password" required minlength="8"></label>
      <label class="a-check" style="flex-direction:row;font-weight:500"><input type="checkbox" name="demo" value="1" checked> Add demo reviews &amp; guides (you can delete them later)</label>
      <button class="a-btn a-btn-primary" type="submit">Install</button>
    </form>
    <?php endif; ?>
  <?php endif; ?>
</div>
</body>
</html>
