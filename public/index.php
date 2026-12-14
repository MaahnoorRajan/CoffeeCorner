<?php
require __DIR__.'/../includes/app.php';
$items = run_query('SELECT id, name, description, base_price_kgs FROM menu_items WHERE available = 1 ORDER BY id LIMIT 3')->fetchAll();
require __DIR__.'/../includes/header.php';
?>
<section class="cover">
<div class="cover-inner"><div class="cover-copy"><h1>Sweet moments<br>start here.</h1>
<p>Pick your drink, choose your milk and syrup, and order ahead for pickup.</p>
<a class="button" href="menu.php">Browse drinks <span aria-hidden="true">→</span></a></div>
<img class="cover-photo" src="images/house-cup.jpg" alt="Cream-topped café cup with a raspberry on a matching saucer"></div>
</section>
<div class="home-body">
<?php if ($items): ?><section><div class="section-heading"><h2>From the menu</h2><a href="menu.php">Full menu <span aria-hidden="true">→</span></a></div>
<?php require __DIR__ . '/../includes/drink-grid.php'; ?>
</section><?php endif ?>
<section class="visit"><div><h2>Stay for a cup.</h2><p>Reserve a table for one to six guests. Sittings start on the hour, from 09:00 to 17:00.</p><a href="reserve.php">Find a table <span aria-hidden="true">→</span></a></div>
<div><h2>At the café</h2><p>Explore upcoming café events and save your seat.</p><a href="<?= h($eventsUrl) ?>">View events <span aria-hidden="true">→</span></a></div></section></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
