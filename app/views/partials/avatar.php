<?php /** @var string $name @var ?string $src @var string $size */ $size = $size ?? ''; ?>
<?php if (!empty($src)): ?><img class="avatar <?= e($size) ?>" src="<?= e($src) ?>" alt="<?= e($name) ?>" width="96" height="96" loading="lazy"><?php else: ?><span class="avatar <?= e($size) ?>" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($name ?: 'M', 0, 1))) ?></span><?php endif; ?>
