<div class="a-toolbar">
  <p><b><?= (int)$total ?></b> subscribers</p>
  <a class="a-btn" href="<?= aurl('subscribers', ['export' => 'csv']) ?>">⬇ Export CSV</a>
</div>
<div class="a-card a-card-flush">
  <table class="a-table">
    <thead><tr><th>Email</th><th>Subscribed</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($list as $s): ?>
      <tr>
        <td><?= e($s['email']) ?></td>
        <td><?= e(date('j M Y', strtotime($s['created_at']))) ?></td>
        <td class="a-actions"><form method="post" action="<?= aurl('subscribers') ?>" onsubmit="return confirm('Remove subscriber?')"><?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int)$s['id'] ?>"><button class="a-link-danger">🗑</button></form></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$list): ?><tr><td colspan="3" class="a-muted a-center">No subscribers yet.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
