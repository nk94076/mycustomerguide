<?php partial('header', ['meta' => $meta]); ?>

<section class="hero">
  <div class="container hero-inner">
    <div class="hero-copy">
      <?php if (content('hero_eyebrow') !== ''): ?><span class="eyebrow"><?= e(content('hero_eyebrow')) ?></span><?php endif; ?>
      <h1><?= highlight(content('hero_title')) ?></h1>
      <p class="lead"><?= e(content('hero_text')) ?></p>
      <form class="hero-search" action="/search" method="get" role="search">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
        <input type="search" name="q" placeholder="<?= e(content('hero_placeholder')) ?>" aria-label="Search reviews">
        <button class="btn btn-primary" type="submit">Search</button>
      </form>
      <ul class="trust-row">
        <?php if ($reviewCount > 0): ?><li><b><?= (int)$reviewCount ?></b> in-depth reviews</li><?php endif; ?>
        <li><b><?= count($categories) ?></b> categories</li>
        <?php [$t3a, $t3b] = array_pad(array_map('trim', explode('|', content('trust_3'), 2)), 2, ''); if ($t3a !== ''): ?><li><b><?= e($t3a) ?></b> <?= e($t3b) ?></li><?php endif; ?>
      </ul>
    </div>

    <?php if ($featured): $top = $featured[0]; ?>
    <a class="hero-feature" href="<?= e(post_url($top)) ?>">
      <div class="hero-feature-media"><?php partial('thumb', ['p' => $top, 'size' => 'lg']); ?></div>
      <div class="hero-feature-body">
        <span class="badge badge-pick">⭐ Editor's Pick</span>
        <h2><?= e($top['title']) ?></h2>
        <div class="hero-score">
          <span class="big-score"><?= number_format((float)$top['rating'], 1) ?></span>
          <div><?= stars((float)$top['rating']) ?><small><?= e(rating_label((float)$top['rating'])) ?></small></div>
          <?php if ($top['price']): ?><span class="price-tag"><?= e($top['price']) ?></span><?php endif; ?>
        </div>
      </div>
    </a>
    <?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div><h2><?= e(content('cat_title')) ?></h2><p><?= e(content('cat_text')) ?></p></div>
      <a href="/categories/" class="link-more">All categories →</a>
    </div>
    <div class="cat-grid">
      <?php foreach ($categories as $c): ?>
        <a class="cat-tile" href="<?= e(category_url($c)) ?>" style="--c:<?= e($c['color']) ?>">
          <span class="cat-ico"><?= e($c['icon']) ?></span>
          <span class="cat-name"><?= e($c['name']) ?></span>
          <span class="cat-count"><?= (int)$c['post_count'] ?> posts</span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if (count($featured) > 1): ?>
<section class="section section-tint">
  <div class="container">
    <div class="section-head">
      <div><h2>Featured reviews</h2><p>Our most recommended picks right now.</p></div>
      <a href="/reviews/" class="link-more">All reviews →</a>
    </div>
    <div class="grid grid-4">
      <?php foreach (array_slice($featured, 1) as $p) partial('card', ['p' => $p]); ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section">
  <div class="container layout-sidebar">
    <div>
      <div class="section-head">
        <div><h2>Latest reviews</h2><p>Fresh, hands-on verdicts.</p></div>
        <a href="/reviews/" class="link-more">See all →</a>
      </div>
      <?php if ($latestReviews): ?>
        <div class="grid grid-2">
          <?php foreach ($latestReviews as $p) partial('card', ['p' => $p]); ?>
        </div>
      <?php else: ?>
        <p class="empty">No reviews yet — add your first one from the admin panel.</p>
      <?php endif; ?>
    </div>

    <aside class="sidebar">
      <div class="widget">
        <h3 class="widget-title">🏆 Top rated</h3>
        <ol class="rank-list">
          <?php foreach ($topRated as $i => $p): ?>
            <li>
              <span class="rank"><?= $i + 1 ?></span>
              <a href="<?= e(post_url($p)) ?>" class="rank-body">
                <strong><?= e($p['product_name'] ?: $p['title']) ?></strong>
                <span><?= stars((float)$p['rating'], 'sm') ?> <?= number_format((float)$p['rating'], 1) ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ol>
      </div>
      <div class="widget widget-promise">
        <h3 class="widget-title"><?= e(content('howwe_title')) ?></h3>
        <ul class="check-list">
          <?php foreach (lines(content('howwe_items')) as $li): ?><li><?= e($li) ?></li><?php endforeach; ?>
        </ul>
        <a href="/about/" class="link-more">Our review process →</a>
      </div>
    </aside>
  </div>
</section>

<?php if ($guides): ?>
<section class="section section-tint">
  <div class="container">
    <div class="section-head">
      <div><h2>Buying guides</h2><p>Know what to look for before you buy.</p></div>
      <a href="/blog/" class="link-more">All guides →</a>
    </div>
    <div class="grid grid-4">
      <?php foreach ($guides as $p) partial('card', ['p' => $p]); ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php partial('footer'); ?>
