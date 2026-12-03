<?php partial('header', ['meta' => $meta]); ?>

<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb"><a href="/">Home</a> <span>/</span> Categories</nav>
    <h1>Browse by category</h1>
    <p>Pick a category to see every review and buying guide we've written for it.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cat-grid cat-grid-lg">
      <?php foreach ($categories as $c): ?>
        <a class="cat-tile cat-tile-lg" href="<?= e(category_url($c)) ?>" style="--c:<?= e($c['color']) ?>">
          <span class="cat-ico"><?= e($c['icon']) ?></span>
          <span class="cat-name"><?= e($c['name']) ?></span>
          <?php if ($c['description']): ?><span class="cat-desc"><?= e($c['description']) ?></span><?php endif; ?>
          <span class="cat-count"><?= (int)$c['post_count'] ?> posts →</span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php partial('footer'); ?>
