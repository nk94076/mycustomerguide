<?php $c = $edit ?? []; ?>
<?php if ($errors): ?><div class="a-flash error"><?php foreach ($errors as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div><?php endif; ?>
<div class="a-grid-2 a-grid-wide">
  <div class="a-card a-card-flush">
    <table class="a-table">
      <thead><tr><th></th><th>Name</th><th>Slug</th><th>Posts</th><th>Order</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($list as $row): ?>
        <tr>
          <td><span class="a-cat-ico" style="background:<?= e($row['color']) ?>22"><?= e($row['icon']) ?></span></td>
          <td><a class="a-title" href="<?= aurl('categories', ['id' => $row['id']]) ?>"><?= e($row['name']) ?></a></td>
          <td class="a-sub">/category/<?= e($row['slug']) ?>/</td>
          <td><?= (int)$row['cnt'] ?></td>
          <td><?= (int)$row['sort_order'] ?></td>
          <td class="a-actions">
            <a href="/category/<?= e($row['slug']) ?>/" target="_blank">↗</a>
            <form method="post" action="<?= aurl('categories') ?>" onsubmit="return confirm('Delete this category? Posts in it will become uncategorized.')">
              <?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
              <button class="a-link-danger" type="submit">🗑</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$list): ?><tr><td colspan="6" class="a-muted a-center">No categories yet.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>

  <form class="a-card" method="post" action="<?= aurl('categories') ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)($c['id'] ?? 0) ?>">
    <h2><?= !empty($c['id']) ? 'Edit category' : 'Add category' ?></h2>
    <label class="a-field">Name<input type="text" name="name" value="<?= e($c['name'] ?? '') ?>" required></label>
    <label class="a-field">Slug <small>leave empty for automatic</small><input type="text" name="slug" value="<?= e($c['slug'] ?? '') ?>"></label>
    <div class="a-row-2">
      <label class="a-field">Icon (emoji)<input type="text" name="icon" value="<?= e($c['icon'] ?? '📦') ?>" maxlength="8"></label>
      <label class="a-field">Colour<input type="color" name="color" value="<?= e($c['color'] ?? '#4f46e5') ?>"></label>
    </div>
    <label class="a-field">Order <small>lower shows first</small><input type="number" name="sort_order" value="<?= (int)($c['sort_order'] ?? 0) ?>"></label>
    <label class="a-field">Description<textarea name="description" rows="3"><?= e($c['description'] ?? '') ?></textarea></label>
    <div class="a-save">
      <button class="a-btn a-btn-primary" type="submit">Save</button>
      <?php if (!empty($c['id'])): ?><a class="a-btn" href="<?= aurl('categories') ?>">Cancel</a><?php endif; ?>
    </div>
  </form>
</div>
