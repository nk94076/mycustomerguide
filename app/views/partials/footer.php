<?php
$ok = $_GET['ok'] ?? '';
$cats = all_categories();
$social = array_filter((array)site('social', []));
?>
</main>

<section class="newsletter" id="newsletter">
  <div class="container newsletter-inner">
    <div>
      <h2>Get the best deals &amp; reviews in your inbox</h2>
      <p>One short email a week. New reviews, price drops and buying tips — no spam.</p>
    </div>
    <form action="/subscribe" method="post" class="newsletter-form">
      <input type="hidden" name="_t" value="<?= e(form_token()) ?>">
      <input type="hidden" name="back" value="<?= e(strtok($_SERVER['REQUEST_URI'] ?? '/', '?')) ?>">
      <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
      <input type="email" name="email" required placeholder="Your email address" aria-label="Email address">
      <button type="submit" class="btn btn-accent">Subscribe</button>
      <?php if ($ok === 'subscribed'): ?><p class="form-note success">🎉 Thanks! You're subscribed.</p><?php endif; ?>
      <?php if ($ok === 'subscribe-error'): ?><p class="form-note error">Please enter a valid email and try again.</p><?php endif; ?>
    </form>
  </div>
</section>

<footer class="site-footer">
  <div class="container footer-grid">
    <div class="footer-brand">
      <a href="/" class="logo logo-light"><span class="logo-text">MyCustomer<b>Guide</b></span></a>
      <p><?= e(site('description')) ?></p>
      <?php if ($social): ?>
      <div class="social">
        <?php foreach ($social as $name => $link): ?>
          <a href="<?= e($link) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst($name)) ?>"><?= e(strtoupper($name[0])) ?></a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
    <div>
      <h3>Categories</h3>
      <ul>
        <?php foreach (array_slice($cats, 0, 6) as $c): ?>
          <li><a href="<?= e(category_url($c)) ?>"><?= e($c['name']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div>
      <h3>Explore</h3>
      <ul>
        <li><a href="/reviews/">Latest Reviews</a></li>
        <li><a href="/blog/">Buying Guides</a></li>
        <li><a href="/categories/">All Categories</a></li>
        <li><a href="/feed">RSS Feed</a></li>
      </ul>
    </div>
    <div>
      <h3>Company</h3>
      <ul>
        <?php foreach (page_links() as $pg): ?>
          <li><a href="<?= e(url($pg['slug'] . '/')) ?>"><?= e($pg['title']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
  <div class="container footer-bottom">
    <p>© <?= date('Y') ?> <?= e(site('name')) ?>. All rights reserved.</p>
    <p class="disclosure-small">We may earn a commission when you buy through links on our site, at no extra cost to you. <a href="/affiliate-disclosure/">Learn more</a></p>
  </div>
</footer>

<a href="#top" class="back-to-top" id="back-to-top" aria-label="Back to top">↑</a>
<script src="<?= asset('js/main.js') ?>" defer></script>
</body>
</html>
