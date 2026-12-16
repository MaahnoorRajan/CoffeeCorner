<?php
require __DIR__ . '/../includes/app.php';
$uid = member();
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($post) verify_post();
$input = $post ? $_POST : $_GET;
$date = $input['date'] ?? date('Y-m-d', strtotime('tomorrow'));
$hour = $input['hour'] ?? '09';
$party = filter_var($input['party'] ?? 2,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>6]]);
$hours = array_map(fn($n)=>sprintf('%02d',$n),range(9,17));
if (!is_string($date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$date) || !in_array($hour,$hours,true) || !$party) {
    fail(422,'Choose a date, an opening hour and a party of 1–6.');
}
$slot = $date . ' ' . $hour . ':00:00';
$time = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s',$slot);
if (!$time || $time->format('Y-m-d H:i:s') !== $slot || $time <= new DateTimeImmutable()) fail(422,'Choose a future date and hour.');
if ($post) {
    $table = run_query('SELECT id FROM cafe_tables WHERE id=? AND seats>=?', [field('table_id'),$party])->fetchColumn();
    if (!$table) fail(422,'Choose a table that seats your party.');
    try {
        run_query('INSERT INTO reservations(user_id,table_id,slot_start,party_size) VALUES(?,?,?,?)',[$uid,$table,$slot,$party]);
        go('activity.php','Table reserved for one hour.');
    } catch (PDOException $e) {
        if (($e->errorInfo[1] ?? 0) !== 1062) throw $e;
        $notice='That table was just booked. Choose another table or hour.';
        http_response_code(409);
    }
}
$tables = run_query('SELECT t.id,t.label,t.seats,r.id AS booking FROM cafe_tables t
    LEFT JOIN reservations r ON r.table_id=t.id AND r.slot_start=? ORDER BY t.id',[$slot])->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<h1>Reserve a table</h1><p>One-hour sittings, 09:00–18:00 local time.</p>
<form method="get" class="filters room-filters"><label>Date<input type="date" name="date" required min="<?= date('Y-m-d') ?>" value="<?= h($date) ?>"></label>
<?php foreach (['hour' => $hours, 'party' => range(1,6)] as $field => $options): ?>
<fieldset class="choice-group"><legend><?= $field === 'hour' ? 'Time' : 'Guests' ?></legend>
<div class="choice-row">
<?php foreach ($options as $i => $value): ?>
<label class="drink-choice" data-swatch="<?= ['peach','oat','berry'][($i + ($field === 'party' ? 1 : 0)) % 3] ?>">
<input type="radio" name="<?= $field ?>" value="<?= $value ?>" <?= $value === ($field === 'hour' ? $hour : $party) ? 'checked' : '' ?>>
<span><?= $field === 'hour' ? $value.':00' : $value ?></span></label>
<?php endforeach ?></div></fieldset>
<?php endforeach ?>
<button class="button">Find tables</button></form>
<h2>Choose your table</h2>
<p><?= h(date('D, j M', $time->getTimestamp())) ?> at <?= h($hour) ?>:00 · <?= $party ?> <?= $party === 1 ? 'guest' : 'guests' ?> · Select a table, then confirm below.</p>
<?php if (isset($notice)): ?><p role="alert"><?= h($notice) ?></p><?php endif ?>
<form method="post" class="reservation-map"><?= token_field() ?>
<input type="hidden" name="date" value="<?= h($date) ?>"><input type="hidden" name="hour" value="<?= $hour ?>"><input type="hidden" name="party" value="<?= $party ?>">
<div class="plan-scroll" tabindex="0" aria-label="Café map, scroll horizontally on small screens"><div class="cafe-room" role="group" aria-label="Café floor plan">

<div class="room-tables">
<?php $available = 0; foreach ($tables as $t):
    $reason = $t['booking'] ? 'Booked' : ($t['seats'] < $party ? 'Too small' : '');
    if (!$reason) $available++;
?>
<label class="room-table">
<input type="radio" required name="table_id" value="<?= (int)$t['id'] ?>" <?= $reason ? 'disabled' : '' ?>>
<span class="tabletop"><strong><?= h($t['label']) ?></strong><small><?= (int)$t['seats'] ?> seats</small><em><?= $reason ?: 'Available' ?></em></span>
</label>
<?php endforeach ?>
</div><div class="room-entry" aria-hidden="true">Entrance</div></div></div>
<?php if ($available): ?><button class="button">Confirm table reservation</button><?php else: ?><p>No tables available. Try another hour or date.</p><?php endif ?>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
