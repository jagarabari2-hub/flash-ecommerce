<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();

$user = current_user();
$pwError = '';

if (is_post()) {
    csrf_require();
    $result = change_password(
        (int) $user['id'],
        (string) ($_POST['current_password'] ?? ''),
        (string) ($_POST['new_password'] ?? ''),
        (string) ($_POST['confirm_password'] ?? '')
    );
    if ($result['ok']) {
        flash($result['message']);
        redirect('profile.php');
    }
    $pwError = $result['message'];
}

$orders = db_all('SELECT id, total, status, created_at FROM orders WHERE user_id = ? ORDER BY id DESC', 'i', [(int) $user['id']]);
$itemsByOrder = [];
if ($orders) {
    $ids   = array_column($orders, 'id');
    $marks = implode(',', array_fill(0, count($ids), '?'));
    foreach (db_all("SELECT order_id, name, price, quantity FROM order_items WHERE order_id IN ($marks)", str_repeat('i', count($ids)), $ids) as $row) {
        $itemsByOrder[$row['order_id']][] = $row;
    }
}

$page_title = 'My account';
$nav_active = 'account';
require __DIR__ . '/includes/header.php';
?>
<div class="container page">
  <h1>My account</h1>

  <div class="two-col">
    <div>
      <section class="panel" id="orders">
        <h2>My orders</h2>
        <?php if (!$orders): ?>
          <p class="muted">You haven't placed any orders yet. <a href="products.php">Start shopping</a></p>
        <?php else: foreach ($orders as $o): ?>
          <details class="order">
            <summary>
              <span><strong>Order #<?= (int) $o['id'] ?></strong>
                <span class="muted small"><?= e(date('j M Y', strtotime($o['created_at']))) ?></span></span>
              <span><span class="status status-<?= e($o['status']) ?>"><?= e(ucfirst($o['status'])) ?></span>
                <strong><?= e(money($o['total'])) ?></strong></span>
            </summary>
            <ul class="plain-list">
              <?php foreach ($itemsByOrder[$o['id']] ?? [] as $it): ?>
                <li><span><?= e($it['name']) ?> &times; <?= (int) $it['quantity'] ?></span><span><?= e(money($it['price'] * $it['quantity'])) ?></span></li>
              <?php endforeach; ?>
            </ul>
          </details>
        <?php endforeach; endif; ?>
      </section>
    </div>

    <div>
      <section class="panel">
        <h2>Account</h2>
        <dl class="kv">
          <div><dt>Email</dt><dd><?= e($user['email']) ?></dd></div>
          <div><dt>Member since</dt><dd><?= e(date('j F Y', strtotime($user['created_at']))) ?></dd></div>
        </dl>
      </section>

      <section class="panel" id="password">
        <h2>Change password</h2>
        <?php if ($pwError): ?><div class="alert alert-danger" role="alert"><?= e($pwError) ?></div><?php endif; ?>
        <form method="post" action="profile.php#password">
          <?= csrf_field() ?>
          <div class="field"><label for="current_password">Current password</label>
            <input id="current_password" name="current_password" type="password" required autocomplete="current-password" maxlength="1000"></div>
          <div class="field"><label for="new_password">New password</label>
            <input id="new_password" name="new_password" type="password" required autocomplete="new-password" minlength="<?= MIN_PASSWORD_LENGTH ?>" maxlength="72">
            <p class="hint">At least <?= MIN_PASSWORD_LENGTH ?> characters, with a letter and a number.</p></div>
          <div class="field"><label for="confirm_password">Confirm new password</label>
            <input id="confirm_password" name="confirm_password" type="password" required autocomplete="new-password" maxlength="72"></div>
          <button class="btn" type="submit">Update password</button>
        </form>
      </section>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
