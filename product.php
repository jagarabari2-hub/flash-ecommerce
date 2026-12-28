<?php
require __DIR__ . '/includes/bootstrap.php';

$id = input_int('id', 'GET');
$product = $id > 0 ? db_row(
    'SELECT p.id, p.category_id, p.name, p.description, p.price, p.stock, p.image, c.name AS category_name
       FROM products p JOIN categories c ON c.id = p.category_id WHERE p.id = ?',
    'i', [$id]
) : null;

if (!$product) {
    http_response_code(404);
    $page_title = 'Product not found';
    require __DIR__ . '/includes/header.php';
    echo '<div class="container page"><div class="empty"><h1>Product not found</h1>'
       . '<p class="muted">It may have been removed.</p><a class="btn" href="products.php">Browse products</a></div></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$related = db_all(
    'SELECT id, name, description, price, stock, image FROM products
      WHERE category_id = ? AND id <> ? ORDER BY id LIMIT 4',
    'ii', [(int) $product['category_id'], $id]
);
[$stockText, $stockClass] = stock_label((int) $product['stock']);

$page_title = $product['name'];
$page_description = mb_strimwidth((string) $product['description'], 0, 150, '…');
$nav_active = 'products';
require __DIR__ . '/includes/header.php';
?>
<div class="container page">
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="index.php">Home</a> /
    <a href="products.php?category=<?= (int) $product['category_id'] ?>"><?= e($product['category_name']) ?></a> /
    <span><?= e($product['name']) ?></span>
  </nav>

  <div class="product-detail">
    <div class="product-photo">
      <img src="<?= e(product_image($product['image'], $product['name'])) ?>" alt="<?= e($product['name']) ?>"
           width="640" height="480" data-fallback="<?= e($product['name']) ?>">
    </div>

    <div class="product-info">
      <h1><?= e($product['name']) ?></h1>
      <p class="price price-large"><?= e(money($product['price'])) ?></p>
      <p class="stock <?= $stockClass ?>"><?= e($stockText) ?></p>
      <p><?= nl2br(e($product['description'])) ?></p>

      <?= add_to_cart_form((int) $product['id'], (int) $product['stock'], 'Add to cart', true) ?>

      <ul class="info-list">
        <li><svg class="icon" aria-hidden="true"><use href="#i-truck"/></svg>
          Free shipping on orders over <?= e(money(FREE_SHIPPING_MIN)) ?></li>
        <li><svg class="icon" aria-hidden="true"><use href="#i-shield"/></svg> Pay on delivery</li>
      </ul>
    </div>
  </div>

  <?php if ($related): ?>
    <section class="section-tight">
      <h2>More in <?= e($product['category_name']) ?></h2>
      <div class="grid grid-4">
        <?php foreach ($related as $r) { echo product_card($r); } ?>
      </div>
    </section>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
