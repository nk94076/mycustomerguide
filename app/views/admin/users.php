<div class="a-toolbar">
  <p class="a-sub">Admins manage everything · Editors publish &amp; moderate · Authors write drafts for review</p>
  <a class="a-btn a-btn-primary" href="<?= aurl('user_edit') ?>">＋ Add user</a>
</div>
<div class="a-card a-card-flush">
  <table class="a-table">
    <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Posts</th><th>Last login</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($list as $u): ?>
      <tr>
        <td><a class="a-title" href="<?= aurl('user_edit', ['id' => $u['id']]) ?>"><?= e($u['name']) ?></a><?php if ((int)$u['id'] === (int)$user['id']): ?> <span class="a-sub">(you)</span><?php endif; ?><div class="a-sub"><?= e($u['job_title'] ?? '') ?></div></td>
        <td><?= e($u['email']) ?></td>
        <td><span class="a-pill role-<?= e($u['role']) ?>"><?= e($u['role']) ?></span></td>
        <td><?= (int)$u['posts'] ?></td>
        <td class="a-nowrap"><?= $u['last_login'] ? e(date('j M Y, H:i', strtotime($u['last_login']))) : '<span class="a-sub">never</span>' ?></td>
        <td><?= $u['is_active'] ? '<span class="a-pill s-published">active</span>' : '<span class="a-pill s-draft">disabled</span>' ?></td>
        <td class="a-actions">
          <?php if (!empty($u['slug'])): ?><a href="/author/<?= e($u['slug']) ?>/" target="_blank" title="Author page">↗</a><?php endif; ?>
          <?php if ((int)$u['id'] !== (int)$user['id']): ?>
          <form method="post" action="<?= aurl('users') ?>" onsubmit="return confirm('Delete <?= e(addslashes($u['name'])) ?>? Their posts will be moved to you.')">
            <?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
            <button class="a-link-danger" type="submit">🗑</button>
          </form>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
