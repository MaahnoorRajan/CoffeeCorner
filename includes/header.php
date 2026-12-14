<?php
$page = basename($_SERVER['SCRIPT_NAME'] ?? '');
$isShop = in_array($page, ['drink.php','review.php','activity.php','place-order.php'], true);
$eventsUrl = 'events.php';
$links = ['index.php'=>'Home', 'menu.php'=>'Menu', 'reserve.php'=>'Reserve a table', $eventsUrl=>'Events'];
$titles = $links + [
    'activity.php' => 'My activity',
    'drink.php' => 'Customize drink',
    'login.php' => 'Sign in',
    'logout.php' => 'Sign out',
    'manage-events.php' => 'Manage café events',
    'manage-menu.php' => 'Manage menu',
    'place-order.php' => 'Place order',
    'register.php' => 'Create an account',
    'review.php' => 'Review your drink',
    'staff.php' => 'Staff desk',
];
if (isset($_SESSION['uid'])) {
    $links['activity.php'] = 'My activity';
    if ($_SESSION['role'] === 'staff') $links['staff.php'] = 'Staff desk';
}
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Coffee Corner in Naryn, Kyrgyzstan — browse handcrafted coffee and tea, customize drinks for pickup, reserve a table, and join café events.">
<meta name="theme-color" content="#f1e5d4">
<link rel="icon" type="image/jpeg" href="images/espresso.jpg">
<title><?= isset($titles[$page]) ? h($titles[$page]) . ' | ' : '' ?>Coffee Corner</title><link rel="stylesheet" href="style.css"></head>
<body class="<?= $isShop ? 'shop' : ($page === 'index.php' ? 'home' : 'interior') ?>">
<a class="skip-link" href="#main-content">Skip to main content</a>
<header><nav aria-label="Main navigation"><a class="brand" href="index.php">Coffee Corner<span>.</span></a>
<button type="button" class="nav-toggle quiet" aria-expanded="false" aria-controls="nav-links" hidden><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></svg><span>Menu</span></button>
<div class="nav-links" id="nav-links">
<?php foreach ($links as $href => $label): ?>
<a href="<?= h($href) ?>" <?= $href === $page ? 'aria-current="page"' : '' ?>><?= h($label) ?></a>
<?php endforeach ?>
<?php if (isset($_SESSION['uid'])): ?><form action="logout.php" method="post"><?= token_field() ?><button class="quiet">Sign out</button></form>
<?php else: ?><a class="quiet" href="login.php" <?= $page === 'login.php' ? 'aria-current="page"' : '' ?>>Sign in</a><?php endif ?>
</div></nav></header><main id="main-content" tabindex="-1">
<?php if (!empty($_SESSION['notice'])): ?><p class="notice" role="status"><?= h($_SESSION['notice']) ?></p><?php unset($_SESSION['notice']); endif ?>
