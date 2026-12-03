<?php if ($errors): ?><div class="a-flash error"><?php foreach ($errors as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div><?php endif; ?>
<form method="post" action="<?= aurl('settings') ?>" class="a-grid-2 a-grid-even">
  <?= csrf_field() ?>
  <div>
    <section class="a-card">
      <h2>🏷️ Site details</h2>
      <label class="a-field">Site name<input type="text" name="site_name" value="<?= e($v['site_name']) ?>"></label>
      <label class="a-field">Tagline<input type="text" name="site_tagline" value="<?= e($v['site_tagline']) ?>"></label>
      <label class="a-field">Description <small>(homepage meta description, ~155 characters)</small><textarea name="site_description" rows="3" maxlength="300"><?= e($v['site_description']) ?></textarea></label>
      <label class="a-field">Contact email<input type="email" name="site_email" value="<?= e($v['site_email']) ?>"></label>
    </section>

    <section class="a-card">
      <h2>🌐 Social profiles <small class="a-sub">(used in footer + Organization schema “sameAs”)</small></h2>
      <?php foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'twitter' => 'X / Twitter', 'youtube' => 'YouTube', 'linkedin' => 'LinkedIn', 'pinterest' => 'Pinterest'] as $k => $label): ?>
        <label class="a-field"><?= $label ?><input type="url" name="social_<?= $k ?>" value="<?= e($v['social_' . $k]) ?>" placeholder="https://"></label>
      <?php endforeach; ?>
    </section>
  </div>

  <div>
    <section class="a-card">
      <h2>🔍 Google & Bing</h2>
      <label class="a-field">Google Analytics 4 — Measurement ID<input type="text" name="ga4_id" value="<?= e($v['ga4_id']) ?>" placeholder="G-XXXXXXXXXX"></label>
      <label class="a-field">Google Search Console verification <small>paste the HTML-tag code (or the whole &lt;meta&gt; tag)</small><input type="text" name="google_verification" value="<?= e($v['google_verification']) ?>" placeholder="abc123…"></label>
      <label class="a-field">Bing Webmaster verification <small>msvalidate.01 code</small><input type="text" name="bing_verification" value="<?= e($v['bing_verification']) ?>"></label>
      <label class="a-check"><input type="checkbox" name="indexnow_enabled" value="1" <?= $v['indexnow_enabled'] === '1' ? 'checked' : '' ?>> Ping Bing/IndexNow automatically when I publish or update a post</label>
      <div class="a-help">
        <b>Submit in Search Console &amp; Bing:</b>
        <code><?= e(abs_url('sitemap.xml')) ?></code><br>
        IndexNow key file: <a href="/<?= e(setting('indexnow_key')) ?>.txt" target="_blank">/<?= e(setting('indexnow_key')) ?>.txt</a>
      </div>
    </section>

    <section class="a-card">
      <h2>💬 Comments</h2>
      <label class="a-check"><input type="checkbox" name="moderate_comments" value="1" <?= $v['moderate_comments'] === '1' ? 'checked' : '' ?>> New comments need my approval before they show</label>
    </section>

    <section class="a-card">
      <h2>💡 Affiliate disclosure box</h2>
      <label class="a-field">Text shown at the top of every review <small>leave empty for default</small><textarea name="disclosure_text" rows="2"><?= e($v['disclosure_text']) ?></textarea></label>
    </section>

    <div class="a-save"><button class="a-btn a-btn-primary" type="submit">Save settings</button></div>
  </div>
</form>
