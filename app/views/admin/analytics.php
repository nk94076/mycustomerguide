<?php
$t = $r['totals'];
$visitors = (int)$t['visitors'];
$views = (int)$t['views'];
$delta = function ($now, $before) {
    $before = (int)$before;
    if ($before === 0) return '';
    $pct = round(((int)$now - $before) / $before * 100);
    return '<small class="' . ($pct >= 0 ? 'up' : 'down') . '">' . ($pct >= 0 ? '▲' : '▼') . ' ' . abs($pct) . '%</small>';
};
$bar = function (array $list, string $key) {
    $max = max(1, ...array_map(fn($x) => (int)$x[$key], $list ?: [[$key => 1]]));
    return fn($v) => round((int)$v / $max * 100);
};
$channelIcons = ['Organic Search' => '🔍', 'Direct' => '🔗', 'Social' => '💬', 'Referral' => '↗️', 'Paid' => '💰', 'Email' => '📧', 'AI Assistants' => '🤖'];
$totalVisits = array_sum(array_map(fn($c) => (int)$c['visits'], $r['channels'])) ?: 1;
?>
<div class="a-toolbar">
  <div class="a-tabs">
    <?php foreach ([1 => 'Today', 7 => '7 days', 30 => '30 days', 90 => '90 days', 365 => '12 months'] as $d => $label): ?>
      <a href="<?= aurl('analytics', ['days' => $d]) ?>" class="<?= $r['days'] === $d ? 'on' : '' ?>"><?= $label ?></a>
    <?php endforeach; ?>
  </div>
  <span class="a-live"><span class="dot"></span> <?= $r['live'] ?> online now</span>
</div>

<div class="a-stats">
  <div class="a-stat"><b><?= number_format($visitors) ?> <?= $delta($visitors, $r['prev']['visitors']) ?></b><span>Visitors</span></div>
  <div class="a-stat"><b><?= number_format($views) ?> <?= $delta($views, $r['prev']['views']) ?></b><span>Page views</span></div>
  <div class="a-stat"><b><?= number_format((int)$t['visits']) ?></b><span>Visits (sessions)</span></div>
  <div class="a-stat"><b><?= $visitors ? number_format($views / $visitors, 1) : '0' ?></b><span>Pages per visitor</span></div>
  <div class="a-stat"><b><?= number_format($r['today']) ?></b><span>Visitors today</span></div>
</div>

<section class="a-card">
  <h2>Visitors per day <small class="a-sub">— solid: visitors · dashed: page views</small></h2>
  <?= svg_chart($r['daily']) ?>
</section>

<div class="a-grid-2 a-grid-even">
  <section class="a-card">
    <h2>Where visitors come from</h2>
    <?php foreach ($r['channels'] as $c): $pct = round($c['visits'] / $totalVisits * 100); ?>
      <div class="a-barrow"><span><?= $channelIcons[$c['label']] ?? '•' ?> <?= e($c['label']) ?></span><b><?= number_format((int)$c['visits']) ?> <small><?= $pct ?>%</small></b><i style="width:<?= $pct ?>%"></i></div>
    <?php endforeach; ?>
    <?php if (!$r['channels']): ?><p class="a-muted">No visits yet in this period.</p><?php endif; ?>
  </section>
  <section class="a-card">
    <h2>Top sources</h2>
    <?php $w = $bar($r['sources'], 'visits'); foreach ($r['sources'] as $s): ?>
      <div class="a-barrow"><span><?= e($s['label']) ?> <small class="a-sub"><?= e($s['channel']) ?></small></span><b><?= number_format((int)$s['visits']) ?></b><i style="width:<?= $w($s['visits']) ?>%"></i></div>
    <?php endforeach; ?>
    <?php if (!$r['sources']): ?><p class="a-muted">—</p><?php endif; ?>
  </section>
</div>

<section class="a-card a-card-flush">
  <h2 class="a-pad-h">Top pages</h2>
  <table class="a-table">
    <thead><tr><th>Page</th><th>Visitors</th><th>Views</th></tr></thead>
    <tbody>
    <?php foreach ($r['pages'] as $p): ?>
      <tr><td><a href="<?= e($p['label']) ?>" target="_blank"><?= e($p['title'] === $p['label'] ? $p['label'] : $p['title']) ?></a><div class="a-sub"><?= e($p['label']) ?></div></td><td><?= number_format((int)$p['visitors']) ?></td><td><?= number_format((int)$p['views']) ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$r['pages']): ?><tr><td colspan="3" class="a-muted a-center">No data yet — visits appear here within seconds.</td></tr><?php endif; ?>
    </tbody>
  </table>
