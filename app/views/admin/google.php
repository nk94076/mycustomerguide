<?php $host = parse_url(site('url'), PHP_URL_HOST); ?>
<?php if ($test): ?>
  <?php if ($test['error']): ?>
    <div class="a-flash error"><b>Connection failed:</b> <?= e($test['error']) ?></div>
  <?php else: ?>
    <div class="a-flash">✅ Connected!
      <?php if ($test['gsc']): ?> Search Console: <?= number_format((float)$test['gsc']['clicks']) ?> clicks, <?= number_format((float)$test['gsc']['impressions']) ?> impressions (30 days).<?php endif; ?>
      <?php if ($test['ga']): ?> GA4: <?= number_format((float)($test['ga']['totals']['activeUsers'] ?? 0)) ?> users (30 days).<?php endif; ?>
      <a href="<?= aurl('analytics') ?>">Open Analytics →</a>
    </div>
  <?php endif; ?>
<?php endif; ?>

<div class="a-grid-2 a-grid-even">
  <form method="post" action="<?= aurl('google') ?>" class="a-card">
    <?= csrf_field() ?><input type="hidden" name="do" value="save">
    <h2>🔗 Connection</h2>
    <p>Status: <?= $sa ? '<span class="a-pill s-published">key added</span> <code>' . e($sa['client_email']) . '</code>' : '<span class="a-pill s-draft">not connected</span>' ?></p>
    <label class="a-field">Service account JSON key <small><?= $sa ? 'paste a new one only to replace it' : 'paste the whole file contents' ?></small>
      <textarea name="google_sa_json" rows="6" class="a-mono" placeholder='{ "type": "service_account", "project_id": "…", "private_key": "-----BEGIN PRIVATE KEY-----…", "client_email": "…@….iam.gserviceaccount.com", … }'></textarea></label>
    <label class="a-field">Search Console property
      <input type="text" name="gsc_property" value="<?= e(setting('gsc_property')) ?>" placeholder="sc-domain:<?= e($host) ?>  or  https://<?= e($host) ?>/">
      <small>Use <code>sc-domain:<?= e($host) ?></code> for a Domain property, or the exact URL with trailing slash for a URL-prefix property.</small></label>
    <label class="a-field">GA4 Property ID <small>numbers only — GA4 → Admin → Property details (not the G-… ID)</small>
      <input type="text" name="ga4_property_id" value="<?= e(setting('ga4_property_id')) ?>" placeholder="123456789"></label>
    <div class="a-save">
      <button class="a-btn a-btn-primary" type="submit">Save</button>
    </div>
  </form>

  <div>
    <section class="a-card">
      <h2>🧭 One-time setup (about 10 minutes)</h2>
      <ol class="a-steps">
        <li>Open <a href="https://console.cloud.google.com/projectcreate" target="_blank" rel="noopener">Google Cloud Console</a> and create a project (any name, e.g. <i>mycustomerguide</i>).</li>
        <li>Enable two APIs: <a href="https://console.cloud.google.com/apis/library/searchconsole.googleapis.com" target="_blank" rel="noopener">Google Search Console API</a> and <a href="https://console.cloud.google.com/apis/library/analyticsdata.googleapis.com" target="_blank" rel="noopener">Google Analytics Data API</a>.</li>
        <li>Go to <b>IAM &amp; Admin → Service Accounts → Create service account</b>. Skip the optional roles.</li>
        <li>Open the new account → <b>Keys → Add key → Create new key → JSON</b>. A file downloads — paste its contents on the left.</li>
        <li>Copy the service account email (ends with <code>.iam.gserviceaccount.com</code>).</li>
        <li><b>Search Console</b> → Settings → Users and permissions → Add user → paste the email → permission <i>Restricted</i>.</li>
        <li><b>GA4</b> → Admin → Property access management → <b>+</b> → paste the email → role <i>Viewer</i>.</li>
        <li>Save here, then click <b>Test connection</b>.</li>
      </ol>
      <p class="a-sub">The key only gets <b>read-only</b> access. Data refreshes every 6 hours. Search Console data is ~2 days behind (that's normal).</p>
    </section>
    <?php if ($sa): ?>
    <section class="a-card" style="display:flex;gap:10px;flex-wrap:wrap">
      <form method="post" action="<?= aurl('google') ?>"><?= csrf_field() ?><input type="hidden" name="do" value="test"><button class="a-btn a-btn-primary" type="submit">🔌 Test connection</button></form>
      <form method="post" action="<?= aurl('google') ?>" onsubmit="return confirm('Remove the Google key from this site?')"><?= csrf_field() ?><input type="hidden" name="do" value="disconnect"><button class="a-btn a-btn-danger" type="submit">Disconnect</button></form>
    </section>
    <?php endif; ?>
  </div>
</div>
