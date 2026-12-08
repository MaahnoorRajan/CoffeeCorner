<?php
// Local sample accounts. Run: php database/seed-customers.php
// Names and example.test addresses are fictional. Credentials print once.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__.'/../includes/app.php';
$input = fopen(__DIR__.'/demo-customers.csv', 'r');
if (!$input) throw new RuntimeException('Customer fixture missing.');
fgetcsv($input, 0, ',', '"', '');
$created = [];
db()->beginTransaction();
try {
    while (($row = fgetcsv($input, 0, ',', '"', '')) !== false) {
        if (count($row) !== 2 || !filter_var($row[1], FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Invalid customer fixture.');
        }
        [$name, $email] = $row;
        if (run_query('SELECT id FROM users WHERE email=?', [$email])->fetchColumn()) continue;
        $password = bin2hex(random_bytes(12));
        run_query("INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,'customer')",
            [$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
        $created[] = [$name, $email, $password];
    }
    db()->commit();
} catch (Throwable $error) {
    db()->rollBack();
    throw $error;
}
fclose($input);
foreach ($created as [$name, $email, $password]) {
    echo "$name | $email | $password
";
}
echo count($created)." sample customers created. Existing accounts skipped.
";
