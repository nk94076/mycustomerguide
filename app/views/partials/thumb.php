<?php
/** @var array $p  post row (with category_icon/category_color) */
$color = $p['category_color'] ?? '#4f46e5';
$icon = $p['category_icon'] ?? '📦';
$size = $size ?? '';
?>
<?php if (!empty($p['image'])): ?>
  <img class="thumb <?= e($size) ?>" src="<?= e($p['image']) ?>" alt="<?= e(($p['image_alt'] ?? '') ?: ($p['product_name'] ?: $p['title'])) ?>" width="1200" height="750" <?= !empty($eager) ? 'fetchpriority="high"' : 'loading="lazy"' ?> decoding="async">
<?php else: ?>
  <div class="thumb thumb-ph <?= e($size) ?>" style="--c:<?= e($color) ?>" aria-hidden="true">
    <span class="thumb-ico"><?= e($icon) ?></span>
  </div>
<?php endif; ?>
