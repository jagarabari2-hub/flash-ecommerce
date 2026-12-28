  </main>

  <footer class="site-footer">
    <div class="container footer-row">
      <div>
        <a class="brand" href="index.php"><img class="brand-logo" src="assets/favicon/android-chrome-192x192.png" alt="" width="32" height="32"><?= e(APP_NAME) ?></a>
        <p class="muted">Everyday products at fair prices.</p>
      </div>
      <nav aria-label="Footer">
        <a href="categories.php">Categories</a>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart</a>
        <?php if (is_logged_in()): ?><a href="profile.php">My account</a><?php else: ?><a href="login.php">Log in</a><?php endif; ?>
      </nav>
    </div>
    <div class="container footer-bottom">&copy; <?= date('Y') ?> <?= e(APP_NAME) ?></div>
  </footer>
</body>
</html>
