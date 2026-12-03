<div class="a-toolbar">
  <div class="a-tabs">
    <?php foreach (['' => 'All', 'review' => 'Reviews', 'article' => 'Guides', 'page' => 'Pages'] as $k => $label): ?>
      <a href="<?= aurl('posts', array_filter(['type' => $k, 'status' => $status])) ?>" class="<?= $type === $k ? 'on' : '' ?>"><?= $label ?></a>
    <?php endforeach; ?>
  </div>
  <form class="a-search" method="get" action="/admin/">
    <input type="hidden" name="a" value="posts">
    <?php if ($type): ?><input type="hidden" name="type" value="<?= e($type) ?>"><?php endif; ?>
    <select name="status" onchange="this.form.submit()">
      <option value="">Any status</option>
      <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Published</option>
      <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft</option>
    </select>
    <input type="search" name="s" value="<?= e($s) ?>" placeholder="Search title…">
    <button class="a-btn" type="submit">Filter</button>
  </form>
  <a class="a-btn a-btn-primary" href="<?= aurl('edit', ['type' => $type ?: 'review']) ?>">＋ New</a>
</div>

<div class="a-card a-card-flush">
  <table class="a-table">
    <thead><tr><th>Title</th><th>Type</th><th>Category</th><th>Rating</th><th>Status</th><th>Views</th><th>Updated</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($list as $p): ?>
      <tr>
        <td>
          <a class="a-title" href="<?= aurl('edit', ['id' => $p['id']]) ?>"><?= e($p['title']) ?></a>
          <?php if ($p['featured']): ?><span class="a-pill s-featured">★ featured</span><?php endif; ?>
          <div class="a-sub">/<?= e($p['slug']) ?>/ · 💬 <?= (int)$p['comment_count'] ?> · ✍️ <?= e($p['author_name'] ?? '—') ?></div>
        </td>
        <td><span class="a-pill t-<?= e($p['type']) ?>"><?= e($p['type']) ?></span></td>
        <td><?= e($p['category_name'] ?? '—') ?></td>
        <td><?= $p['rating'] !== null ? '⭐ ' . e($p['rating']) : '—' ?></td>
        <td><span class="a-pill s-<?= e($p['status']) ?>"><?= e($p['status']) ?></span>
          <?php if ($p['status'] === 'published' && strtotime((string)$p['published_at']) > time()): ?><div class="a-sub">scheduled <?= e(nice_date($p['published_at'])) ?></div><?php endif; ?></td>
        <td><?= number_format((int)$p['views']) ?></td>
        <td class="a-nowrap"><?= e(nice_date($p['updated_at'])) ?></td>
        <td class="a-actions">
          <?php if ($p['status'] === 'published'): ?><a href="/<?= e($p['slug']) ?>/" target="_blank" title="View">↗</a><?php endif; ?>
          <?php if (can('posts.all') || $p['status'] === 'draft'): ?><form method="post" action="<?= aurl('delete') ?>" onsubmit="return confirm('Delete “<?= e(addslashes($p['title'])) ?>”? This cannot be undone.')">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
            <button type="submit" class="a-link-danger" title="Delete">🗑</button>
          </form><?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$list): ?><tr><td colspan="8" class="a-muted a-center">Nothing found.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<?= $pagination ?>
