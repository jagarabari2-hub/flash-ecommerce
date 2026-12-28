<?php
declare(strict_types=1);

/**
 * The cart lives in the session as [product_id => quantity].
 * Prices and names are NOT stored there; they are read from the database each
 * time, so a price change is always reflected and nothing can be tampered with.
 */

function cart_raw(): array
{
    return is_array($_SESSION['cart'] ?? null) ? $_SESSION['cart'] : [];
}

function cart_count(): int
{
    return (int) array_sum(cart_raw());
}

function cart_add(int $productId, int $qty = 1): array
{
    $product = db_row('SELECT id, name, stock FROM products WHERE id = ?', 'i', [$productId]);
    if (!$product) {
        return ['ok' => false, 'message' => 'That product no longer exists.'];
    }
    if ((int) $product['stock'] < 1) {
        return ['ok' => false, 'message' => $product['name'] . ' is out of stock.'];
    }

    $cart = cart_raw();
    $limit = min(MAX_QTY_PER_ITEM, (int) $product['stock']);
    $new = min(($cart[$productId] ?? 0) + max(1, $qty), $limit);
    $capped = ($cart[$productId] ?? 0) + max(1, $qty) > $limit;

    $cart[$productId] = $new;
    $_SESSION['cart'] = $cart;

    return [
        'ok' => true,
        'message' => $capped
            ? 'Added to cart (maximum available: ' . $limit . ').'
            : 'Added to cart.',
    ];
}

function cart_set(int $productId, int $qty): void
{
    $cart = cart_raw();
    if (!isset($cart[$productId])) {
        return;
    }
    if ($qty < 1) {
        unset($cart[$productId]);
    } else {
        $stock = (int) db_value('SELECT stock FROM products WHERE id = ?', 'i', [$productId]);
        $cart[$productId] = min($qty, MAX_QTY_PER_ITEM, max($stock, 1));
    }
    $_SESSION['cart'] = $cart;
}

function cart_remove(int $productId): void
{
    $cart = cart_raw();
    unset($cart[$productId]);
    $_SESSION['cart'] = $cart;
}

function cart_clear(): void
{
    $_SESSION['cart'] = [];
}

/**
 * Cart lines joined with live product data. Products that were deleted are
 * dropped from the cart automatically.
 * @return list<array{id:int,name:string,price:float,image:?string,stock:int,qty:int,line_total:float}>
 */
function cart_items(): array
{
    $cart = cart_raw();
    if (!$cart) {
        return [];
    }
    $ids = array_map('intval', array_keys($cart));
    $marks = implode(',', array_fill(0, count($ids), '?'));
    $rows = db_all(
        "SELECT id, name, price, image, stock FROM products WHERE id IN ($marks)",
        str_repeat('i', count($ids)),
        $ids
    );

    $items = [];
    $clean = [];
    foreach ($rows as $row) {
        $qty = min((int) $cart[$row['id']], MAX_QTY_PER_ITEM);
        $row['id'] = (int) $row['id'];
        $row['price'] = (float) $row['price'];
        $row['stock'] = (int) $row['stock'];
        $row['qty'] = $qty;
        $row['line_total'] = round($row['price'] * $qty, 2);
        $items[] = $row;
        $clean[$row['id']] = $qty;
    }
    $_SESSION['cart'] = $clean;     // forget products that no longer exist
    return $items;
}

/** @return array{subtotal:float,shipping:float,tax:float,total:float} */
function cart_totals(array $items): array
{
    $subtotal = round(array_sum(array_column($items, 'line_total')), 2);
    $shipping = ($subtotal === 0.0 || $subtotal > FREE_SHIPPING_MIN) ? 0.0 : (float) SHIPPING_FEE;
    $tax = round($subtotal * TAX_RATE, 2);
    return [
        'subtotal' => $subtotal,
        'shipping' => $shipping,
        'tax' => $tax,
        'total' => round($subtotal + $shipping + $tax, 2),
    ];
}
