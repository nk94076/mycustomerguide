<?php
/** @var array $meta */
$meta = $meta ?? [];
$title = $meta['title'] ?? site('name');
$desc = $meta['description'] ?? site('description');
$canonical = $meta['canonical'] ?? null;
$ogImage = $meta['image'] ?? abs_url('assets/img/og-default.png');
$path = '/' . trim((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
$active = fn(string $p) => ($p === '/' ? $path === '/' : str_starts_with($path, $p)) ? ' class="active"' : '';
$cats = all_categories();
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<?php if (!empty($meta['robots'])): ?><meta name="robots" content="<?= e($meta['robots']) ?>">
<?php endif; ?>
<?php if ($canonical): ?><link rel="canonical" href="<?= e($canonical) ?>">
<?php endif; ?>
<meta property="og:site_name" content="<?= e(site('name')) ?>">
<meta property="og:type" content="<?= e($meta['type'] ?? 'website') ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<?php if ($canonical): ?><meta property="og:url" content="<?= e($canonical) ?>">
<?php endif; ?>
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#4338ca">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="alternate" type="application/rss+xml" title="<?= e(site('name')) ?>" href="/feed">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
<?php foreach (($meta['schema'] ?? []) as $schema): ?>
<script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?php endforeach; ?>
<?php if ($gv = setting('google_verification')): ?><meta name="google-site-verification" content="<?= e($gv) ?>">
<?php endif; ?>
<?php if ($bv = setting('bing_verification')): ?><meta name="msvalidate.01" content="<?= e($bv) ?>">
<?php endif; ?>
<?php if ($ga = setting('ga4_id', config('ga4_id'))): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($ga) ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?= e($ga) ?>');</script>
<?php endif; ?>
<?= setting('code_head') /* admin-supplied custom code */ ?>
</head>
<body>
<?= setting('code_body_start') ?>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header" id="top">
  <div class="container header-inner">
    <a href="/" class="logo" aria-label="<?= e(site('name')) ?> home">
      <span class="logo-mark" aria-hidden="true">
        <svg viewBox="0 0 32 32" width="32" height="32"><rect width="32" height="32" rx="9" fill="url(#lg)"/><path d="M9 16.5l4.5 4.5L23 11.5" stroke="#fff" stroke-width="3.2" fill="none" stroke-linecap="round" stroke-linejoin="round"/><defs><linearGradient id="lg" x1="0" y1="0" x2="32" y2="32"><stop stop-color="#6366f1"/><stop offset="1" stop-color="#4338ca"/></linearGradient></defs></svg>
      </span>
      <span class="logo-text">MyCustomer<b>Guide</b></span>
    </a>

    <nav class="main-nav" id="main-nav" aria-label="Main">
      <?php foreach (menu_items('menu_header') as $item): ?>
        <?php if (($item['token'] ?? '') === 'categories'): ?>
      <div class="nav-dropdown">
        <button type="button" class="nav-drop-btn<?= str_starts_with($path, '/category') ? ' active' : '' ?>" aria-expanded="false">Categories <svg width="12" height="12" viewBox="0 0 12 12" aria-hidden="true"><path d="M3 4.5l3 3 3-3" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linecap="round"/></svg></button>
        <div class="nav-drop-menu">
          <?php foreach ($cats as $c): ?>
            <a href="<?= e(category_url($c)) ?>"><span class="ico" style="--c:<?= e($c['color']) ?>"><?= e($c['icon']) ?></span><?= e($c['name']) ?></a>
          <?php endforeach; ?>
          <a href="/categories/" class="all">View all categories →</a>
        </div>
      </div>
        <?php else: $ext = preg_match('~^https?://~i', $item['url']); ?>
      <a href="<?= e($item['url']) ?>"<?= $ext ? ' target="_blank" rel="noopener"' : $active(rtrim($item['url'], '/') ?: '/') ?>><?= e($item['label']) ?></a>
        <?php endif; ?>
      <?php endforeach; ?>
    </nav>

    <div class="header-actions">
      <button type="button" class="icon-btn" id="search-toggle" aria-label="Search" aria-expanded="false">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
      </button>
      <button type="button" class="icon-btn menu-toggle" id="menu-toggle" aria-label="Menu" aria-controls="main-nav" aria-expanded="false">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      </button>
    </div>
  </div>
  <div class="header-search" id="header-search" hidden>
    <form class="container" action="/search" method="get" role="search">
      <input type="search" name="q" placeholder="Search reviews, products, guides…" aria-label="Search" autocomplete="off">
      <button type="submit" class="btn btn-primary">Search</button>
    </form>
  </div>
</header>
<main id="main">
