<?php
$ok = $_GET['ok'] ?? '';
$cats = all_categories();
$social = array_filter((array)site('social', []));
?>
</main>

<?php if (content('newsletter_on') === '1'): ?>
<section class="newsletter" id="newsletter">
  <div class="container newsletter-inner">
    <div>
      <h2><?= e(content('newsletter_title')) ?></h2>
      <p><?= e(content('newsletter_text')) ?></p>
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
<?php endif; ?>

<footer class="site-footer">
  <div class="container footer-grid">
    <div class="footer-brand">
      <a href="/" class="logo logo-light"><span class="logo-text">MyCustomer<b>Guide</b></span></a>
      <p><?= e(content('footer_about') ?: site('description')) ?></p>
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
        <?php foreach (menu_items('menu_explore') as $m): if (isset($m['token'])) continue; ?>
          <li><a href="<?= e($m['url']) ?>"><?= e($m['label']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div>
      <h3>Company</h3>
      <ul>
        <?php $company = menu_items('menu_company'); if ($company): foreach ($company as $m): if (isset($m['token'])) continue; ?>
          <li><a href="<?= e($m['url']) ?>"><?= e($m['label']) ?></a></li>
        <?php endforeach; else: foreach (page_links() as $pg): ?>
          <li><a href="<?= e(url($pg['slug'] . '/')) ?>"><?= e($pg['title']) ?></a></li>
        <?php endforeach; endif; ?>
      </ul>
    </div>
  </div>
  <div class="container footer-bottom">
    <p><?= e(str_replace(['{year}', '{site}'], [date('Y'), site('name')], content('footer_copyright'))) ?></p>
    <p class="disclosure-small">We may earn a commission when you buy through links on our site, at no extra cost to you. <a href="/affiliate-disclosure/">Learn more</a></p>
  </div>
</footer>

<a href="#top" class="back-to-top" id="back-to-top" aria-label="Back to top">↑</a>
<script src="<?= asset('js/main.js') ?>" defer></script>
<script>(function(){try{var d=JSON.stringify({p:location.pathname,q:location.search,r:document.referrer});if(navigator.sendBeacon){navigator.sendBeacon('/t',new Blob([d],{type:'text/plain'}));}else{fetch('/t',{method:'POST',body:d,keepalive:true});}}catch(e){}})();</script>
<?= setting('code_footer') ?>
</body>
</html>
