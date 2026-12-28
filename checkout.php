<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();

$user  = current_user();
$items = cart_items();
if (!$items) {
    flash('Your cart is empty. Add some products first.', 'warning');
    redirect('products.php');
}
$totals = cart_totals($items);

/* Pre-fill with the details from the customer's last order, if any. */
$last = db_row(
    'SELECT full_name, phone, address, city, postal_code FROM orders WHERE user_id = ? ORDER BY id DESC LIMIT 1',
    'i', [(int) $user['id']]
);
$form   = $last ?: ['full_name' => '', 'phone' => '', 'address' => '', 'city' => '', 'postal_code' => ''];
$errors = [];

if (is_post()) {
    csrf_require();

    $form = [
        'full_name'   => input('full_name', 'POST', 100),
        'phone'       => preg_replace('/[\s\-]/', '', input('phone', 'POST', 20)),
        'address'     => input('address', 'POST', 300),
        'city'        => input('city', 'POST', 80),
        'postal_code' => input('postal_code', 'POST', 10),
    ];
    $form['phone'] = preg_replace('/^(\+91|91|0)(?=\d{10}$)/', '', $form['phone']);

    if (mb_strlen($form['full_name']) < 2)              $errors['full_name'] = 'Enter your full name.';
    if (!preg_match('/^[6-9]\d{9}$/', $form['phone']))  $errors['phone'] = 'Enter a valid 10-digit mobile number.';
    if (mb_strlen($form['address']) < 8)                $errors['address'] = 'Enter your complete address.';
    if (mb_strlen($form['city']) < 2)                   $errors['city'] = 'Enter your city.';
    if (!preg_match('/^\d{6}$/', $form['postal_code'])) $errors['postal_code'] = 'Enter a 6-digit PIN code.';

    if (!$errors) {
        $db = db();
        try {
            $db->begin_transaction();

            // Lock the product rows so two customers can't buy the last unit at once.
            $ids   = array_column($items, 'id');
            $marks = implode(',', array_fill(0, count($ids), '?'));
            $rows  = db_all(
                "SELECT id, name, price, stock FROM products WHERE id IN ($marks) ORDER BY id FOR UPDATE",
                str_repeat('i', count($ids)), $ids
            );

            $lines = [];
            foreach ($rows as $r) {
                $qty = (int) cart_raw()[$r['id']];
                if ((int) $r['stock'] < $qty) {
                    throw new RuntimeException($r['name'] . ' only has ' . (int) $r['stock'] . ' left. Please update your cart.');
                }
                $lines[] = ['id' => (int) $r['id'], 'name' => $r['name'], 'price' => (float) $r['price'],
                            'qty' => $qty, 'line_total' => round((float) $r['price'] * $qty, 2)];
            }
            if (!$lines) {
                throw new RuntimeException('Your cart is empty.');
            }

            // Totals are recalculated here from database prices; nothing from the browser is trusted.
            $t = cart_totals($lines);

            db_exec(
                'INSERT INTO orders (user_id, full_name, phone, address, city, postal_code, payment_method, subtotal, shipping, tax, total)
                 VALUES (?, ?, ?, ?, ?, ?, \'cod\', ?, ?, ?, ?)',
                'isssssdddd',
                [(int) $user['id'], $form['full_name'], $form['phone'], $form['address'], $form['city'], $form['postal_code'],
                 $t['subtotal'], $t['shipping'], $t['tax'], $t['total']]
            );
            $orderId = (int) $db->insert_id;

            foreach ($lines as $l) {
                db_exec('INSERT INTO order_items (order_id, product_id, name, price, quantity) VALUES (?, ?, ?, ?, ?)',
                    'iisdi', [$orderId, $l['id'], $l['name'], $l['price'], $l['qty']]);
                db_exec('UPDATE products SET stock = stock - ? WHERE id = ?', 'ii', [$l['qty'], $l['id']]);
            }

            $db->commit();
            cart_clear();
            redirect('order-success.php?id=' . $orderId);
        } catch (RuntimeException $e) {
            $db->rollback();
            flash($e->getMessage(), 'danger');
            redirect('cart.php');
        } catch (Throwable $e) {
            $db->rollback();
            error_log('Checkout failed: ' . $e->getMessage());
            $errors['general'] = 'We could not place your order. Please try again.';
        }
    }
}

$page_title = 'Checkout';
$nav_active = 'cart';
require __DIR__ . '/includes/header.php';

$field = static function (string $name, string $label, string $type = 'text', string $extra = '') use (&$form, &$errors): string {
    $err = $errors[$name] ?? '';
    return '<div class="field' . ($err ? ' has-error' : '') . '">'
        . '<label for="' . $name . '">' . e($label) . '</label>'
        . '<input id="' . $name . '" name="' . $name . '" type="' . $type . '" value="' . e($form[$name]) . '" required ' . $extra
        . ($err ? ' aria-invalid="true" aria-describedby="' . $name . '-err"' : '') . '>'
        . ($err ? '<p class="field-error" id="' . $name . '-err">' . e($err) . '</p>' : '')
        . '</div>';
};
?>
<div class="container page">
  <h1>Checkout</h1>
  <?php if (!empty($errors['general'])): ?><div class="alert alert-danger"><?= e($errors['general']) ?></div><?php endif; ?>

  <form method="post" action="checkout.php" class="two-col" novalidate>
    <?= csrf_field() ?>
    <div>
      <section class="panel">
        <h2>Delivery details</h2>
        <div class="form-grid">
          <?= $field('full_name', 'Full name', 'text', 'autocomplete="name" maxlength="100"') ?>
          <?= $field('phone', 'Mobile number', 'tel', 'autocomplete="tel-national" inputmode="numeric" maxlength="14" placeholder="10-digit number"') ?>
          <div class="field span-2<?= isset($errors['address']) ? ' has-error' : '' ?>">
            <label for="address">Address</label>
            <textarea id="address" name="address" rows="3" maxlength="300" required autocomplete="street-address"><?= e($form['address']) ?></textarea>
            <?php if (isset($errors['address'])): ?><p class="field-error"><?= e($errors['address']) ?></p><?php endif; ?>
          </div>
          <?= $field('city', 'City', 'text', 'autocomplete="address-level2" maxlength="80"') ?>
          <?= $field('postal_code', 'PIN code', 'text', 'autocomplete="postal-code" inputmode="numeric" maxlength="6" placeholder="6 digits"') ?>
        </div>
      </section>

      <section class="panel">
        <h2>Payment</h2>
        <label class="option is-selected">
          <input type="radio" name="payment_method" value="cod" checked>
          <span><strong>Cash on delivery</strong><br><span class="muted small">Pay when your order arrives.</span></span>
        </label>
      </section>

      <section class="panel">
        <h2>Items (<?= cart_count() ?>)</h2>
        <ul class="plain-list">
          <?php foreach ($items as $it): ?>
            <li><span><?= e($it['name']) ?> &times; <?= $it['qty'] ?></span><span><?= e(money($it['line_total'])) ?></span></li>
          <?php endforeach; ?>
        </ul>
      </section>
    </div>

    <aside class="summary">
      <h2>Order summary</h2>
      <dl class="summary-list">
        <div><dt>Subtotal</dt><dd><?= e(money($totals['subtotal'])) ?></dd></div>
        <div><dt>Shipping</dt><dd><?= $totals['shipping'] == 0 ? 'Free' : e(money($totals['shipping'])) ?></dd></div>
        <div><dt>GST (<?= (int) round(TAX_RATE * 100) ?>%)</dt><dd><?= e(money($totals['tax'])) ?></dd></div>
        <div class="summary-total"><dt>Total</dt><dd><?= e(money($totals['total'])) ?></dd></div>
      </dl>
      <button class="btn btn-block" type="submit">Place order</button>
      <a class="btn btn-ghost btn-block" href="cart.php">Back to cart</a>
    </aside>
  </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
