<div class="a-card a-card-flush">
  <?php foreach ($list as $m): ?>
    <div class="a-comment <?= $m['is_read'] ? 'is-read' : 'is-unread' ?>">
      <div style="flex:1">
        <div class="a-comment-head">
          <b><?= e($m['name']) ?></b>
          <a href="mailto:<?= e($m['email']) ?>?subject=<?= rawurlencode('Re: ' . ($m['subject'] ?: site('name'))) ?>"><?= e($m['email']) ?></a>
          <span class="a-sub"><?= e(date('j M Y, H:i', strtotime($m['created_at']))) ?></span>
        </div>
        <?php if ($m['subject']): ?><p><b><?= e($m['subject']) ?></b></p><?php endif; ?>
        <p><?= nl2br(e($m['body'])) ?></p>
        <div class="a-comment-actions">
          <form method="post" action="<?= aurl('messages') ?>" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><button class="a-link"><?= $m['is_read'] ? 'Mark unread' : 'Mark read' ?></button></form>
          <form method="post" action="<?= aurl('messages') ?>" style="display:inline" onsubmit="return confirm('Delete message?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><input type="hidden" name="do" value="delete"><button class="a-link a-link-danger">Delete</button></form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
  <?php if (!$list): ?><p class="a-muted a-center a-pad">No messages yet. They arrive from the Contact page form.</p><?php endif; ?>
</div>
