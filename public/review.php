<?php
require __DIR__ . '/../includes/app.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Allow: POST'); fail(405,'Use the drink form to preview a price.'); }
$item = drink($_POST['id'] ?? null);
try { $price = quote((int)$item['base_price_kgs'],$_POST); }
catch (InvalidArgumentException $e) { fail(422,$e->getMessage()); }
$pickup = $_POST['pickup_at'] ?? '';
$slots = pickup_slots();
if (!is_string($pickup) || ($pickup !== '' && !isset($slots[$pickup]))) {
    fail(422, 'Choose a future pickup time from the drink menu.');
}
if (isset($_SESSION['uid'])) {
    verify_post();
    $balance = loyalty_balance((int)$_SESSION['uid']);
    $maxBlocks = intdiv(min($balance, $price['total']), REWARD_BLOCK);
    $_SESSION['draft'] = ['key'=>bin2hex(random_bytes(32)), 'id'=>$item['id'], 'base'=>(int)$item['base_price_kgs'],
        'pickup_at'=>$pickup, 'size'=>field('size'),'milk'=>field('milk'),'syrup'=>field('syrup'),'quantity'=>$price['quantity']] + $price['choices'];
}
require __DIR__ . '/../includes/drink-photo.php';
$photo = drink_photo($item['name']);
require __DIR__ . '/../includes/header.php';
?>
<h1>Review your drink</h1>
<div class="<?= $photo ? 'drink-layout' : '' ?>">
<?php if ($photo): ?><img src="<?= h($photo) ?>" alt="<?= h($item['name']) ?>"><?php endif ?>
<article><h2>Order summary</h2><h3><?= h($item['name']) ?></h3>
<p><?= h(field('size')) ?> · <?= h(field('milk')) ?> milk · <?= h(field('syrup')) ?> syrup</p>
<p><?= h(implode(' · ', $price['choices'])) ?></p>
<p>Pickup: <?= h($slots[$pickup] ?? 'As soon as ready') ?> (Naryn)</p>
<p><?= $price['quantity'] ?> × <?= $price['unit'] ?> KGS</p><strong>Total: <?= $price['total'] ?> KGS</strong>
<?php if (isset($_SESSION['uid'])): ?><form action="place-order.php" method="post"><?= token_field() ?>
<p>Collect this order to earn <?= SIZE_TOKENS[field('size')] * $price['quantity'] ?> tokens. Your balance is <?= $balance ?> tokens.</p>
<?php if ($maxBlocks > 0): ?>
<label>Use loyalty tokens<select name="blocks">
<option value="0">Save my tokens · pay <?= $price['total'] ?> KGS</option>
<?php for ($n=1; $n <= $maxBlocks; $n++): $discount = $n * REWARD_BLOCK; ?>
<option value="<?= $n ?>"><?= $discount ?> tokens · pay <?= $price['total'] - $discount ?> KGS</option>
<?php endfor ?></select></label>
<?php endif ?>
<input type="hidden" name="key" value="<?= $_SESSION['draft']['key'] ?>"><button class="button">Confirm pickup order</button></form>
<?php else: ?><p><a href="login.php">Sign in</a> to configure and confirm a pickup order.</p><?php endif ?>
<a href="drink.php?id=<?= (int)$item['id'] ?>">Change options</a></article></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
