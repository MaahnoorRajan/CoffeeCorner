<?php
require __DIR__ . '/../includes/app.php';
$error = '';
$demoAccounts = [
    'amina' => ['name' => 'Amina · Customer', 'email' => 'amina.demo@coffeecorner.test'],
    'bek' => ['name' => 'Beknazar · Customer', 'email' => 'bek.demo@coffeecorner.test'],
    'staff' => ['name' => 'Barista · Staff', 'email' => 'staff.demo@coffeecorner.test'],
];
$selectedDemo = $_GET['demo'] ?? '';
$suggestedEmail = is_string($selectedDemo) && isset($demoAccounts[$selectedDemo])
    ? $demoAccounts[$selectedDemo]['email'] : '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_post();
    $email = field('email');
    $password = $_POST['password'] ?? null;
    $user = filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($email) <= 254
        ? run_query('SELECT id,role,password_hash FROM users WHERE email=?', [$email])->fetch()
        : null;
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
<form method="post"><?= token_field() ?><label>Email<input name="email" type="email" maxlength="254" required autocomplete="email" list="demo-email-list" value="<?= h(field('email') ?: $suggestedEmail) ?>"></label>
<datalist id="demo-email-list"><?php foreach ($demoAccounts as $account): ?><option value="<?= h($account['email']) ?>"><?= h($account['name']) ?></option><?php endforeach ?></datalist>
<div class="demo-login" aria-label="Demo accounts"><strong>Try a demo account</strong>
<div class="demo-login-options"><?php foreach ($demoAccounts as $key => $account): ?>
<a class="demo-login-option" href="login.php?demo=<?= h($key) ?>" <?= $selectedDemo === $key ? 'aria-current="true"' : '' ?>><span><?= h($account['name']) ?></span><small><?= h($account['email']) ?></small></a>
<?php endforeach ?></div><p>Demo password: <code>demo@123</code></p></div>
<label>Password<input name="password" type="password" required autocomplete="current-password"></label>
<button>Sign in</button></form><p>New here? <a href="register.php">Create an account</a></p>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
