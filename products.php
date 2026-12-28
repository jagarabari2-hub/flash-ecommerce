<?php
require __DIR__ . '/includes/bootstrap.php';

/* Sorting is whitelisted: user input never reaches ORDER BY directly. */
$sorts = [
    'newest'     => ['Newest',            'p.id DESC'],
    'price_asc'  => ['Price: low to high', 'p.price ASC, p.id DESC'],
    'price_desc' => ['Price: high to low', 'p.price DESC, p.id DESC'],
    'name'       => ['Name: A to Z',       'p.name ASC'],
];

$q          = input('q', 'GET', 60);
$categoryId = input_int('category', 'GET');
$rawSort    = $_GET['sort'] ?? '';
$sort       = is_string($rawSort) && isset($sorts[$rawSort]) ? $rawSort : 'newest';

$where = [];
$types = '';
$args  = [];
if ($q !== '') {
    $where[] = '(p.name LIKE ? OR p.description LIKE ?)';
    $like = '%' . addcslashes($q, '%_\\') . '%';
    $types .= 'ss';
    array_push($args, $like, $like);
}
if ($categoryId > 0) {
    $where[] = 'p.category_id = ?';
    $types .= 'i';
    $args[] = $categoryId;
}
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$total = (int) db_value("SELECT COUNT(*) FROM products p $whereSql", $types, $args);
$pg    = paginate($total, input_int('page', 'GET', 1), PRODUCTS_PER_PAGE);

$products = db_all(
    "SELECT p.id, p.name, p.description, p.price, p.stock, p.image
       FROM products p $whereSql ORDER BY {$sorts[$sort][1]} LIMIT ? OFFSET ?",
    $types . 'ii',
    array_merge($args, [$pg['per_page'], $pg['offset']])
);

$filterCategories = db_all(
    'SELECT c.id, c.name FROM categories c
      WHERE EXISTS (SELECT 1 FROM products p WHERE p.category_id = c.id) ORDER BY c.name'
);
$currentCategory = $categoryId > 0 ? db_row('SELECT name FROM categories WHERE id = ?', 'i', [$categoryId]) : null;

$heading = $currentCategory['name'] ?? ($q !== '' ? 'Results for “' . $q . '”' : 'All products');
$query   = ['q' => $q, 'category' => $categoryId ?: '', 'sort' => $sort === 'newest' ? '' : $sort];

$page_title = $heading;
$nav_active = 'products';
require __DIR__ . '/includes/header.php';
?>
<div class="container page">
  <h1><?= e($heading) ?></h1>

  <form class="toolbar" method="get" action="products.php">
    <label class="sr-only" for="q">Search</label>
    <input id="q" type="search" name="q" maxlength="60" placeholder="Search products" value="<?= e($q) ?>">

    <label class="sr-only" for="category">Category</label>
    <select id="category" name="category">
      <option value="">All categories</option>
      <?php foreach ($filterCategories as $c): ?>
        <option value="<?= (int) $c['id'] ?>"<?= (int) $c['id'] === $categoryId ? ' selected' : '' ?>><?= e($c['name']) ?></option>
      <?php endforeach; ?>
    </select>

    <label class="sr-only" for="sort">Sort by</label>
    <select id="sort" name="sort">
      <?php foreach ($sorts as $key => [$label]): ?>
        <option value="<?= e($key) ?>"<?= $key === $sort ? ' selected' : '' ?>><?= e($label) ?></option>
      <?php endforeach; ?>
    </select>

    <button class="btn" type="submit">Apply</button>
    <?php if ($q !== '' || $categoryId || $sort !== 'newest'): ?>
      <a class="btn btn-ghost" href="products.php">Clear</a>
    <?php endif; ?>
  </form>

  <p class="muted"><?= $total ?> <?= $total === 1 ? 'product' : 'products' ?></p>

  <?php if (!$products): ?>
    <div class="empty">
      <h2>No products found</h2>
      <p class="muted">Try a different search or <a href="products.php">browse everything</a>.</p>
    </div>
  <?php else: ?>
    <div class="grid grid-4">
      <?php foreach ($products as $p) { echo product_card($p); } ?>
    </div>
    <?= pagination_links($pg, $query) ?>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
