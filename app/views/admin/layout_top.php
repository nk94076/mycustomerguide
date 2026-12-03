<?php
$a = $_GET['a'] ?? 'dashboard';
$pendingCount = (int)val("SELECT COUNT(*) FROM comments WHERE status = 'pending'");
$unread = (int)val('SELECT COUNT(*) FROM messages WHERE is_read = 0');
$nav = [
    ['dashboard', '📊', 'Dashboard', 0],
    ['posts', '📝', 'All posts', 0],
    ['categories', '🗂️', 'Categories', 0],
    ['comments', '💬', 'Comments', $pendingCount],
    ['messages', '✉️', 'Messages', $unread],
    ['subscribers', '📧', 'Subscribers', 0],
    ['settings', '⚙️', 'Settings & SEO', 0],
    ['profile', '👤', 'Author profile', 0],
];
$f = flash();
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title><?= e($title ?? 'Admin') ?> · <?= e(site('name')) ?> Admin</title>
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body class="admin">
<aside class="a-side" id="a-side">
  <a href="<?= aurl('dashboard') ?>" class="a-logo">MyCustomer<b>Guide</b></a>
  <a href="<?= aurl('edit', ['type' => 'review']) ?>" class="a-btn a-btn-primary a-new">＋ New review</a>
  <nav>
    <?php foreach ($nav as [$key, $ico, $label, $badge]): ?>
      <a href="<?= aurl($key) ?>" class="<?= $a === $key || ($key === 'posts' && $a === 'edit') ? 'on' : '' ?>"><span><?= $ico ?></span><?= e($label) ?><?php if ($badge): ?><em><?= $badge ?></em><?php endif; ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="a-side-foot">
    <a href="/" target="_blank">🌐 View site ↗</a>
    <form method="post" action="<?= aurl('logout') ?>"><?= csrf_field() ?><button type="submit">🚪 Log out</button></form>
  </div>
</aside>
<div class="a-main">
  <header class="a-top">
    <button class="a-burger" type="button" onclick="document.getElementById('a-side').classList.toggle('open')" aria-label="Menu">☰</button>
    <h1><?= e($title ?? '') ?></h1>
    <span class="a-who">Hi, <?= e($user['name'] ?? '') ?></span>
  </header>
  <div class="a-content">
  <?php if ($f): ?><div class="a-flash <?= e($f[1]) ?>"><?= e($f[0]) ?></div><?php endif; ?>
