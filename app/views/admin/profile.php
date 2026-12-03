<?php if ($errors): ?><div class="a-flash error"><?php foreach ($errors as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div><?php endif; ?>
<form method="post" class="a-card a-narrow" action="<?= aurl('profile') ?>">
  <?= csrf_field() ?>
  <h2>Profile</h2>
  <label class="a-field">Name (shown as author)<input type="text" name="name" value="<?= e($me['name']) ?>" required></label>
  <label class="a-field">Email (used to log in)<input type="email" name="email" value="<?= e($me['email']) ?>" required></label>
  <label class="a-field">Short bio<textarea name="bio" rows="3"><?= e($me['bio'] ?? '') ?></textarea></label>
  <h2 style="margin-top:24px">Change password</h2>
  <p class="a-sub">Leave empty to keep your current password.</p>
  <label class="a-field">Current password<input type="password" name="current_password" autocomplete="current-password"></label>
  <label class="a-field">New password (min 8 characters)<input type="password" name="new_password" autocomplete="new-password" minlength="8"></label>
  <div class="a-save"><button class="a-btn a-btn-primary" type="submit">Save</button></div>
</form>
