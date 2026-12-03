<?php /** @var array $post */ if (empty($post['author_name'])) return; ?>
<aside class="author-box" aria-label="About the author">
  <?php partial('avatar', ['name' => $post['author_name'], 'src' => $post['author_avatar'] ?? null, 'size' => 'lg']); ?>
  <div>
    <p class="author-kicker"><?= $post['type'] === 'review' ? 'Reviewed by' : 'Written by' ?></p>
    <p class="author-name">
      <?php if (!empty($post['author_slug'])): ?><a href="<?= e(author_url($post['author_slug'])) ?>"><?= e($post['author_name']) ?></a><?php else: ?><?= e($post['author_name']) ?><?php endif; ?>
      <?php if (!empty($post['author_job'])): ?><span><?= e($post['author_job']) ?></span><?php endif; ?>
    </p>
    <?php if (!empty($post['author_bio'])): ?><p class="author-bio"><?= e(excerpt($post['author_bio'], 260)) ?></p><?php endif; ?>
    <?php if (!empty($post['author_slug'])): ?><a class="link-more" href="<?= e(author_url($post['author_slug'])) ?>">More from <?= e(strtok($post['author_name'], ' ')) ?> →</a><?php endif; ?>
  </div>
</aside>