</section>

<div class="a-grid-3">
  <section class="a-card"><h2>📱 Devices</h2>
    <?php $w = $bar($r['devices'], 'visitors'); foreach ($r['devices'] as $x): ?><div class="a-barrow"><span><?= e($x['label']) ?></span><b><?= number_format((int)$x['visitors']) ?></b><i style="width:<?= $w($x['visitors']) ?>%"></i></div><?php endforeach; ?>
  </section>
  <section class="a-card"><h2>🌐 Browsers</h2>
    <?php $w = $bar($r['browsers'], 'visitors'); foreach ($r['browsers'] as $x): ?><div class="a-barrow"><span><?= e($x['label']) ?></span><b><?= number_format((int)$x['visitors']) ?></b><i style="width:<?= $w($x['visitors']) ?>%"></i></div><?php endforeach; ?>
  </section>
  <section class="a-card"><h2>💻 Operating systems</h2>
    <?php $w = $bar($r['os'], 'visitors'); foreach ($r['os'] as $x): ?><div class="a-barrow"><span><?= e($x['label']) ?></span><b><?= number_format((int)$x['visitors']) ?></b><i style="width:<?= $w($x['visitors']) ?>%"></i></div><?php endforeach; ?>
  </section>
</div>

<div class="a-grid-3">
  <section class="a-card"><h2>↗️ Referring websites</h2>
    <?php foreach ($r['referrers'] as $x): ?><div class="a-kv"><span><?= e($x['label']) ?></span><b><?= (int)$x['visits'] ?></b></div><?php endforeach; ?>
    <?php if (!$r['referrers']): ?><p class="a-muted">—</p><?php endif; ?>
  </section>
  <section class="a-card"><h2>🎯 Landing pages</h2>
    <?php foreach ($r['entries'] as $x): ?><div class="a-kv"><span><?= e($x['label']) ?></span><b><?= (int)$x['visits'] ?></b></div><?php endforeach; ?>
    <?php if (!$r['entries']): ?><p class="a-muted">—</p><?php endif; ?>
  </section>
  <section class="a-card"><h2>📣 UTM campaigns</h2>
    <?php foreach ($r['campaigns'] as $x): ?><div class="a-kv"><span><?= e($x['label']) ?></span><b><?= (int)$x['visits'] ?></b></div><?php endforeach; ?>
    <?php if (!$r['campaigns']): ?><p class="a-muted">Add <code>?utm_source=instagram&amp;utm_medium=social&amp;utm_campaign=diwali</code> to links you share to track them here.</p><?php endif; ?>
  </section>
</div>

<?php if ($r['countries']): ?>
<section class="a-card"><h2>🌍 Countries</h2>
  <?php foreach ($r['countries'] as $x): ?><div class="a-kv"><span><?= e($x['label']) ?></span><b><?= (int)$x['visitors'] ?></b></div><?php endforeach; ?>
</section>
<?php endif; ?>

