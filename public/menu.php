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
require __DIR__ . '/../includes/header.php';
?>
<div class="menu-hero">
    <video muted loop playsinline autoplay aria-hidden="true" tabindex="-1" poster="images/menu-hero.webp" data-src="images/menu-hero.mp4"></video>
    <div class="menu-hero-copy">
        <h1>Our Café Menu</h1>
        <p>Handcrafted coffee, comforting teas, and a moment to unwind.</p>
    </div>
    <button type="button" class="menu-motion" aria-label="Pause steam animation" hidden>
        <svg viewBox="0 0 24 24" aria-hidden="true"><path class="pause" d="M7 5h3v14H7zm7 0h3v14h-3z"/><path class="play" d="m8 4 12 8-12 8z"/></svg>
    </button>
</div>
<script defer src="menu-hero.js"></script>
<div class="menu-toolbar">
<nav class="chips" aria-label="Drink categories">
<?php foreach ([''=>'All drinks','Coffee'=>'Coffee','Tea'=>'Tea'] as $value=>$label): ?>
<a <?= $value === $category ? 'aria-current="true"' : '' ?> href="menu.php?<?= h(http_build_query(['category'=>$value,'q'=>$q])) ?>">
<svg aria-hidden="true" viewBox="0 0 24 24">
<?php if ($value === 'Coffee'): ?><path d="M3 9h13v5a6 6 0 0 1-6 6H9a6 6 0 0 1-6-6Zm13 1h2a3 3 0 0 1 0 6h-2M7 6V3m5 3V3"/>
<?php elseif ($value === 'Tea'): ?><path d="M5 18C0 9 9 4 21 3c0 10-4 18-13 16M3 22l13-13"/>
<?php else: ?><path d="M3 3h7v7H3zm11 0h7v7h-7zM3 14h7v7H3zm11 0h7v7h-7z"/>
<?php endif ?></svg><?= $label ?></a>
<?php endforeach ?></nav>
<form method="get" class="searchbar" role="search">
<input type="hidden" name="category" value="<?= h($category) ?>">
<label class="menu-search"><svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="10" cy="10" r="6.5"/><path d="m15 15 6 6"/></svg>
<input type="search" name="q" maxlength="160" aria-label="Search drinks" placeholder="Search drinks" value="<?= h($q) ?>"></label><button>Search</button></form>
</div>
<?php if (!$items): ?><p>No drinks match. <a href="menu.php">Clear filters</a></p><?php endif ?>
<?php require __DIR__ . '/../includes/drink-grid.php'; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
