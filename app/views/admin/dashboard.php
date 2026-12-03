<div class="a-stats">
  <a class="a-stat" href="<?= aurl('posts', ['type' => 'review']) ?>"><b><?= $stats['reviews'] ?></b><span>Reviews</span></a>
  <a class="a-stat" href="<?= aurl('posts', ['type' => 'article']) ?>"><b><?= $stats['articles'] ?></b><span>Guides / articles</span></a>
  <a class="a-stat" href="<?= aurl('comments') ?>"><b><?= $stats['pending'] ?></b><span>Comments to approve</span></a>
  <a class="a-stat" href="<?= aurl('messages') ?>"><b><?= $stats['messages'] ?></b><span>Unread messages</span></a>
  <a class="a-stat" href="<?= aurl('subscribers') ?>"><b><?= $stats['subscribers'] ?></b><span>Subscribers</span></a>
  <div class="a-stat"><b><?= number_format($stats['views']) ?></b><span>Total page views</span></div>
</div>

<div class="a-quick">
  <a class="a-btn a-btn-primary" href="<?= aurl('edit', ['type' => 'review']) ?>">＋ New review</a>
  <a class="a-btn" href="<?= aurl('edit', ['type' => 'article']) ?>">＋ New guide / article</a>
  <a class="a-btn" href="<?= aurl('edit', ['type' => 'page']) ?>">＋ New page</a>
</div>

<div class="a-grid-2">
  <section class="a-card">
    <h2>Recently edited</h2>
    <table class="a-table">
      <thead><tr><th>Title</th><th>Type</th><th>Status</th><th>Views</th></tr></thead>
      <tbody>
      <?php foreach ($recent as $p): ?>
        <tr>
          <td><a href="<?= aurl('edit', ['id' => $p['id']]) ?>"><?= e($p['title']) ?></a></td>
          <td><span class="a-pill t-<?= e($p['type']) ?>"><?= e($p['type']) ?></span></td>
          <td><span class="a-pill s-<?= e($p['status']) ?>"><?= e($p['status']) ?></span></td>
          <td><?= (int)$p['views'] ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$recent): ?><tr><td colspan="4" class="a-muted">No posts yet.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </section>

  <div>
    <section class="a-card">
      <h2>Most viewed</h2>
      <ol class="a-list">
        <?php foreach ($popular as $p): ?>
          <li><a href="/<?= e($p['slug']) ?>/" target="_blank"><?= e($p['title']) ?></a><span><?= number_format((int)$p['views']) ?></span></li>
        <?php endforeach; ?>
      </ol>
    </section>
    <section class="a-card">
      <h2>Waiting for approval</h2>
      <?php foreach ($pendingComments as $c): ?>
        <div class="a-mini-comment"><b><?= e($c['name']) ?></b> on <i><?= e($c['post_title']) ?></i><p><?= e(excerpt($c['body'], 110)) ?></p></div>
      <?php endforeach; ?>
      <?php if (!$pendingComments): ?><p class="a-muted">All caught up 🎉</p><?php else: ?><a href="<?= aurl('comments') ?>">Moderate comments →</a><?php endif; ?>
    </section>
  </div>
</div>
