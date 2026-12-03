<?php if ($errors): ?><div class="a-flash error"><?php foreach ($errors as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div><?php endif; ?>
<form method="post" class="a-card a-narrow" action="<?= aurl('user_edit', !empty($u['id']) ? ['id' => $u['id']] : []) ?>">
  <?= csrf_field() ?>
  <label class="a-field">Full name<input type="text" name="name" value="<?= e($u['name'] ?? '') ?>" required></label>
  <label class="a-field">Email (login)<input type="email" name="email" value="<?= e($u['email'] ?? '') ?>" required autocomplete="off"></label>
  <label class="a-field">Job title <small>shown on their author byline</small><input type="text" name="job_title" value="<?= e($u['job_title'] ?? '') ?>" placeholder="Tech Reviewer"></label>
  <label class="a-field">Role
    <select name="role">
      <?php foreach (ROLE_LABELS as $k => $label): ?>
        <option value="<?= $k ?>" <?= ($u['role'] ?? '') === $k ? 'selected' : '' ?>><?= e($label) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label class="a-field"><?= !empty($u['id']) ? 'New password <small>leave empty to keep current</small>' : 'Password <small>min 8 characters</small>' ?><input type="text" name="password" autocomplete="new-password" <?= empty($u['id']) ? 'required minlength="8"' : '' ?> placeholder="<?= empty($u['id']) ? e(substr(bin2hex(random_bytes(6)), 0, 10)) : '' ?>"></label>
  <label class="a-check"><input type="checkbox" name="is_active" value="1" <?= !empty($u['is_active']) ? 'checked' : '' ?>> Active (can log in)</label>
  <p class="a-sub">They can add their own photo and bio from “Author profile” after logging in.</p>
  <div class="a-save"><button class="a-btn a-btn-primary" type="submit"><?= !empty($u['id']) ? 'Save user' : 'Create user' ?></button><a class="a-btn" href="<?= aurl('users') ?>">Cancel</a></div>
</form>
