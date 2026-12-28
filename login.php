<?php
require __DIR__ . '/includes/bootstrap.php';

$next = safe_local_url($_GET['next'] ?? ($_POST['next'] ?? ''), 'index.php');
if (is_logged_in()) {
    redirect($next);
}

$error = '';
$email = '';
if (is_post()) {
    csrf_require();
    $email  = input('email', 'POST', 190);
    $result = login_user($email, (string) ($_POST['password'] ?? ''));
    if ($result['ok']) {
        flash($result['message']);
        redirect($next);
    }
    $error = $result['message'];
}

$page_title = 'Log in';
require __DIR__ . '/includes/header.php';
?>
<div class="container page narrow">
  <div class="panel auth">
    <h1>Log in</h1>
    <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="login.php">
      <?= csrf_field() ?>
      <input type="hidden" name="next" value="<?= e($next) ?>">
      <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= e($email) ?>" required autocomplete="email" maxlength="190" autofocus>
      </div>
      <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required autocomplete="current-password" maxlength="1000">
      </div>
      <button class="btn btn-block" type="submit">Log in</button>
    </form>
    <p class="center muted">New here? <a href="register.php">Create an account</a></p>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
