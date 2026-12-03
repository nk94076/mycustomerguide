<?php
$a = $_GET['a'] ?? 'dashboard';
$pendingCount = (int)val("SELECT COUNT(*) FROM comments WHERE status = 'pending'");
$unread = (int)val('SELECT COUNT(*) FROM messages WHERE is_read = 0');
$nav = [
    ['dashboard', '📊', 'Dashboard', 0, null],
    ['analytics', '📈', 'Analytics', 0, 'analytics'],
    ['posts', '📝', can('posts.all') ? 'All posts' : 'My posts', 0, null],
    ['categories', '🗂️', 'Categories', 0, 'categories'],
    ['comments', '💬', 'Comments', $pendingCount, 'comments'],
    ['messages', '✉️', 'Messages', $unread, 'messages'],
    ['subscribers', '📧', 'Subscribers', 0, 'subscribers'],
    ['content', '🧩', 'Site content', 0, 'admin'],
    ['users', '👥', 'Users', 0, 'admin'],
    ['settings', '⚙️', 'Settings & SEO', 0, 'admin'],
    ['google', '🔗', 'Google connect', 0, 'admin'],
    ['code', '</>', 'Custom code', 0, 'admin'],
    ['profile', '👤', 'Author profile', 0, null],
];
$nav = array_filter($nav, fn($n) => $n[4] === null || can($n[4]));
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
      <a href="<?= aurl($key) ?>" class="<?= $a === $key || ($key === 'posts' && $a === 'edit') || ($key === 'users' && $a === 'user_edit') ? 'on' : '' ?>"><span><?= $ico ?></span><?= e($label) ?><?php if ($badge): ?><em><?= $badge ?></em><?php endif; ?></a>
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
    <span class="a-who">Hi, <?= e($user['name'] ?? '') ?> <span class="a-pill role-<?= e($user['role'] ?? '') ?>"><?= e($user['role'] ?? '') ?></span></span>
  </header>
  <div class="a-content">
  <?php if ($f): ?><div class="a-flash <?= e($f[1]) ?>"><?= e($f[0]) ?></div><?php endif; ?>
