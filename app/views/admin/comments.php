<div class="a-toolbar">
  <div class="a-tabs">
    <?php foreach (['pending' => 'Pending', 'approved' => 'Approved', 'spam' => 'Spam'] as $k => $label): ?>
      <a href="<?= aurl('comments', ['status' => $k]) ?>" class="<?= $status === $k ? 'on' : '' ?>"><?= $label ?> <em><?= (int)($counts[$k] ?? 0) ?></em></a>
    <?php endforeach; ?>
  </div>
</div>
<form method="post" action="<?= aurl('comments', ['status' => $status]) ?>" class="a-card a-card-flush">
  <?= csrf_field() ?>
  <div class="a-bulk">
    <label class="a-check"><input type="checkbox" onclick="document.querySelectorAll('.cb').forEach(c=>c.checked=this.checked)"> Select all</label>
    <?php if ($status !== 'approved'): ?><button class="a-btn a-btn-sm a-btn-primary" name="do" value="approved">✓ Approve</button><?php endif; ?>
    <?php if ($status !== 'pending'): ?><button class="a-btn a-btn-sm" name="do" value="pending">↺ Unapprove</button><?php endif; ?>
    <?php if ($status !== 'spam'): ?><button class="a-btn a-btn-sm" name="do" value="spam">🚫 Spam</button><?php endif; ?>
    <button class="a-btn a-btn-sm a-btn-danger" name="do" value="delete" onclick="return confirm('Delete selected?')">🗑 Delete</button>
  </div>
  <?php foreach ($list as $c): ?>
    <div class="a-comment">
      <input type="checkbox" class="cb" name="ids[]" value="<?= (int)$c['id'] ?>">
      <div>
        <div class="a-comment-head">
          <b><?= e($c['name']) ?></b>
          <?php if ($c['email']): ?><span class="a-sub"><?= e($c['email']) ?></span><?php endif; ?>
          <?php if ($c['rating']): ?><span class="a-stars"><?= str_repeat('★', (int)$c['rating']) . str_repeat('☆', 5 - (int)$c['rating']) ?></span><?php endif; ?>
          <span class="a-sub">on <a href="/<?= e($c['post_slug']) ?>/" target="_blank"><?= e($c['post_title']) ?></a> · <?= e(date('j M Y, H:i', strtotime($c['created_at']))) ?> · IP <?= e($c['ip']) ?></span>
        </div>
        <p><?= nl2br(e($c['body'])) ?></p>
        <div class="a-comment-actions">
          <?php if ($status !== 'approved'): ?><button class="a-link" name="do" value="approved" onclick="this.closest('.a-comment').querySelector('.cb').checked=true">Approve</button><?php endif; ?>
          <?php if ($status !== 'spam'): ?><button class="a-link" name="do" value="spam" onclick="this.closest('.a-comment').querySelector('.cb').checked=true">Spam</button><?php endif; ?>
          <button class="a-link a-link-danger" name="do" value="delete" onclick="this.closest('.a-comment').querySelector('.cb').checked=true;return confirm('Delete?')">Delete</button>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
  <?php if (!$list): ?><p class="a-muted a-center a-pad">No <?= e($status) ?> comments.</p><?php endif; ?>
</form>
