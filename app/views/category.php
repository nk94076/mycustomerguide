<?php partial('header', ['meta' => $meta]); ?>

<section class="page-hero cat-hero" style="--c:<?= e($cat['color']) ?>">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb"><a href="/">Home</a> <span>/</span> <a href="/categories/">Categories</a> <span>/</span> <?= e($cat['name']) ?></nav>
    <div class="cat-hero-row">
      <span class="cat-hero-ico"><?= e($cat['icon']) ?></span>
      <div>
        <h1><?= e($cat['name']) ?></h1>
        <?php if ($cat['description']): ?><p><?= e($cat['description']) ?></p><?php endif; ?>
      </div>
    </div>
    <div class="filter-tabs" role="tablist">
      <a href="<?= e(category_url($cat)) ?>" class="<?= $filter === '' ? 'active' : '' ?>">All</a>
      <a href="<?= e(category_url($cat)) ?>?type=review" class="<?= $filter === 'review' ? 'active' : '' ?>">Reviews</a>
      <a href="<?= e(category_url($cat)) ?>?type=article" class="<?= $filter === 'article' ? 'active' : '' ?>">Guides</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if ($posts): ?>
      <p class="result-count"><?= (int)$total ?> <?= $total === 1 ? 'post' : 'posts' ?></p>
      <div class="grid grid-3">
        <?php foreach ($posts as $p) partial('card', ['p' => $p]); ?>
      </div>
      <?= $pagination ?>
    <?php else: ?>
      <p class="empty">No posts in this category yet.</p>
    <?php endif; ?>
  </div>
</section>

<?php partial('footer'); ?>
