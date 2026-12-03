<?php partial('header', ['meta' => $meta]); ?>

<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb"><a href="/">Home</a> <span>/</span> <?= e($heading) ?></nav>
    <h1><?= e($heading) ?></h1>
    <p><?= e($subheading) ?></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if ($posts): ?>
      <div class="grid grid-3">
        <?php foreach ($posts as $p) partial('card', ['p' => $p]); ?>
      </div>
      <?= $pagination ?>
    <?php else: ?>
      <p class="empty">Nothing published here yet. Check back soon!</p>
    <?php endif; ?>
  </div>
</section>

<?php partial('footer'); ?>
