<?php
declare(strict_types=1);

function db(): PDO|CloudDb {
    static $db;
    if (!$db) {
        $config = require __DIR__ . '/../config/database.example.php';
        $local = __DIR__ . '/../config/database.local.php';
        if (is_file($local)) {
            $config = array_replace($config, require $local);
        } elseif (getenv('COFFEE_CLOUD_DB_PASSWORD')) {
            $config = require __DIR__ . '/../config/database.cloud.example.php';
        }
        if (isset($config['cloud'])) {
            require_once __DIR__ . '/cloud-db.php';
            $db = new CloudDb($config['cloud']);
        } else {
            $db = new PDO($config['dsn'], $config['user'], $config['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }
    }
    return $db;
}

function h(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function fail(int $code, string $message): never {
    http_response_code($code);
    require __DIR__ . '/header.php';
    echo '<h1>Request could not be completed</h1><p>' . h($message) . '</p>';
    require __DIR__ . '/footer.php';
    exit;
}

set_exception_handler(function (Throwable $error): void {
    error_log($error->getMessage());
    fail(500, 'The café service is unavailable. Please try again later.');
});

function drink(mixed $id): array {
    if (!is_string($id) || !ctype_digit($id) || (int)$id < 1) {
        fail(400, 'Choose an item from the menu.');
    }
    $query = db()->prepare('SELECT * FROM menu_items WHERE id = ? AND available = 1');
    $query->execute([$id]);
    $item = $query->fetch();
    if (!$item) {
        fail(404, 'This drink is unavailable.');
    }
    return $item;
}

const OPTIONS = [
    'size' => ['small' => 0, 'medium' => 20, 'large' => 40],
    'milk' => ['regular' => 0, 'oat' => 25, 'almond' => 25],
    'syrup' => ['none' => 0, 'vanilla' => 10, 'caramel' => 10],
];

const PREPARATION = [
    'temperature' => ['hot' => 0, 'iced' => 0],
    'sugar' => ['no added sugar' => 0, '1 teaspoon' => 0, '2 teaspoons' => 0],
    'espresso' => ['no extra shot' => 0, 'one extra shot' => 35, 'two extra shots' => 70],
    'topping' => ['no topping' => 0, 'whipped cream' => 25, 'cinnamon' => 5, 'chocolate drizzle' => 15],
];

const SIZE_TOKENS = ['small'=>10, 'medium'=>20, 'large'=>25];
const REWARD_BLOCK = 50;

function loyalty_balance(int $uid): int {
    return (int)run_query("SELECT COALESCE(SUM(
        CASE WHEN status='collected' THEN reward_tokens ELSE 0 END
    ) - SUM(spent_tokens),0) FROM orders WHERE user_id=? AND status <> 'cancelled'", [$uid])->fetchColumn();
}

function pickup_slots(): array {
    $now = new DateTimeImmutable();
    $slots = [];
    foreach (['today', 'tomorrow'] as $day) {
        $first = new DateTimeImmutable("$day 09:00");
        $last = $first->setTime(17, 0);
        for ($slot = $first; $slot <= $last; $slot = $slot->modify('+30 minutes')) {
            if ($slot > $now) {
                $slots[$slot->format('Y-m-d H:i:s')] = $slot->format('D, j M · H:i');
            }
        }
    }
    return $slots;
}

function quote(int $basePrice, array $input): array {
    $unit = $basePrice;
    $preparation = [];
    foreach (OPTIONS + PREPARATION as $field => $prices) {
        $choice = $input[$field] ?? (isset(PREPARATION[$field]) ? array_key_first($prices) : null);
        if (!is_string($choice) || !array_key_exists($choice, $prices)) {
            throw new InvalidArgumentException("Choose a valid $field.");
        }
        if (isset(PREPARATION[$field])) $preparation[$field] = $choice;
        $unit += $prices[$choice];
    }
    $quantity = filter_var($input['quantity'] ?? null, FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 5]]);
    if ($quantity === false) {
        throw new InvalidArgumentException('Quantity must be a whole number from 1 to 5.');
    }
    return ['choices' => $preparation, 'unit' => $unit, 'quantity' => $quantity, 'total' => $unit * $quantity];
}

require_once __DIR__ . '/session.php';
