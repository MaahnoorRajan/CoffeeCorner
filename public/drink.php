<?php
require __DIR__ . '/../includes/app.php';
require __DIR__ . '/../includes/drink-photo.php';
$item = drink($_GET['id'] ?? null);
$photo = drink_photo($item['name']);
require __DIR__ . '/../includes/header.php';
?>
<p><a href="menu.php"><span aria-hidden="true">←</span> Back to menu</a></p>
<div class="drink-intro">
<?php if ($photo): ?><img src="<?= h($photo) ?>" alt="<?= h($item['name']) ?>"><?php endif ?>
<section><h1><?= h($item['name']) ?></h1><p><?= h($item['description']) ?></p>
<strong>From <?= (int)$item['base_price_kgs'] ?> KGS</strong>
</section></div><form class="drink-builder" action="review.php" method="post"><?= token_field() ?>
<input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
<?php
/* Shuffle the three swatches per drink and row, cycling through each before repeating. */
function choice(string $field, string $value, string $label, bool $checked, int $extra = 0): void {
    global $item;
    static $rows = [];
    if (!isset($rows[$field])) {
        $colors = ['peach', 'oat', 'berry'];
        $seed = $item['id'].'/'.$field.'/';
        usort($colors, static fn($a, $b) => strcmp(hash('sha256', $seed.$a), hash('sha256', $seed.$b)));
        $rows[$field] = ['colors' => $colors, 'next' => 0];
    }
    $row = &$rows[$field];
    $swatch = $row['colors'][$row['next']++ % 3];
?>
<label class="drink-choice" data-swatch="<?= $swatch ?>">
    <input type="radio" name="<?= h($field) ?>" value="<?= h($value) ?>" <?= $checked ? 'checked' : '' ?>>
    <span><?= h($label) ?><?php if ($extra): ?> <small>+<?= $extra ?> KGS</small><?php endif ?></span>
</label>
<?php } ?>
<?php foreach (OPTIONS + PREPARATION as $field => $values): ?>
<fieldset class="choice-group" data-group="<?= h($field) ?>"><legend><?= ucfirst($field) ?></legend>
<div class="choice-row">
<?php foreach ($values as $key => $extra) choice($field, $key, ucfirst($key), $key === array_key_first($values), $extra); ?>
</div></fieldset>
<?php endforeach ?>
<fieldset class="choice-group" data-group="quantity"><legend>Quantity</legend><div class="choice-row">
<?php foreach (range(1,5) as $n) choice('quantity', (string)$n, (string)$n, $n === 1); ?>
</div></fieldset>
<fieldset class="choice-group" data-group="pickup"><legend>Pickup time (Naryn)</legend>
<?php choice('pickup_at', '', 'As soon as ready', true); ?>
<details class="pickup-choices"><summary>Schedule a pickup</summary>
<?php
$days = [];
foreach (pickup_slots() as $value => $label) {
    $days[substr($value, 0, 10)][$value] = substr($value, 11, 5);
}
foreach ($days as $day => $times): ?>
<fieldset class="choice-group"><legend><?= h(date('l, j M', strtotime($day))) ?></legend><div class="choice-row">
<?php foreach ($times as $value => $time) choice('pickup_at', $value, $time, false); ?>
</div></fieldset>
<?php endforeach ?>
</details></fieldset>
<button class="button">Preview price</button></form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