<!-- ============ Google data ============ -->
<?php if ($google): ?>
  <?php if ($google['error']): ?><div class="a-flash error">Google data: <?= e($google['error']) ?> — <a href="<?= aurl('google') ?>">check connection</a></div><?php endif; ?>
  <?php if ($google['gsc']): $g = $google['gsc']; ?>
  <h2 class="a-section-title">🔍 Google Search Console <small class="a-sub">last <?= (int)$google['days'] ?> days · updated <?= e(date('j M, H:i', (int)$google['at'])) ?></small></h2>
  <div class="a-stats">
    <div class="a-stat"><b><?= number_format((float)$g['clicks']) ?></b><span>Clicks from Google</span></div>
    <div class="a-stat"><b><?= number_format((float)$g['impressions']) ?></b><span>Impressions</span></div>
    <div class="a-stat"><b><?= number_format($g['ctr'] * 100, 1) ?>%</b><span>Avg. CTR</span></div>
    <div class="a-stat"><b><?= number_format((float)$g['position'], 1) ?></b><span>Avg. position</span></div>
  </div>
  <div class="a-grid-2 a-grid-even">
    <section class="a-card a-card-flush"><h2 class="a-pad-h">Top search queries</h2>
      <table class="a-table"><thead><tr><th>Query</th><th>Clicks</th><th>Impr.</th><th>Pos.</th></tr></thead><tbody>
      <?php foreach ($g['queries'] as $x): ?><tr><td><?= e($x['q']) ?></td><td><?= (int)$x['clicks'] ?></td><td><?= number_format((float)$x['impr']) ?></td><td><?= number_format((float)$x['pos'], 1) ?></td></tr><?php endforeach; ?>
      <?php if (!$g['queries']): ?><tr><td colspan="4" class="a-muted a-center">No search data yet (new sites take a few weeks).</td></tr><?php endif; ?>
      </tbody></table>
    </section>
    <section class="a-card a-card-flush"><h2 class="a-pad-h">Top pages in Google</h2>
      <table class="a-table"><thead><tr><th>Page</th><th>Clicks</th><th>Pos.</th></tr></thead><tbody>
      <?php foreach ($g['pages'] as $x): ?><tr><td><?= e(parse_url($x['page'], PHP_URL_PATH) ?: $x['page']) ?></td><td><?= (int)$x['clicks'] ?></td><td><?= number_format((float)$x['pos'], 1) ?></td></tr><?php endforeach; ?>
      </tbody></table>
    </section>
  </div>
  <?php endif; ?>

  <?php if ($google['ga']): $ga = $google['ga']; ?>
  <h2 class="a-section-title">📊 Google Analytics 4 <small class="a-sub">last <?= (int)$google['days'] ?> days</small></h2>
  <div class="a-stats">
    <div class="a-stat"><b><?= number_format((float)($ga['totals']['activeUsers'] ?? 0)) ?></b><span>Users</span></div>
    <div class="a-stat"><b><?= number_format((float)($ga['totals']['sessions'] ?? 0)) ?></b><span>Sessions</span></div>
    <div class="a-stat"><b><?= number_format((float)($ga['totals']['screenPageViews'] ?? 0)) ?></b><span>Page views</span></div>
    <div class="a-stat"><b><?= gmdate('i:s', (int)($ga['totals']['averageSessionDuration'] ?? 0)) ?></b><span>Avg. session</span></div>
  </div>
  <div class="a-grid-3">
    <section class="a-card"><h2>Channels</h2><?php foreach ($ga['channels'] as $x): ?><div class="a-kv"><span><?= e($x['sessionDefaultChannelGroup']) ?></span><b><?= number_format($x['sessions']) ?></b></div><?php endforeach; ?></section>
    <section class="a-card"><h2>Countries</h2><?php foreach ($ga['countries'] as $x): ?><div class="a-kv"><span><?= e($x['country']) ?></span><b><?= number_format($x['activeUsers']) ?></b></div><?php endforeach; ?></section>
    <section class="a-card"><h2>Cities</h2><?php foreach ($ga['cities'] as $x): ?><div class="a-kv"><span><?= e($x['city']) ?></span><b><?= number_format($x['activeUsers']) ?></b></div><?php endforeach; ?></section>
  </div>
  <?php endif; ?>
<?php elseif (can('admin')): ?>
  <div class="a-banner" style="background:#eef2ff;border-color:#c7d2fe;color:#312e81">
    <div><b>Want Google search keywords, countries and cities here too?</b> Connect Search Console &amp; GA4 once.</div>
    <a class="a-btn" href="<?= aurl('google') ?>">🔗 Connect Google</a>
  </div>
<?php endif; ?>

<section class="a-card a-card-flush">
  <h2 class="a-pad-h">⏱ Latest visits</h2>
  <table class="a-table"><thead><tr><th>Time</th><th>Page</th><th>Source</th><th>Device</th></tr></thead><tbody>
  <?php foreach ($r['recent'] as $x): ?><tr><td class="a-nowrap"><?= e(date('j M H:i', strtotime($x['ts']))) ?></td><td><?= e($x['path']) ?></td><td><?= e($x['source'] ?: $x['channel']) ?></td><td><?= e($x['device'] . ' · ' . $x['browser']) ?></td></tr><?php endforeach; ?>
  <?php if (!$r['recent']): ?><tr><td colspan="4" class="a-muted a-center">No visits recorded yet.</td></tr><?php endif; ?>
  </tbody></table>
</section>
<p class="a-sub">Built-in analytics are cookie-free and don't count bots or logged-in team members, so numbers will be a little lower than GA4. Raw data is kept for 13 months.</p>
