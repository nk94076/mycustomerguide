<?php partial('header', ['meta' => $meta]); ?>

<section class="page-hero author-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb"><a href="/">Home</a> <span>/</span> Authors <span>/</span> <?= e($author['name']) ?></nav>
    <div class="author-hero-row">
      <?php partial('avatar', ['name' => $author['name'], 'src' => $author['avatar'], 'size' => 'xl']); ?>
      <div>
        <h1><?= e($author['name']) ?></h1>
        <?php if ($author['job_title']): ?><p class="author-job"><?= e($author['job_title']) ?> at <?= e(site('name')) ?></p><?php endif; ?>
        <ul class="author-stats">
          <li><b><?= (int)($stats['reviews'] ?? 0) ?></b> reviews</li>
          <li><b><?= (int)($stats['guides'] ?? 0) ?></b> guides</li>
        </ul>
        <?php if ($social): ?>
          <div class="author-social">
            <?php foreach ($social as $s): $host = preg_replace('~^www\.~', '', (string)parse_url($s, PHP_URL_HOST)); ?>
              <a href="<?= e($s) ?>" target="_blank" rel="noopener me"><?= e($host) ?></a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container layout-sidebar">
    <div>
      <?php if ($author['bio']): ?>
        <div class="prose author-about"><h2>About <?= e(strtok($author['name'], ' ')) ?></h2><p><?= nl2br(e($author['bio'])) ?></p></div>
      <?php endif; ?>
      <h2><?= $total ? 'Latest from ' . e(strtok($author['name'], ' ')) : 'No posts yet' ?></h2>
      <div class="grid grid-2"><?php foreach ($posts as $p) partial('card', ['p' => $p]); ?></div>
      <?= $pagination ?>
    </div>
    <aside class="sidebar">
      <?php if ($author['expertise']): ?>
      <div class="widget">
        <h3 class="widget-title">🎯 Areas of expertise</h3>
        <div class="tags"><?php foreach (lines(str_replace(',', "\n", $author['expertise'])) as $t): ?><span><?= e($t) ?></span><?php endforeach; ?></div>
      </div>
      <?php endif; ?>
      <div class="widget widget-promise">
        <h3 class="widget-title">Our editorial standards</h3>
        <ul class="check-list">
          <li>Every review is based on research and hands-on use</li>
          <li>We list real downsides, not just positives</li>
          <li>Brands never pay for ratings</li>
        </ul>
        <a href="/about/" class="link-more">How we review →</a>
      </div>
    </aside>
  </div>
</section>

<?php partial('footer'); ?>
