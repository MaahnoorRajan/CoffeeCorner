<?php
require __DIR__ . '/../includes/app.php';
$q = $_GET['q'] ?? '';
$category = $_GET['category'] ?? '';
if (!is_string($q) || strlen($q) > 160 || !in_array($category, ['', 'Coffee', 'Tea'], true)) {
    fail(400, 'Check your search term and category.');
}
$sql = 'SELECT id, name, description, base_price_kgs FROM menu_items WHERE available = 1 AND LOCATE(?, name) > 0';
$params = [trim($q)];
if ($category !== '') {
    $sql .= ' AND category = ?';
    $params[] = $category;
}
$stmt = db()->prepare($sql . ' ORDER BY name');
$stmt->execute($params);
$items = $stmt->fetchAll();
require __DIR__ . '/../includes/drink-photo.php';
require __DIR__ . '/../includes/header.php';
?>
<form method="get" class="searchbar" role="search">
<input type="hidden" name="category" value="<?= h($category) ?>">
<input type="search" name="q" maxlength="160" aria-label="Search drinks" placeholder="Search drinks" value="<?= h($q) ?>"><button>Search</button></form>
<h1>Café menu</h1>
<nav class="chips" aria-label="Drink categories">
<?php foreach ([''=>'All drinks','Coffee'=>'Coffee','Tea'=>'Tea'] as $value=>$label): ?>
<a <?= $value === $category ? 'aria-current="true"' : '' ?> href="menu.php?<?= h(http_build_query(['category'=>$value,'q'=>$q])) ?>"><?= $label ?></a>
<?php endforeach ?></nav>
<?php if (!$items): ?><p>No drinks match. <a href="menu.php">Clear filters</a></p><?php endif ?>
<div class="products"><?php foreach ($items as $item): $photo = drink_photo($item['name']); ?>
<article class="card product">
<?php if ($photo): ?><a tabindex="-1" aria-hidden="true" href="drink.php?id=<?= (int)$item['id'] ?>"><img src="<?= h($photo) ?>" alt=""></a><?php endif ?>
<div class="card-body"><div class="product-title"><h2><a href="drink.php?id=<?= (int)$item['id'] ?>"><?= h($item['name']) ?></a></h2><strong><?= (int)$item['base_price_kgs'] ?> KGS</strong></div>
<p><?= h($item['description']) ?></p>
<a class="button" href="drink.php?id=<?= (int)$item['id'] ?>">Customize drink →</a></div></article>
<?php endforeach ?></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
