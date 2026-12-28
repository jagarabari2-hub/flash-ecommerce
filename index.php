<?php
require __DIR__ . '/includes/bootstrap.php';

$categories = db_all('SELECT id, name, image FROM categories ORDER BY id LIMIT 8');
$featured   = db_all('SELECT id, name, description, price, stock, image FROM products ORDER BY id DESC LIMIT 8');

$page_title = 'Online shopping';
$nav_active = 'home';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="container">
    <h1>Everyday products, delivered.</h1>
    <p>Browse electronics, fashion, home essentials and more. Free shipping on orders over <?= e(money(FREE_SHIPPING_MIN)) ?>, and you can pay on delivery.</p>
    <p><a class="btn btn-large" href="products.php">Shop all products</a></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <h2>Shop by category</h2>
      <a href="categories.php">All categories &rarr;</a>
    </div>
    <div class="grid grid-4">
      <?php foreach ($categories as $c) { echo category_card($c); } ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head">
      <h2>New arrivals</h2>
      <a href="products.php">View all &rarr;</a>
    </div>
    <div class="grid grid-4">
      <?php foreach ($featured as $p) { echo product_card($p); } ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container grid grid-3 perks">
    <div><svg class="icon icon-lg" aria-hidden="true"><use href="#i-truck"/></svg>
      <h3>Free shipping</h3><p class="muted">On orders over <?= e(money(FREE_SHIPPING_MIN)) ?>. Otherwise a flat <?= e(money(SHIPPING_FEE)) ?>.</p></div>
    <div><svg class="icon icon-lg" aria-hidden="true"><use href="#i-shield"/></svg>
      <h3>Pay on delivery</h3><p class="muted">Pay in cash when your order arrives.</p></div>
    <div><svg class="icon icon-lg" aria-hidden="true"><use href="#i-check"/></svg>
      <h3>Live stock</h3><p class="muted">Availability is checked again when you place your order.</p></div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
