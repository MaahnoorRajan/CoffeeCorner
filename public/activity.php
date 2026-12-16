<?php
require __DIR__ . '/../includes/app.php';
$uid = member();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_post();
    $changed = match(field('action')) {
        'cancel_order' => run_query("UPDATE orders SET status='cancelled' WHERE id=? AND user_id=? AND status='placed'",[field('id'),$uid]),
        'cancel_booking' => run_query('DELETE FROM reservations WHERE id=? AND user_id=? AND slot_start>?',[field('id'),$uid,date('Y-m-d H:i:s')]),
        default => fail(422,'Unknown activity action.')
    };
    if (!$changed->rowCount()) fail(409,'This record cannot be cancelled.');
    go('activity.php','Cancellation confirmed.');
}
$orders = run_query('SELECT * FROM orders WHERE user_id=? ORDER BY id DESC',[$uid]);
$bookings = run_query('SELECT r.*,t.label FROM reservations r JOIN cafe_tables t ON t.id=r.table_id WHERE user_id=? ORDER BY slot_start DESC',[$uid])->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<h1>My activity</h1><?php
$balance = loyalty_balance($uid);
$progress = $balance % REWARD_BLOCK;
$credit = $balance - $progress;
?>
<section class="card loyalty-card" aria-labelledby="loyalty-title">
<div class="loyalty-balance">
<h2 id="loyalty-title">Loyalty tokens</h2>
<p><strong><?= $balance ?></strong> tokens available</p>
</div>
<div class="loyalty-rewards">
<strong><?= $credit ? $credit.' KGS available at checkout' : 'Your first 50 KGS reward' ?></strong>
<progress aria-label="Tokens toward the next 50 KGS reward" max="<?= REWARD_BLOCK ?>" value="<?= $progress ?>"></progress>
<p><?= REWARD_BLOCK - $progress ?> more tokens for <?= $credit ? 'another' : 'your first' ?> 50 KGS off.</p>
<h3>Earn per collected cup</h3>
<ul><?php foreach (SIZE_TOKENS as $size => $tokens): ?><li><?= ucfirst($size) ?> <strong>+<?= $tokens ?></strong></li><?php endforeach ?></ul>
</div></section>
<h2>Pickup orders</h2>
<?php $rows=$orders->fetchAll(); if (!$rows): ?><p>No orders yet. <a href="menu.php">Browse drinks</a></p><?php endif ?>
<?php foreach ($rows as $o): ?><article><div class="card-head">
<h3>#<?= (int)$o['id'] ?> · <?= h($o['item_name_snapshot']) ?></h3><span class="status"><?= h(ucfirst($o['status'])) ?></span></div><p><?= (int)$o['quantity'] ?> × <?= h($o['size'].' · '.$o['milk'].' milk · '.$o['syrup'].' syrup') ?> · <?= (int)$o['total_kgs'] - (int)$o['spent_tokens'] ?> KGS<?php if ($o['spent_tokens']): ?> (<?= (int)$o['spent_tokens'] ?> KGS loyalty discount)<?php endif ?></p><p><strong>Pickup:</strong> <?php if ($o['pickup_at']): ?><time datetime="<?= h(date('c', strtotime($o['pickup_at']))) ?>"><?= h(date('D, j M · H:i', strtotime($o['pickup_at']))) ?> (Naryn)</time><?php else: ?>As soon as ready<?php endif ?></p><?php if ($o['preparation']): ?><p><?= h($o['preparation']) ?></p><?php endif ?>
<?php if ($o['status']==='placed'): ?><form method="post"><?= token_field() ?><input type="hidden" name="id" value="<?= (int)$o['id'] ?>"><button name="action" value="cancel_order" class="button">Cancel order</button></form><?php endif ?></article><?php endforeach ?>
<h2>Table reservations</h2><?php if (!$bookings): ?><p>No reservations. <a href="reserve.php">Find a table</a></p><?php endif ?>
<?php foreach ($bookings as $b): ?><article><h3><?= h($b['label']) ?></h3><p><time datetime="<?= h(date('c', strtotime($b['slot_start']))) ?>"><?= h($b['slot_start']) ?></time> · <?= (int)$b['party_size'] ?> <?= (int)$b['party_size'] === 1 ? 'guest' : 'guests' ?></p>
<?php if ($b['slot_start']>date('Y-m-d H:i:s')): ?><form method="post"><?= token_field() ?><input type="hidden" name="id" value="<?= (int)$b['id'] ?>"><button name="action" value="cancel_booking" class="button">Cancel reservation</button></form><?php endif ?></article><?php endforeach ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
