<div class="a-banner" style="background:#fef2f2;border-color:#fecaca;color:#991b1b">
  <div><b>⚠️ Only paste code from sources you trust.</b> This code runs on every public page for every visitor. A broken tag here can break the site layout — remove it to fix.</div>
</div>
<form method="post" action="<?= aurl('code') ?>">
  <?= csrf_field() ?>
  <section class="a-card">
    <h2>&lt;head&gt; code</h2>
    <p class="a-sub">Added just before <code>&lt;/head&gt;</code>. Use for: Google Tag Manager (head part), Meta Pixel, AdSense auto-ads, site-verification meta tags, custom CSS.</p>
    <textarea name="code_head" rows="8" class="a-code a-code-sm" spellcheck="false" placeholder="<!-- e.g. Meta Pixel / AdSense / custom <style> -->"><?= e(setting('code_head')) ?></textarea>
  </section>
  <section class="a-card">
    <h2>After &lt;body&gt; opens</h2>
    <p class="a-sub">Added right after <code>&lt;body&gt;</code>. Use for: Google Tag Manager <code>&lt;noscript&gt;</code> iframe.</p>
    <textarea name="code_body_start" rows="5" class="a-code a-code-sm" spellcheck="false"><?= e(setting('code_body_start')) ?></textarea>
  </section>
  <section class="a-card">
    <h2>Footer code (before &lt;/body&gt;)</h2>
    <p class="a-sub">Use for: chat widgets, Clarity/Hotjar heatmaps, affiliate link scripts, custom JavaScript.</p>
    <textarea name="code_footer" rows="8" class="a-code a-code-sm" spellcheck="false"><?= e(setting('code_footer')) ?></textarea>
  </section>
  <p class="a-sub">GA4 doesn't need code here — just add your Measurement ID in <a href="<?= aurl('settings') ?>">Settings &amp; SEO</a>.</p>
  <div class="a-save"><button class="a-btn a-btn-primary" type="submit">Save code</button></div>
</form>
