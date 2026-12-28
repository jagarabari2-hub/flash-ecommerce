<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();

$id    = input_int('id', 'GET');
$order = $id > 0 ? db_row('SELECT * FROM orders WHERE id = ? AND user_id = ?', 'ii', [$id, (int) $_SESSION['user_id']]) : null;
if (!$order) {
    redirect('profile.php#orders');
}
$items = db_all('SELECT name, price, quantity FROM order_items WHERE order_id = ?', 'i', [$id]);

$page_title = 'Order placed';
require __DIR__ . '/includes/header.php';
?>
<div class="container page narrow">
  <div class="panel center">
    <svg class="icon icon-xl ok" aria-hidden="true"><use href="#i-check"/></svg>
    <h1>Thank you for your order</h1>
    <p>Order <strong>#<?= (int) $order['id'] ?></strong> has been placed. Pay <strong><?= e(money($order['total'])) ?></strong> in cash on delivery.</p>
  </div>

  <div class="panel">
    <h2>Delivering to</h2>
    <p><?= e($order['full_name']) ?><br><?= e($order['address']) ?><br><?= e($order['city']) ?> <?= e($order['postal_code']) ?><br>Phone: <?= e($order['phone']) ?></p>
    <h2>Items</h2>
    <ul class="plain-list">
      <?php foreach ($items as $it): ?>
        <li><span><?= e($it['name']) ?> &times; <?= (int) $it['quantity'] ?></span><span><?= e(money($it['price'] * $it['quantity'])) ?></span></li>
      <?php endforeach; ?>
      <li><span>Shipping</span><span><?= $order['shipping'] == 0 ? 'Free' : e(money($order['shipping'])) ?></span></li>
      <li><span>GST</span><span><?= e(money($order['tax'])) ?></span></li>
      <li class="strong"><span>Total</span><span><?= e(money($order['total'])) ?></span></li>
    </ul>
  </div>
  <p class="center"><a class="btn" href="products.php">Continue shopping</a> <a class="btn btn-ghost" href="profile.php#orders">View my orders</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
