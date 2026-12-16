<?php
require __DIR__ . '/../includes/app.php';
$error = '';
$demoAccounts = [
    'amina' => ['name' => 'Amina · Customer', 'email' => 'amina.demo@coffeecorner.test'],
    'bek' => ['name' => 'Beknazar · Customer', 'email' => 'bek.demo@coffeecorner.test'],
    'staff' => ['name' => 'Barista · Staff', 'email' => 'staff.demo@coffeecorner.test'],
];
if (getenv('COFFEE_DISABLE_DEMO_STAFF') === '1') unset($demoAccounts['staff']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_post();
    $email = field('email');
    $password = $_POST['password'] ?? null;
    $user = filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($email) <= 254
        ? run_query('SELECT id,role,password_hash FROM users WHERE email=?', [$email])->fetch()
        : null;
    if (getenv('COFFEE_DISABLE_DEMO_STAFF') === '1' && strcasecmp($email, 'staff.demo@coffeecorner.test') === 0) {
        $user = null;
    }
    if ($user && is_string($password) && strlen($password) <= 72 && !str_contains($password, "\0")
        && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION = ['uid'=>(int)$user['id'], 'role'=>$user['role'], 'csrf'=>bin2hex(random_bytes(32))];
        go($user['role'] === 'staff' ? 'staff.php' : 'activity.php');
    }
    $error = 'Email or password is incorrect.';
}
require __DIR__ . '/../includes/header.php';
?>
<section class="account-panel" aria-labelledby="account-heading">
<h1 id="account-heading">Sign in</h1><?php if ($error): ?><p role="alert"><?= h($error) ?></p><?php endif ?>
<form method="post"><?= token_field() ?>
<div class="demo-email-field"><label>Email<input id="login-email" name="email" type="email" maxlength="254" required autocomplete="email" role="combobox" aria-autocomplete="list" aria-controls="demo-email-suggestions" aria-expanded="false" value="<?= h(field('email')) ?>"></label>
<div id="demo-email-suggestions" class="demo-email-suggestions" role="listbox" aria-label="Demo email suggestions" hidden>
<?php foreach ($demoAccounts as $account): ?><button type="button" role="option" data-demo-email="<?= h($account['email']) ?>"><span><?= h($account['email']) ?></span><small><?= h($account['name']) ?></small></button><?php endforeach ?>
</div></div>
<label>Password<input id="login-password" name="password" type="password" maxlength="72" required autocomplete="current-password"></label>
<button class="button">Sign in</button></form><p>New here? <a href="register.php">Create an account</a></p>
</section>
<script src="demo-login.js" defer></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
