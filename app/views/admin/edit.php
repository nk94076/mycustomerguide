<?php
$p = $post;
$v = fn($k) => e($p[$k] ?? '');
$isNew = empty($p['id']);
$pubAt = !empty($p['published_at']) ? date('Y-m-d\TH:i', strtotime($p['published_at'])) : '';
?>
<?php if ($errors): ?><div class="a-flash error"><?php foreach ($errors as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div><?php endif; ?>

<form method="post" enctype="multipart/form-data" class="a-edit" id="edit-form" data-type="<?= $v('type') ?>">
  <?= csrf_field() ?>
  <div class="a-edit-main">
    <div class="a-card">
      <input class="a-title-input" type="text" name="title" value="<?= $v('title') ?>" placeholder="Post title, e.g. “Best Wireless Earbuds Under ₹3,000”" required maxlength="255" id="f-title">
      <div class="a-slug">
        <span><?= e(rtrim(site('url'), '/')) ?>/</span><input type="text" name="slug" value="<?= $v('slug') ?>" placeholder="auto-from-title" id="f-slug"><span>/</span>
        <?php if (!$isNew && ($p['status'] ?? '') === 'published'): ?><a href="/<?= $v('slug') ?>/" target="_blank">View ↗</a><?php endif; ?>
      </div>
      <label class="a-field">Short summary (shown on cards &amp; under the title)
        <textarea name="excerpt" rows="2" maxlength="400"><?= $v('excerpt') ?></textarea>
      </label>
    </div>

    <div class="a-card show-review">
      <h2>⭐ Review box</h2>
      <div class="a-row-3">
        <label class="a-field">Product name<input type="text" name="product_name" value="<?= $v('product_name') ?>" placeholder="e.g. boAt Airdopes 141"></label>
        <label class="a-field">Our rating (0–5)
          <span class="a-rating-input"><input type="number" name="rating" step="0.1" min="0" max="5" value="<?= $v('rating') ?>" id="f-rating"><output id="f-rating-out"></output></span>
        </label>
        <label class="a-field">Price<input type="text" name="price" value="<?= $v('price') ?>" placeholder="₹1,299"></label>
      </div>
      <div class="a-row-2">
        <label class="a-field">Affiliate / buy link<input type="url" name="affiliate_url" value="<?= $v('affiliate_url') ?>" placeholder="https://amzn.to/…"></label>
        <label class="a-field">Button text<input type="text" name="affiliate_label" value="<?= $v('affiliate_label') ?>" placeholder="Check Price on Amazon"></label>
      </div>
      <label class="a-field">Verdict (1–2 lines, shown in the score box)<textarea name="verdict" rows="2"><?= $v('verdict') ?></textarea></label>
      <div class="a-row-2">
        <label class="a-field">👍 Pros <small>one per line</small><textarea name="pros" rows="5"><?= $v('pros') ?></textarea></label>
        <label class="a-field">👎 Cons <small>one per line</small><textarea name="cons" rows="5"><?= $v('cons') ?></textarea></label>
      </div>
      <label class="a-field">🛒 More stores <small>one per line as <code>Store | link | price</code> — shows a “Where to buy” table</small><textarea name="offers" rows="3" placeholder="Flipkart | https://fkrt.it/… | ₹1,249&#10;Croma | https://… | ₹1,399"><?= $v('offers') ?></textarea></label>
      <label class="a-field">🔬 How we tested <small>your real experience — duration, what you checked (big trust signal for Google)</small><textarea name="how_tested" rows="3" placeholder="Used daily for 3 weeks on Android and iPhone; tested battery at 60% volume, calls on a busy road, and gaming latency in BGMI."><?= $v('how_tested') ?></textarea></label>
      <label class="a-field">Specifications <small>one per line as <code>Name: Value</code></small><textarea name="specs" rows="5" placeholder="Battery: 30 hours&#10;Bluetooth: 5.3&#10;Weight: 45 g"><?= $v('specs') ?></textarea></label>
    </div>

    <div class="a-card">
      <div class="a-editor-head">
        <h2>Content</h2>
        <div class="a-mode"><button type="button" data-mode="write" class="on">Write</button><button type="button" data-mode="preview">Preview</button></div>
      </div>
      <div class="a-toolbar-ed" id="ed-toolbar">
        <button type="button" data-wrap="h2" title="Heading">H2</button>
        <button type="button" data-wrap="h3" title="Sub-heading">H3</button>
        <button type="button" data-wrap="strong" title="Bold"><b>B</b></button>
        <button type="button" data-wrap="em" title="Italic"><i>I</i></button>
        <button type="button" data-act="link" title="External link">🔗 Link</button>
        <button type="button" data-act="internal" title="Link to another post on this site">🔁 Internal link</button>
        <button type="button" data-act="ul" title="Bullet list">• List</button>
        <button type="button" data-act="ol" title="Numbered list">1. List</button>
        <button type="button" data-wrap="blockquote" title="Quote">❝</button>
        <button type="button" data-act="tip" title="Tip box">💡 Tip</button>
        <button type="button" data-act="table" title="Table">▦ Table</button>
        <button type="button" data-act="image" title="Upload image">🖼 Image</button>
        <button type="button" data-act="p" title="Paragraphs from plain text">¶ Auto-paragraphs</button>
      </div>
      <textarea name="content" id="f-content" rows="22" class="a-code" placeholder="Write your content here. HTML is allowed. Use H2 headings — they build the table of contents automatically."><?= e($p['content'] ?? '') ?></textarea>
      <div class="prose-preview" id="f-preview" hidden></div>
      <input type="file" id="ed-file" accept="image/*" hidden>
      <div class="a-sub" id="link-count" style="margin-top:8px"></div>
    </div>

    <div class="a-card hide-page">
      <h2>❓ FAQs <small class="a-sub">shown as an accordion after the content</small></h2>
      <label class="a-field">Write as <code>Q: question</code> on one line and the answer on the next line(s)
        <textarea name="faqs" rows="6" placeholder="Q: Is it waterproof?&#10;A: It is IPX5 rated, so it handles sweat and light rain but not swimming.&#10;&#10;Q: Does it support fast charging?&#10;A: Yes — 10 minutes gives about 2 hours of playback."><?= $v('faqs') ?></textarea>
      </label>
    </div>

    <div class="a-card">
      <h2>🔍 SEO</h2>
      <label class="a-field">Meta title <small id="mt-count"></small><input type="text" name="meta_title" value="<?= $v('meta_title') ?>" maxlength="255" id="f-mt" placeholder="Leave empty to use the post title"></label>
      <label class="a-field">Meta description <small id="md-count"></small><textarea name="meta_description" rows="2" maxlength="320" id="f-md" placeholder="Leave empty to use the summary"><?= $v('meta_description') ?></textarea></label>
      <div class="a-serp"><span class="u"><?= e(rtrim(site('url'), '/')) ?>/<b id="serp-slug"><?= $v('slug') ?></b>/</span><span class="t" id="serp-title"></span><span class="d" id="serp-desc"></span></div>
    </div>
  </div>

  <aside class="a-edit-side">
    <div class="a-card a-sticky">
      <h2>Publish</h2>
      <label class="a-field">Type
        <select name="type" id="f-type">
          <option value="review" <?= ($p['type'] ?? '') === 'review' ? 'selected' : '' ?>>⭐ Product review</option>
          <option value="article" <?= ($p['type'] ?? '') === 'article' ? 'selected' : '' ?>>📘 Guide / article</option>
          <?php if (can('admin')): ?><option value="page" <?= ($p['type'] ?? '') === 'page' ? 'selected' : '' ?>>📄 Page (About, Contact…)</option><?php endif; ?>
        </select>
      </label>
      <?php if (can('posts.publish')): ?>
      <label class="a-field">Status
        <select name="status">
          <option value="draft" <?= ($p['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>Draft</option>
          <option value="published" <?= ($p['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
        </select>
      </label>
      <?php else: ?>
        <p class="a-help">Status: <b><?= e($p['status'] ?? 'draft') ?></b><br>Save your draft — an editor will review and publish it.</p>
      <?php endif; ?>
      <label class="a-field">Publish date <small>future = scheduled</small><input type="datetime-local" name="published_at" value="<?= e($pubAt) ?>"></label>
      <?php if (can('posts.publish')): ?><label class="a-check hide-page"><input type="checkbox" name="featured" value="1" <?= !empty($p['featured']) ? 'checked' : '' ?>> ⭐ Feature on homepage</label><?php endif; ?>
      <label class="a-field hide-page">Category
        <select name="category_id">
          <option value="">— None —</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= (int)($p['category_id'] ?? 0) === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['icon'] . ' ' . $c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <div class="a-save">
        <button class="a-btn a-btn-primary" type="submit"><?= can('posts.publish') ? ($isNew ? 'Create' : 'Save changes') : 'Save draft' ?></button>
        <a href="<?= aurl('posts') ?>" class="a-btn">Cancel</a>
      </div>
      <?php if (!$isNew): ?><p class="a-sub">Last saved <?= e(nice_date($p['updated_at'] ?? null)) ?> · <?= number_format((int)($p['views'] ?? 0)) ?> views</p><?php endif; ?>
    </div>

    <div class="a-card">
      <h2>Featured image</h2>
      <?php if (!empty($p['image'])): ?>
        <img src="<?= $v('image') ?>" alt="" class="a-img-preview">
        <label class="a-check"><input type="checkbox" name="remove_image" value="1"> Remove image</label>
      <?php endif; ?>
      <label class="a-field">Upload (auto-converted to fast WebP)<input type="file" name="image_file" accept="image/jpeg,image/png,image/webp,image/gif"></label>
      <label class="a-field">Alt text <small>describe the image (SEO + accessibility)</small><input type="text" name="image_alt" value="<?= $v('image_alt') ?>" maxlength="255" placeholder="NovaBeat X2 earbuds in charging case"></label>
      <label class="a-field">…or image URL / path<input type="text" name="image" value="<?= $v('image') ?>" placeholder="/uploads/… or https://…"></label>
      <p class="a-sub">No image? A colourful category placeholder is shown automatically.</p>
    </div>
  </aside>
</form>

<div class="a-modal" id="link-modal" hidden>
  <div class="a-modal-box">
    <h2>🔁 Insert internal link</h2>
    <p class="a-sub">Linking related reviews and guides helps Google understand your site and keeps readers browsing.</p>
    <input type="search" id="link-q" placeholder="Search your posts…" autocomplete="off">
    <div class="a-modal-list" id="link-results"></div>
    <div class="a-save" style="justify-content:flex-end"><button type="button" class="a-btn" id="link-close">Close</button></div>
  </div>
</div>
