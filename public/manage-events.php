<?php
require __DIR__.'/../includes/app.php';
member(true);
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_post();
    $id=field('id');
    $title=field('title');
    $start=DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',field('start'));
    $capacity=filter_var(field('capacity'),FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>65535]]);
    if ($title==='' || strlen($title)>120 || !$capacity || !$start || $start->format('Y-m-d\TH:i')!==field('start') || field('description')==='') fail(422,'Check the event details.');
    $values=[$title,field('description'),$start->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s'),$capacity,isset($_POST['published'])?1:0];
    if ($id==='') {
        run_query('INSERT INTO events_event(title,description,starts_at,capacity,published) VALUES(?,?,?,?,?)',$values);
        $id=db()->lastInsertId();
    } else {
        db()->beginTransaction();
        if (!run_query('SELECT id FROM events_event WHERE id=? FOR UPDATE',[$id])->fetchColumn()) {db()->rollBack();fail(404,'Event unavailable.');}
        if (run_query('SELECT COUNT(*) FROM events_rsvp WHERE event_id=?',[$id])->fetchColumn()>$capacity) {db()->rollBack();fail(409,'Capacity must cover all existing reservations.');}
        run_query('UPDATE events_event SET title=?,description=?,starts_at=?,capacity=?,published=? WHERE id=?',[...$values,$id]);
        db()->commit();
    }
    go('manage-events.php?id='.$id,'Event saved.');
}
$id=$_GET['id'] ?? '';
$event=$id!=='' && is_string($id) ? run_query('SELECT * FROM events_event WHERE id=?',[$id])->fetch() : null;
if ($id!=='' && !$event) fail(404,'Event unavailable.');
require __DIR__.'/../includes/header.php';
?>
<h1>Manage café events</h1>
<p><a href="manage-events.php">New event</a></p>
<form method="post"><?= token_field() ?><input type="hidden" name="id" value="<?= h((string)$id) ?>">
<label>Title<input required maxlength="120" name="title" value="<?= h($event['title'] ?? '') ?>"></label>
<label>Description<textarea required name="description"><?= h($event['description'] ?? '') ?></textarea></label>
<label>Starts in Naryn<input required type="datetime-local" name="start" value="<?= $event ? date('Y-m-d\TH:i',strtotime($event['starts_at'].' UTC')) : '' ?>"></label>
<label>Capacity<input required name="capacity" type="number" min="1" max="65535" value="<?= (int)($event['capacity'] ?? 12) ?>"></label>
<label><input type="checkbox" name="published" <?= !empty($event['published'])?'checked':'' ?>> Published</label><button>Save event</button></form>
<?php if ($event): ?><h2>Guest list</h2>
<?php $guests=run_query('SELECT name,email FROM events_rsvp WHERE event_id=? ORDER BY created_at,id',[$id])->fetchAll(); ?>
<?php if (!$guests): ?><p>No signups yet.</p><?php endif ?>
<ul class="clean-list"><?php foreach ($guests as $guest): ?><li><?= h($guest['name']) ?> · <?= h($guest['email']) ?></li><?php endforeach ?></ul><?php endif ?>
<h2>All events</h2><ul class="clean-list"><?php foreach (run_query('SELECT id,title,published FROM events_event ORDER BY starts_at DESC') as $row): ?>
<li><a href="?id=<?= (int)$row['id'] ?>"><?= h($row['title']) ?></a> · <?= $row['published']?'Published':'Draft' ?></li><?php endforeach ?></ul>
<?php require __DIR__.'/../includes/footer.php'; ?>
