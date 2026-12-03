<?php
/** @var array $p */
$isReview = $p['type'] === 'review';
?>
<article class="card">
  <a href="<?= e(post_url($p)) ?>" class="card-media">
    <?php partial('thumb', ['p' => $p]); ?>
    <span class="badge <?= $isReview ? 'badge-review' : 'badge-guide' ?>"><?= $isReview ? 'Review' : 'Guide' ?></span>
    <?php if ($isReview && $p['rating'] !== null): ?>
      <span class="score-chip" title="Our rating"><?= number_format((float)$p['rating'], 1) ?></span>
    <?php endif; ?>
  </a>
  <div class="card-body">
    <?php if (!empty($p['category_name'])): ?>
      <a class="card-cat" href="<?= e(url('category/' . $p['category_slug'] . '/')) ?>" style="--c:<?= e($p['category_color']) ?>"><?= e($p['category_name']) ?></a>
    <?php endif; ?>
    <h3 class="card-title"><a href="<?= e(post_url($p)) ?>"><?= e($p['title']) ?></a></h3>
    <?php if ($isReview && $p['rating'] !== null): ?>
      <div class="card-rating"><?= stars((float)$p['rating']) ?> <span><?= e(rating_label((float)$p['rating'])) ?></span></div>
    <?php endif; ?>
    <p class="card-excerpt"><?= e($p['excerpt'] ?: excerpt((string)$p['content'], 120)) ?></p>
    <div class="card-meta">
      <span><?= e(nice_date($p['published_at'])) ?></span>
      <?php if ($isReview && $p['price']): ?><span class="price"><?= e($p['price']) ?></span><?php else: ?><span><?= reading_time((string)$p['content']) ?> min read</span><?php endif; ?>
    </div>
  </div>
</article>
