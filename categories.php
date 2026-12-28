<?php
require __DIR__ . '/includes/bootstrap.php';

$categories = db_all(
    'SELECT c.id, c.name, c.image, COUNT(p.id) AS product_count
       FROM categories c LEFT JOIN products p ON p.category_id = c.id
   GROUP BY c.id, c.name, c.image
   ORDER BY c.name'
);

$page_title = 'Categories';
$nav_active = 'categories';
require __DIR__ . '/includes/header.php';
?>
<div class="container page">
  <h1>Categories</h1>
  <div class="grid grid-4">
    <?php foreach ($categories as $c) { echo category_card($c); } ?>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
