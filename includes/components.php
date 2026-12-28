<?php
declare(strict_types=1);

/** Reusable HTML pieces shared by several pages. */

function stock_label(int $stock): array
{
    if ($stock < 1) {
        return ['Out of stock', 'stock-out'];
    }
    if ($stock <= 5) {
        return ['Only ' . $stock . ' left', 'stock-low'];
    }
    return ['In stock', 'stock-in'];
}

/** "Add to cart" form. Works without JavaScript; app.js upgrades it to AJAX. */
function add_to_cart_form(int $productId, int $stock, string $label = 'Add to cart', bool $withQty = false): string
{
    if ($stock < 1) {
        return '<button type="button" class="btn btn-small" disabled>Out of stock</button>';
    }
    $qty = $withQty
        ? '<label class="sr-only" for="qty-' . $productId . '">Quantity</label>'
          . '<input class="qty-input" id="qty-' . $productId . '" type="number" name="qty" value="1" min="1" max="'
          . min(MAX_QTY_PER_ITEM, $stock) . '">'
        : '<input type="hidden" name="qty" value="1">';

    return '<form method="post" action="cart.php" class="add-form" data-cart-form>'
        . csrf_field()
        . '<input type="hidden" name="action" value="add">'
        . '<input type="hidden" name="product_id" value="' . $productId . '">'
        . '<input type="hidden" name="return_to" value="' . e(current_local_url()) . '">'
        . $qty
        . '<button type="submit" class="btn' . ($withQty ? '' : ' btn-small') . '">'
        . '<svg class="icon" aria-hidden="true"><use href="#i-cart"/></svg>' . e($label) . '</button>'
        . '</form>';
}

function product_card(array $p): string
{
    $id = (int) $p['id'];
    [$stockText, $stockClass] = stock_label((int) $p['stock']);
    ob_start(); ?>
    <article class="card product-card">
      <a class="card-media" href="product.php?id=<?= $id ?>" tabindex="-1" aria-hidden="true">
        <img src="<?= e(product_image($p['image'], $p['name'])) ?>" alt="" width="400" height="300" loading="lazy" data-fallback="<?= e($p['name']) ?>">
      </a>
      <div class="card-body">
        <h3 class="card-title"><a href="product.php?id=<?= $id ?>"><?= e($p['name']) ?></a></h3>
        <p class="card-text"><?= e(mb_strimwidth((string) $p['description'], 0, 70, '…')) ?></p>
        <p class="stock <?= $stockClass ?>"><?= e($stockText) ?></p>
        <div class="card-foot">
          <span class="price"><?= e(money($p['price'])) ?></span>
          <?= add_to_cart_form($id, (int) $p['stock']) ?>
        </div>
      </div>
    </article>
    <?php
    return (string) ob_get_clean();
}

function category_card(array $c): string
{
    $count = isset($c['product_count']) ? (int) $c['product_count'] : null;
    ob_start(); ?>
    <a class="card category-card" href="products.php?category=<?= (int) $c['id'] ?>">
      <span class="card-media">
        <img src="<?= e(category_image($c['image'], $c['name'])) ?>" alt="" width="400" height="300" loading="lazy" data-fallback="<?= e($c['name']) ?>">
      </span>
      <span class="card-body">
        <span class="card-title"><?= e($c['name']) ?></span>
        <?php if ($count !== null): ?>
          <span class="muted small"><?= $count ?> <?= $count === 1 ? 'product' : 'products' ?></span>
        <?php endif; ?>
      </span>
    </a>
    <?php
    return (string) ob_get_clean();
}

function pagination_links(array $pg, array $query): string
{
    if ($pg['pages'] < 2) {
        return '';
    }
    $link = static function (int $n) use ($query): string {
        return 'products.php?' . http_build_query(array_filter($query + ['page' => $n], static fn($v) => $v !== '' && $v !== null));
    };
    $html = '<nav class="pagination" aria-label="Pagination">';
    if ($pg['page'] > 1) {
        $html .= '<a href="' . e($link($pg['page'] - 1)) . '" rel="prev">&larr; Previous</a>';
    }
    for ($i = 1; $i <= $pg['pages']; $i++) {
        $html .= $i === $pg['page']
            ? '<span class="is-current" aria-current="page">' . $i . '</span>'
            : '<a href="' . e($link($i)) . '">' . $i . '</a>';
    }
    if ($pg['page'] < $pg['pages']) {
        $html .= '<a href="' . e($link($pg['page'] + 1)) . '" rel="next">Next &rarr;</a>';
    }
    return $html . '</nav>';
}
