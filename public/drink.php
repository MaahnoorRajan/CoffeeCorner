<?php
require __DIR__ . '/../includes/app.php';
require __DIR__ . '/../includes/drink-photo.php';
$item = drink($_GET['id'] ?? null);
$photo = drink_photo($item['name']);
require __DIR__ . '/../includes/header.php';
?>
<p><a href="menu.php">← Back to menu</a></p>
<div class="<?= $photo ? 'drink-layout' : '' ?>">
<?php if ($photo): ?><img src="<?= h($photo) ?>" alt="<?= h($item['name']) ?>"><?php endif ?>
<section><h1><?= h($item['name']) ?></h1><p><?= h($item['description']) ?></p>
<strong>From <?= (int)$item['base_price_kgs'] ?> KGS</strong>
<form action="review.php" method="post"><?= token_field() ?>
<input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
<?php foreach (OPTIONS as $field => $values): ?>
<label><?= ucfirst($field) ?><select name="<?= $field ?>">
<?php foreach ($values as $key => $extra): ?>
<option value="<?= $key ?>"><?= ucfirst($key) ?> (+<?= $extra ?> KGS)</option>
<?php endforeach ?></select></label>
<?php endforeach ?>
<label>Quantity <input type="number" name="quantity" min="1" max="5" required value="1"></label>
<button>Preview price</button></form></section></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
