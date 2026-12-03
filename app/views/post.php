<?php
partial('header', ['meta' => $meta]);
$isReview = $post['type'] === 'review';
$isPage = $post['type'] === 'page';
$pros = lines($post['pros']);
$cons = lines($post['cons']);
$specs = spec_pairs($post['specs']);
$ctaLabel = $post['affiliate_label'] ?: 'Check Price';
$affRel = 'nofollow sponsored noopener';
?>

<article class="post <?= $isPage ? 'post-page' : '' ?>">
  <header class="post-hero">
    <div class="container narrow-wide">
      <?php if (!$isPage): ?>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="/">Home</a> <span>/</span>
        <?php if ($post['category_slug']): ?><a href="<?= e(url('category/' . $post['category_slug'] . '/')) ?>"><?= e($post['category_name']) ?></a> <span>/</span><?php endif; ?>
        <span class="current"><?= $isReview ? 'Review' : 'Guide' ?></span>
      </nav>
      <?php endif; ?>
      <h1><?= e($post['title']) ?></h1>
      <?php if ($post['excerpt']): ?><p class="lead"><?= e($post['excerpt']) ?></p><?php endif; ?>
      <?php if (!$isPage): ?>
      <div class="post-meta">
        <span class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($post['author_name'] ?: 'M', 0, 1))) ?></span>
        <span>By <b><?= e($post['author_name'] ?: site('name') . ' Team') ?></b></span>
        <span class="dot">•</span>
        <span>Updated <?= e(nice_date($post['updated_at'] ?: $post['published_at'])) ?></span>
        <span class="dot">•</span>
        <span><?= reading_time((string)$post['content']) ?> min read</span>
      </div>
      <?php endif; ?>
    </div>
  </header>

  <div class="container post-layout <?= ($isPage || !$toc) && !$isReview ? 'no-aside' : '' ?>">
    <div class="post-main">
      <?php if ($isReview): ?>
        <div class="disclosure-box">💡 We may earn a commission if you buy through links on this page. It never affects our ratings. <a href="/affiliate-disclosure/">How we make money</a></div>

        <section class="verdict-card" aria-label="Our verdict">
          <div class="verdict-media"><?php partial('thumb', ['p' => $post, 'size' => 'lg']); ?></div>
          <div class="verdict-body">
            <p class="verdict-product"><?= e($post['product_name'] ?: $post['title']) ?></p>
            <?php if ($post['rating'] !== null): ?>
            <div class="verdict-score">
              <span class="score-ring" style="--p:<?= (float)$post['rating'] / 5 * 100 ?>"><b><?= number_format((float)$post['rating'], 1) ?></b><small>/5</small></span>
              <div>
                <strong><?= e(rating_label((float)$post['rating'])) ?></strong>
                <?= stars((float)$post['rating']) ?>
                <?php if ($userRating && (int)$userRating['cnt'] > 0): ?>
                  <small class="muted">Readers: <?= number_format((float)$userRating['avg'], 1) ?>/5 (<?= (int)$userRating['cnt'] ?>)</small>
                <?php endif; ?>
              </div>
            </div>
            <?php endif; ?>
            <?php if ($post['verdict']): ?><p class="verdict-text"><?= e($post['verdict']) ?></p><?php endif; ?>
            <div class="verdict-cta">
              <?php if ($post['price']): ?><span class="price-tag lg"><?= e($post['price']) ?></span><?php endif; ?>
              <?php if ($post['affiliate_url']): ?>
                <a class="btn btn-accent btn-lg" href="<?= e($post['affiliate_url']) ?>" target="_blank" rel="<?= $affRel ?>"><?= e($ctaLabel) ?> →</a>
              <?php endif; ?>
            </div>
          </div>
        </section>

        <?php if ($pros || $cons): ?>
        <section class="pros-cons">
          <div class="pros"><h3>👍 What we like</h3><ul><?php foreach ($pros as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul></div>
          <div class="cons"><h3>👎 What could be better</h3><ul><?php foreach ($cons as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul></div>
        </section>
        <?php endif; ?>
      <?php elseif (!$isPage && $post['image']): ?>
        <figure class="post-cover"><?php partial('thumb', ['p' => $post, 'size' => 'lg']); ?></figure>
      <?php endif; ?>

      <?php if ($toc && count($toc) > 2 && !$isPage): ?>
        <details class="toc toc-inline" open>
          <summary>In this <?= $isReview ? 'review' : 'guide' ?></summary>
          <ol><?php foreach ($toc as $t): ?><li><a href="#<?= e($t['id']) ?>"><?= e($t['text']) ?></a></li><?php endforeach; ?></ol>
        </details>
      <?php endif; ?>

      <div class="prose">
        <?= $post['content'] /* trusted admin HTML */ ?>
      </div>

      <?php if ($isReview && $specs): ?>
      <section class="specs">
        <h2 id="specifications">Specifications</h2>
        <table>
          <tbody>
          <?php foreach ($specs as [$k, $v]): ?>
            <tr><th scope="row"><?= e($k) ?></th><td><?= e($v) ?></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </section>
      <?php endif; ?>

      <?php if ($isReview && $post['affiliate_url']): ?>
      <div class="bottom-cta">
        <div>
          <strong><?= e($post['product_name'] ?: $post['title']) ?></strong>
          <?php if ($post['rating'] !== null): ?><span><?= stars((float)$post['rating'], 'sm') ?> <?= number_format((float)$post['rating'], 1) ?>/5</span><?php endif; ?>
        </div>
        <a class="btn btn-accent" href="<?= e($post['affiliate_url']) ?>" target="_blank" rel="<?= $affRel ?>"><?= e($ctaLabel) ?> →</a>
      </div>
      <?php endif; ?>

      <?php if ($post['slug'] === 'contact'): ?>
      <section class="contact-form card-box" id="contact-form">
        <h2>Send us a message</h2>
        <?php if ($ok === 'contact'): ?><div class="alert success">✅ Thanks! Your message has been sent. We usually reply within 1–2 working days.</div><?php endif; ?>
        <?php if ($errors): ?><div class="alert error"><?php foreach ($errors as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div><?php endif; ?>
        <form method="post" action="<?= e(post_url($post)) ?>#contact-form" class="form">
          <input type="hidden" name="_form" value="contact">
          <input type="hidden" name="_t" value="<?= e(form_token()) ?>">
          <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
          <div class="form-row">
            <label>Name<input type="text" name="name" required maxlength="100" value="<?= e($old['name'] ?? '') ?>"></label>
            <label>Email<input type="email" name="email" required maxlength="190" value="<?= e($old['email'] ?? '') ?>"></label>
          </div>
          <label>Subject<input type="text" name="subject" maxlength="200" value="<?= e($old['subject'] ?? '') ?>"></label>
          <label>Message<textarea name="body" rows="6" required maxlength="5000"><?= e($old['body'] ?? '') ?></textarea></label>
          <button class="btn btn-primary" type="submit">Send message</button>
        </form>
      </section>
      <?php endif; ?>

      <?php if (!$isPage): ?>
      <section class="comments" id="comments">
        <h2><?= $isReview ? 'Reader reviews' : 'Comments' ?> <span class="count"><?= count($comments) ?></span></h2>

        <?php if ($ok === 'comment-pending'): ?><div class="alert success">✅ Thanks! Your <?= $isReview ? 'review' : 'comment' ?> will appear after a quick check.</div><?php endif; ?>
        <?php if ($ok === 'comment'): ?><div class="alert success">✅ Thanks! Your <?= $isReview ? 'review' : 'comment' ?> is live.</div><?php endif; ?>

        <?php foreach ($comments as $c): ?>
          <div class="comment">
            <span class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($c['name'], 0, 1))) ?></span>
            <div>
              <div class="comment-head">
                <b><?= e($c['name']) ?></b>
                <?php if ($c['rating']): ?><?= stars((float)$c['rating'], 'sm') ?><?php endif; ?>
                <time datetime="<?= e(date('c', strtotime($c['created_at']))) ?>"><?= e(nice_date($c['created_at'])) ?></time>
              </div>
              <p><?= nl2br(e($c['body'])) ?></p>
            </div>
          </div>
        <?php endforeach; ?>

        <div class="card-box comment-form-box">
          <h3><?= $isReview ? 'Used this product? Share your review' : 'Leave a comment' ?></h3>
          <?php if ($errors): ?><div class="alert error"><?php foreach ($errors as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div><?php endif; ?>
          <form method="post" action="<?= e(post_url($post)) ?>#comments" class="form">
            <input type="hidden" name="_form" value="comment">
            <input type="hidden" name="_t" value="<?= e(form_token()) ?>">
            <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
            <?php if ($isReview): ?>
            <p class="star-label">Your rating</p>
            <fieldset class="star-input">
              <legend class="hp">Your rating</legend>
              <?php for ($i = 5; $i >= 1; $i--): ?>
                <input type="radio" id="r<?= $i ?>" name="rating" value="<?= $i ?>" <?= (int)($old['rating'] ?? 0) === $i ? 'checked' : '' ?>><label for="r<?= $i ?>" title="<?= $i ?> stars">★</label>
              <?php endfor; ?>
            </fieldset>
            <?php endif; ?>
            <div class="form-row">
              <label>Name *<input type="text" name="name" required maxlength="100" value="<?= e($old['name'] ?? '') ?>"></label>
              <label>Email <small>(not published)</small><input type="email" name="email" maxlength="190" value="<?= e($old['email'] ?? '') ?>"></label>
            </div>
            <label><?= $isReview ? 'Your review' : 'Comment' ?> *<textarea name="body" rows="5" required maxlength="3000"><?= e($old['body'] ?? '') ?></textarea></label>
            <button class="btn btn-primary" type="submit">Submit</button>
          </form>
        </div>
      </section>
      <?php endif; ?>
    </div>

    <?php if (!$isPage && ($toc || $isReview)): ?>
    <aside class="post-aside">
      <div class="sticky">
        <?php if ($isReview && $post['affiliate_url']): ?>
          <div class="aside-cta">
            <p class="aside-product"><?= e($post['product_name'] ?: $post['title']) ?></p>
            <?php if ($post['rating'] !== null): ?><div class="aside-score"><b><?= number_format((float)$post['rating'], 1) ?></b> <?= stars((float)$post['rating'], 'sm') ?></div><?php endif; ?>
            <?php if ($post['price']): ?><p class="price-tag"><?= e($post['price']) ?></p><?php endif; ?>
            <a class="btn btn-accent btn-block" href="<?= e($post['affiliate_url']) ?>" target="_blank" rel="<?= $affRel ?>"><?= e($ctaLabel) ?></a>
          </div>
        <?php endif; ?>
        <?php if ($toc): ?>
          <nav class="toc" aria-label="Table of contents">
            <p class="toc-title">On this page</p>
            <ol><?php foreach ($toc as $t): ?><li><a href="#<?= e($t['id']) ?>"><?= e($t['text']) ?></a></li><?php endforeach; ?>
            <?php if ($isReview && $specs): ?><li><a href="#specifications">Specifications</a></li><?php endif; ?>
            <li><a href="#comments"><?= $isReview ? 'Reader reviews' : 'Comments' ?></a></li></ol>
          </nav>
        <?php endif; ?>
      </div>
    </aside>
    <?php endif; ?>
  </div>
</article>

<?php if ($related): ?>
<section class="section section-tint">
  <div class="container">
    <div class="section-head"><div><h2>You may also like</h2></div></div>
    <div class="grid grid-3"><?php foreach ($related as $p) partial('card', ['p' => $p]); ?></div>
  </div>
</section>
<?php endif; ?>

<?php if ($isReview && $post['affiliate_url']): ?>
<div class="mobile-cta">
  <div><b><?= e($post['product_name'] ?: $post['title']) ?></b><?php if ($post['price']): ?><span><?= e($post['price']) ?></span><?php endif; ?></div>
  <a class="btn btn-accent" href="<?= e($post['affiliate_url']) ?>" target="_blank" rel="<?= $affRel ?>"><?= e($ctaLabel) ?></a>
</div>
<?php endif; ?>

<?php partial('footer'); ?>
