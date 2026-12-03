<?php $c = fn($k) => e(content($k)); ?>
<form method="post" action="<?= aurl('content') ?>" class="a-grid-2 a-grid-even">
  <?= csrf_field() ?>
  <div>
    <section class="a-card">
      <h2>🏠 Homepage hero</h2>
      <label class="a-field">Small badge text<input type="text" name="hero_eyebrow" value="<?= $c('hero_eyebrow') ?>"></label>
      <label class="a-field">Main heading <small>wrap words in *stars* for the colour highlight</small><input type="text" name="hero_title" value="<?= $c('hero_title') ?>"></label>
      <label class="a-field">Intro text<textarea name="hero_text" rows="3"><?= $c('hero_text') ?></textarea></label>
      <label class="a-field">Search box placeholder<input type="text" name="hero_placeholder" value="<?= $c('hero_placeholder') ?>"></label>
      <label class="a-field">3rd trust stat <small><code>Bold part | rest</code> — the first two (reviews, categories) count automatically</small><input type="text" name="trust_3" value="<?= $c('trust_3') ?>"></label>
    </section>
    <section class="a-card">
      <h2>🗂️ Category section</h2>
      <label class="a-field">Heading<input type="text" name="cat_title" value="<?= $c('cat_title') ?>"></label>
      <label class="a-field">Sub-text<input type="text" name="cat_text" value="<?= $c('cat_text') ?>"></label>
    </section>
    <section class="a-card">
      <h2>✅ “How we review” box</h2>
      <label class="a-field">Heading<input type="text" name="howwe_title" value="<?= $c('howwe_title') ?>"></label>
      <label class="a-field">Points <small>one per line</small><textarea name="howwe_items" rows="5"><?= $c('howwe_items') ?></textarea></label>
    </section>
  </div>
  <div>
    <section class="a-card">
      <h2>🧭 Header menu</h2>
      <label class="a-field">One item per line as <code>Label | /link</code>. Put <code>[categories]</code> where the Categories dropdown should appear.
        <textarea name="menu_header" rows="7" class="a-mono"><?= $c('menu_header') ?></textarea></label>
    </section>
    <section class="a-card">
      <h2>📬 Newsletter strip</h2>
      <label class="a-check"><input type="checkbox" name="newsletter_on" value="1" <?= content('newsletter_on') === '1' ? 'checked' : '' ?>> Show newsletter signup above the footer</label>
      <label class="a-field">Heading<input type="text" name="newsletter_title" value="<?= $c('newsletter_title') ?>"></label>
      <label class="a-field">Text<input type="text" name="newsletter_text" value="<?= $c('newsletter_text') ?>"></label>
    </section>
    <section class="a-card">
      <h2>🦶 Footer</h2>
      <label class="a-field">About text <small>empty = site description</small><textarea name="footer_about" rows="3"><?= $c('footer_about') ?></textarea></label>
      <label class="a-field">“Explore” links <small><code>Label | /link</code></small><textarea name="menu_explore" rows="4" class="a-mono"><?= $c('menu_explore') ?></textarea></label>
      <label class="a-field">“Company” links <small>empty = all published pages automatically</small><textarea name="menu_company" rows="4" class="a-mono" placeholder="About Us | /about/&#10;Contact | /contact/"><?= $c('menu_company') ?></textarea></label>
      <label class="a-field">Copyright line <small><code>{year}</code> and <code>{site}</code> are filled in</small><input type="text" name="footer_copyright" value="<?= $c('footer_copyright') ?>"></label>
    </section>
    <div class="a-save">
      <button class="a-btn a-btn-primary" type="submit">Save content</button>
      <a class="a-btn" href="/" target="_blank">View site ↗</a>
    </div>
    <p class="a-sub" style="margin-top:14px">Pages like About, Contact or Privacy are edited under <a href="<?= aurl('posts', ['type' => 'page']) ?>">Posts → Pages</a>.</p>
  </div>
</form>
<form method="post" action="<?= aurl('content') ?>" onsubmit="return confirm('Reset all site content to the original text?')" style="margin-top:6px">
  <?= csrf_field() ?><input type="hidden" name="do" value="reset"><button class="a-link a-link-danger" type="submit">Reset content to defaults</button>
</form>
