<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Log in · <?= e(site('name')) ?></title>
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body class="a-login-page">
<form method="post" class="a-login" action="<?= aurl('login') ?>">
  <?= csrf_field() ?>
  <a href="/" class="a-logo">MyCustomer<b>Guide</b></a>
  <h1>Admin login</h1>
  <?php if ($error): ?><div class="a-flash error"><?= e($error) ?></div><?php endif; ?>
  <label>Email<input type="email" name="email" value="<?= e($email) ?>" required autofocus autocomplete="username"></label>
  <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
  <button class="a-btn a-btn-primary" type="submit">Log in</button>
  <a href="/" class="a-back">← Back to website</a>
</form>
</body>
</html>
