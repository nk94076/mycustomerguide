<?php partial('header', ['meta' => $meta]); ?>

<section class="section">
  <div class="container narrow center">
    <p class="big-404">404</p>
    <h1>We couldn't find that page</h1>
    <p class="lead">It may have moved or been removed. Try searching instead:</p>
    <form class="hero-search hero-search-sm" action="/search" method="get" role="search">
      <input type="search" name="q" placeholder="Search reviews…" aria-label="Search">
      <button class="btn btn-primary" type="submit">Search</button>
    </form>
    <p><a href="/" class="btn btn-ghost">← Back to home</a></p>
  </div>
  <?php if ($popular): ?>
  <div class="container">
    <h2 class="center">Popular right now</h2>
    <div class="grid grid-4"><?php foreach ($popular as $p) partial('card', ['p' => $p]); ?></div>
  </div>
  <?php endif; ?>
</section>

<?php partial('footer'); ?>
