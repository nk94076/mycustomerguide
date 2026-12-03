<?php if ($errors): ?><div class="a-flash error"><?php foreach ($errors as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div><?php endif; ?>
<form method="post" class="a-grid-2 a-grid-even" action="<?= aurl('profile') ?>" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <div class="a-card">
    <h2>👤 Public author profile</h2>
    <p class="a-sub">Shown on every review (byline + author box) and on your author page. Google uses this to judge expertise (E-E-A-T).</p>
    <div style="display:flex;gap:16px;align-items:center;margin-bottom:14px">
      <?php if (!empty($me['avatar'])): ?><img class="a-avatar" src="<?= e($me['avatar']) ?>" alt=""><?php endif; ?>
      <div style="flex:1">
        <label class="a-field">Photo (square, real photo works best)<input type="file" name="avatar_file" accept="image/jpeg,image/png,image/webp"></label>
        <?php if (!empty($me['avatar'])): ?><label class="a-check"><input type="checkbox" name="remove_avatar" value="1"> Remove photo</label><?php endif; ?>
      </div>
    </div>
    <label class="a-field">Name (shown as author)<input type="text" name="name" value="<?= e($me['name']) ?>" required></label>
    <label class="a-field">Job title<input type="text" name="job_title" value="<?= e($me['job_title'] ?? '') ?>" placeholder="Founder & Lead Reviewer"></label>
    <label class="a-field">Author page URL <small><?= e(rtrim(site('url'), '/')) ?>/author/…/</small><input type="text" name="slug" value="<?= e($me['slug'] ?? '') ?>"></label>
    <label class="a-field">Bio <small>who you are, your experience, why readers can trust you</small><textarea name="bio" rows="5"><?= e($me['bio'] ?? '') ?></textarea></label>
    <label class="a-field">Areas of expertise <small>comma separated</small><input type="text" name="expertise" value="<?= e($me['expertise'] ?? '') ?>" placeholder="Smartphones, Audio, Kitchen appliances"></label>
    <label class="a-field">Your social profiles <small>one URL per line — LinkedIn, Instagram, YouTube…</small><textarea name="social" rows="3"><?= e($me['social'] ?? '') ?></textarea></label>
    <?php if (!empty($me['slug'])): ?><a href="<?= e(author_url($me['slug'])) ?>" target="_blank">View my author page ↗</a><?php endif; ?>
  </div>
  <div class="a-card">
    <h2>🔐 Login</h2>
    <label class="a-field">Email (used to log in)<input type="email" name="email" value="<?= e($me['email']) ?>" required></label>
    <h2 style="margin-top:24px">Change password</h2>
    <p class="a-sub">Leave empty to keep your current password.</p>
    <label class="a-field">Current password<input type="password" name="current_password" autocomplete="current-password"></label>
    <label class="a-field">New password (min 8 characters)<input type="password" name="new_password" autocomplete="new-password" minlength="8"></label>
    <div class="a-save"><button class="a-btn a-btn-primary" type="submit">Save profile</button></div>
  </div>
</form>
