<?php
/**
 * Shared page header. Set these before including:
 *   $page_title  (string)  - page <title> and heading context
 *   $nav_active  (string)  - 'home' | 'categories' | 'products' | 'cart' | 'account'
 */
$page_title = $page_title ?? APP_NAME;
$nav_active = $nav_active ?? '';
$cartCount  = cart_count();
$flashes    = flash_pull();
$navClass   = static fn(string $key): string => $nav_active === $key ? ' class="is-active" aria-current="page"' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= e($page_description ?? 'Shop electronics, fashion, home, books and more at ' . APP_NAME . '.') ?>">
  <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
  <title><?= e($page_title) ?> · <?= e(APP_NAME) ?></title>
  <link rel="apple-touch-icon" sizes="180x180" href="assets/favicon/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="assets/favicon/favicon-16x16.png">
  <link rel="shortcut icon" href="assets/favicon/favicon.ico">
  <link rel="manifest" href="assets/favicon/site.webmanifest">
  <meta name="theme-color" content="#d9480f">
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/js/app.js" defer></script>
</head>
<body>
  <!-- Icon sprite (inline SVG, no icon font or CDN needed) -->
  <svg class="sprite" width="0" height="0" aria-hidden="true" focusable="false">
    <symbol id="i-bolt" viewBox="0 0 24 24"><path d="M13 2 4 14h6l-1 8 9-12h-6z" fill="currentColor"/></symbol>
    <symbol id="i-cart" viewBox="0 0 24 24"><path d="M3 4h2l2.4 11h10.2L20 7H6.2M9 20a1 1 0 1 0 0 .01M17 20a1 1 0 1 0 0 .01" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
    <symbol id="i-user" viewBox="0 0 24 24"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm-8 8c0-4 3.6-6 8-6s8 2 8 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></symbol>
    <symbol id="i-search" viewBox="0 0 24 24"><path d="m21 21-4.3-4.3M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></symbol>
    <symbol id="i-trash" viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24"><path d="m5 12.5 4.5 4.5L19 7.5" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></symbol>
    <symbol id="i-truck" viewBox="0 0 24 24"><path d="M2 6h12v10H2zM14 10h4l3 3v3h-7M7 19a1.5 1.5 0 1 0 0 .01M17 19a1.5 1.5 0 1 0 0 .01" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></symbol>
    <symbol id="i-undo" viewBox="0 0 24 24"><path d="M9 14 4 9l5-5M4 9h10a6 6 0 0 1 0 12h-3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
    <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 3 4 6v6c0 5 3.4 8 8 9 4.6-1 8-4 8-9V6z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></symbol>
  </svg>

  <a class="skip-link" href="#main">Skip to content</a>

  <header class="site-header">
    <div class="container header-row">
      <a class="brand" href="index.php" aria-label="<?= e(APP_NAME) ?> home">
        <img class="brand-logo" src="assets/favicon/android-chrome-192x192.png" alt="" width="32" height="32"><?= e(APP_NAME) ?>
      </a>

      <!-- Mobile menu: pure CSS checkbox toggle, no JavaScript -->
      <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Toggle menu">
      <label for="nav-toggle" class="nav-burger" aria-hidden="true"><span></span></label>

      <nav class="main-nav" aria-label="Main">
        <form class="nav-search" action="products.php" method="get" role="search">
          <label class="sr-only" for="nav-q">Search products</label>
          <input id="nav-q" type="search" name="q" maxlength="60" placeholder="Search products"
                 value="<?= e(input('q', 'GET', 60)) ?>">
          <button type="submit" aria-label="Search"><svg class="icon"><use href="#i-search"/></svg></button>
        </form>
        <a href="categories.php"<?= $navClass('categories') ?>>Categories</a>
        <a href="products.php"<?= $navClass('products') ?>>Products</a>
        <a href="cart.php"<?= $navClass('cart') ?> class="nav-cart">
          <svg class="icon" aria-hidden="true"><use href="#i-cart"/></svg>Cart
          <span class="cart-badge" data-cart-count<?= $cartCount ? '' : ' hidden' ?>><?= (int) $cartCount ?></span>
        </a>
        <?php if (is_logged_in()): ?>
          <a href="profile.php"<?= $navClass('account') ?>><svg class="icon" aria-hidden="true"><use href="#i-user"/></svg>Account</a>
          <form action="logout.php" method="post" class="nav-logout">
            <?= csrf_field() ?>
            <button type="submit" class="link-button">Log out</button>
          </form>
        <?php else: ?>
          <a href="login.php" class="btn btn-small">Log in</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <div class="flash-area" aria-live="polite">
    <?php foreach ($flashes as $f): ?>
      <div class="container"><div class="alert alert-<?= e($f['type']) ?>" role="status"><?= e($f['message']) ?></div></div>
    <?php endforeach; ?>
  </div>

  <main id="main">
