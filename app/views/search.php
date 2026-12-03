<?php partial('header', ['meta' => $meta]); ?>

<section class="page-hero">
  <div class="container">
    <h1><?= $term !== '' ? 'Results for “' . e($term) . '”' : 'Search' ?></h1>
    <form class="hero-search hero-search-sm" action="/search" method="get" role="search">
      <input type="search" name="q" value="<?= e($term) ?>" placeholder="Search reviews, products, guides…" aria-label="Search" autofocus>
      <button class="btn btn-primary" type="submit">Search</button>
    </form>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if ($term === ''): ?>
      <p class="empty">Type something to search our reviews and guides.</p>
    <?php elseif (!$posts): ?>
      <p class="empty">No results found. Try a different word, or <a href="/categories/">browse categories</a>.</p>
    <?php else: ?>
      <p class="result-count"><?= (int)$total ?> result<?= $total === 1 ? '' : 's' ?></p>
      <div class="grid grid-3">
        <?php foreach ($posts as $p) partial('card', ['p' => $p]); ?>
      </div>
      <?= $pagination ?>
    <?php endif; ?>
  </div>
</section>

<?php partial('footer'); ?>
