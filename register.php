<?php
require __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    redirect('index.php');
}

$error = '';
$email = '';
if (is_post()) {
    csrf_require();
    $email  = input('email', 'POST', 190);
    $result = register_user($email, (string) ($_POST['password'] ?? ''), (string) ($_POST['confirm_password'] ?? ''));
    if ($result['ok']) {
        flash($result['message']);
        redirect('login.php');
    }
    $error = $result['message'];
}

$page_title = 'Create account';
require __DIR__ . '/includes/header.php';
?>
<div class="container page narrow">
  <div class="panel auth">
    <h1>Create account</h1>
    <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="register.php">
      <?= csrf_field() ?>
      <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= e($email) ?>" required autocomplete="email" maxlength="190" autofocus>
      </div>
      <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required autocomplete="new-password" minlength="<?= MIN_PASSWORD_LENGTH ?>" maxlength="72">
        <p class="hint">At least <?= MIN_PASSWORD_LENGTH ?> characters, with a letter and a number.</p>
      </div>
      <div class="field">
        <label for="confirm_password">Confirm password</label>
        <input id="confirm_password" name="confirm_password" type="password" required autocomplete="new-password" maxlength="72">
      </div>
      <button class="btn btn-block" type="submit">Create account</button>
    </form>
    <p class="center muted">Already registered? <a href="login.php">Log in</a></p>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
