<?php
require __DIR__.'/../includes/app.php';
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (isset($_GET['id']) && (!$id || $id < 1)) fail(404,'Event unavailable.');
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($post) {
    verify_post();
    $name = field('name');
    $email = strtolower(field('email'));
    if (!$id || $name === '' || strlen($name)>80 || strlen($email)>254 || !filter_var($email,FILTER_VALIDATE_EMAIL)) {
        fail(422,'Enter your name and a valid email address.');
    }
    db()->beginTransaction();
    $event = run_query('SELECT capacity FROM events_event WHERE id=? AND published=1 AND starts_at>UTC_TIMESTAMP() FOR UPDATE',[$id])->fetch();
    if (!$event) { db()->rollBack(); fail(404,'Event unavailable.'); }
    $count = run_query('SELECT COUNT(*) FROM events_rsvp WHERE event_id=?',[$id])->fetchColumn();
    $duplicate = run_query('SELECT id FROM events_rsvp WHERE event_id=? AND email=?',[$id,$email])->fetchColumn();
    if ($duplicate || $count >= $event['capacity']) {
        db()->rollBack();
        fail(409,$duplicate ? 'This email already has a place at this event.' : 'This event is full.');
    }
    run_query('INSERT INTO events_rsvp (name,email,event_id,created_at) VALUES (?,?,?,UTC_TIMESTAMP())',[$name,$email,$id]);
    db()->commit();
    go('events.php?id='.$id,'Your place is reserved.');
}
$sql = 'SELECT e.*,capacity-(SELECT COUNT(*) FROM events_rsvp r WHERE r.event_id=e.id) AS remaining FROM events_event e WHERE published=1 AND starts_at>UTC_TIMESTAMP()';
$events = run_query($sql.($id ? ' AND e.id=?' : '').' ORDER BY starts_at,id',$id ? [$id] : [])->fetchAll();
if ($id && !$events) fail(404,'Event unavailable.');
require __DIR__.'/../includes/header.php';
?>
<h1><?= $id ? h($events[0]['title']) : 'Café events' ?></h1>
<?php if (!$events): ?><p>No upcoming events. Check back for the next workshop.</p><?php endif ?>
<?php foreach ($events as $event): ?>
<article><?php if (!$id): ?><h2><a href="events.php?id=<?= (int)$event['id'] ?>"><?= h($event['title']) ?></a></h2><?php endif ?>
<p><time datetime="<?= h(date('c', strtotime($event['starts_at'].' UTC'))) ?>"><?= h(date('D, j M Y · H:i', strtotime($event['starts_at'].' UTC'))) ?> (Naryn)</time> · <?= (int)$event['remaining'] ?> <?= (int)$event['remaining'] === 1 ? 'seat' : 'seats' ?> available</p>
<p><?= nl2br(h($event['description'])) ?></p>
<?php if ($id && $event['remaining']>0): ?>
<form method="post"><?= token_field() ?><label>Name<input name="name" maxlength="80" required autocomplete="name"></label>
<label>Email<input name="email" type="email" maxlength="254" required autocomplete="email"></label><button class="button">Reserve a seat</button></form>
<?php endif ?></article><?php endforeach ?>
<?php require __DIR__.'/../includes/footer.php'; ?>
