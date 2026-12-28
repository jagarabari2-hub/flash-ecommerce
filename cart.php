<?php
require __DIR__ . '/includes/bootstrap.php';

/* ------------------------------------------------------------ actions */
if (is_post()) {
    csrf_require();
    $action    = input('action');
    $productId = input_int('product_id', 'POST');
    $back      = safe_local_url(input('return_to'), 'cart.php');
    $result    = ['ok' => true, 'message' => ''];

    switch ($action) {
        case 'add':
            $result = cart_add($productId, max(1, input_int('qty', 'POST', 1)));
            break;
        case 'update':
            cart_set($productId, input_int('qty', 'POST'));
            $result['message'] = 'Cart updated.';
            break;
        case 'remove':
            cart_remove($productId);
            $result['message'] = 'Item removed.';
            break;
        case 'clear':
            cart_clear();
            $result['message'] = 'Cart emptied.';
            break;
        default:
            $result = ['ok' => false, 'message' => 'Unknown action.'];
    }

    if (wants_json()) {
        json_response($result + ['count' => cart_count()], $result['ok'] ? 200 : 422);
    }
    flash($result['message'], $result['ok'] ? 'success' : 'danger');
    redirect($action === 'add' ? $back : 'cart.php');
}

/* --------------------------------------------------------------- page */
$items  = cart_items();
$totals = cart_totals($items);

$page_title = 'Shopping cart';
$nav_active = 'cart';
require __DIR__ . '/includes/header.php';
?>
<div class="container page">
  <h1>Shopping cart</h1>

  <?php if (!$items): ?>
    <div class="empty">
      <h2>Your cart is empty</h2>
      <p class="muted">Add a few products and they will show up here.</p>
      <a class="btn" href="products.php">Continue shopping</a>
    </div>
  <?php else: ?>
    <div class="two-col">
      <div class="cart-list">
        <?php foreach ($items as $it): ?>
          <div class="cart-row">
            <a href="product.php?id=<?= $it['id'] ?>">
              <img src="<?= e(product_image($it['image'], $it['name'])) ?>" alt="" width="96" height="96" loading="lazy" data-fallback="<?= e($it['name']) ?>">
            </a>
            <div class="cart-info">
              <a class="cart-name" href="product.php?id=<?= $it['id'] ?>"><?= e($it['name']) ?></a>
              <span class="muted small"><?= e(money($it['price'])) ?> each</span>
              <?php if ($it['stock'] < $it['qty']): ?>
                <span class="stock stock-low">Only <?= $it['stock'] ?> left. Lower the quantity to check out.</span>
              <?php endif; ?>
            </div>

            <form method="post" action="cart.php" class="cart-qty">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="update">
              <input type="hidden" name="product_id" value="<?= $it['id'] ?>">
              <label class="sr-only" for="q<?= $it['id'] ?>">Quantity for <?= e($it['name']) ?></label>
              <input class="qty-input" id="q<?= $it['id'] ?>" type="number" name="qty" value="<?= $it['qty'] ?>"
                     min="1" max="<?= min(MAX_QTY_PER_ITEM, max(1, $it['stock'])) ?>" data-autosubmit>
              <button class="btn btn-small btn-ghost" type="submit">Update</button>
            </form>

            <div class="cart-total"><?= e(money($it['line_total'])) ?></div>

            <form method="post" action="cart.php">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="remove">
              <input type="hidden" name="product_id" value="<?= $it['id'] ?>">
              <button class="icon-button" type="submit" aria-label="Remove <?= e($it['name']) ?>">
                <svg class="icon"><use href="#i-trash"/></svg>
              </button>
            </form>
          </div>
        <?php endforeach; ?>

        <form method="post" action="cart.php" data-confirm="Remove everything from your cart?">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="clear">
          <button class="link-button danger" type="submit">Empty cart</button>
        </form>
      </div>

      <aside class="summary">
        <h2>Order summary</h2>
        <dl class="summary-list">
          <div><dt>Subtotal</dt><dd><?= e(money($totals['subtotal'])) ?></dd></div>
          <div><dt>Shipping</dt><dd><?= $totals['shipping'] == 0 ? 'Free' : e(money($totals['shipping'])) ?></dd></div>
          <div><dt>GST (<?= (int) round(TAX_RATE * 100) ?>%)</dt><dd><?= e(money($totals['tax'])) ?></dd></div>
          <div class="summary-total"><dt>Total</dt><dd><?= e(money($totals['total'])) ?></dd></div>
        </dl>
        <?php if ($totals['shipping'] > 0): ?>
          <p class="muted small">Add <?= e(money(FREE_SHIPPING_MIN - $totals['subtotal'] + 0.01)) ?> more for free shipping.</p>
        <?php endif; ?>
        <a class="btn btn-block" href="checkout.php">Proceed to checkout</a>
        <a class="btn btn-ghost btn-block" href="products.php">Continue shopping</a>
      </aside>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
