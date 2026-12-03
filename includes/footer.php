</main>
<footer class="site-footer">
<div class="footer-inner">
<div><a class="footer-brand" href="index.php">Coffee Corner.</a><p>Naryn, Kyrgyzstan</p></div>
<nav aria-label="Footer navigation"><a href="menu.php">Drink menu</a><a href="reserve.php">Reserve a table</a><a href="<?= h(getenv('CAFE_EVENTS_URL') ?: 'http://localhost:8002/') ?>">Café events</a></nav>
<small>© <?= date('Y') ?> Coffee Corner</small>
</div></footer></body></html>