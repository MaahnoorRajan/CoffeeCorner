<?php
declare(strict_types=1);
// Run against a local development server with the original sample data.
$base = rtrim($argv[1] ?? 'http://127.0.0.1:8000', '/');
function checkPage(string $path, int $status, string $contains, ?array $form = null): void {
    global $base;
    $http = ['method' => 'GET', 'ignore_errors' => true, 'timeout' => 5];
    if ($form !== null) {
        $http += ['header' => "Content-Type: application/x-www-form-urlencoded\r\n", 'content' => http_build_query($form)];
        $http['method'] = 'POST';
    }
    $body = file_get_contents($base . '/' . $path, false, stream_context_create(['http' => $http]));
    if (!str_contains($http_response_header[0] ?? '', " $status ") || $body === false || !str_contains($body, $contains)) {
        throw new RuntimeException("Failed: $path (expected $status and $contains)");
    }
    echo "PASS $path ($status)\n";
}
checkPage('index.php', 200, 'Browse drinks');
checkPage('menu.php', 200, '<title>Menu | Coffee Corner</title>');
checkPage('events.php', 200, '<title>Events | Coffee Corner</title>');
checkPage('login.php', 200, '<title>Sign in | Coffee Corner</title>');
checkPage('register.php', 200, '<title>Create an account | Coffee Corner</title>');
checkPage('menu.php?q=Latte', 200, 'Latte</a>');
checkPage('menu.php?q=Latte&category=Tea', 200, 'Matcha Latte');
checkPage('menu.php?q=Cappuccino&category=Tea', 200, 'No drinks match');
checkPage('menu.php?q=Mocha', 200, 'No drinks match');
checkPage('menu.php?q='.str_repeat('a', 161), 400, 'Check your search term');
checkPage('menu.php?category=Unavailable', 400, 'Check your search term');
checkPage('events.php?id=0', 404, 'Event unavailable');
checkPage('drink.php', 400, 'Choose an item from the menu');
checkPage('drink.php?id=abc', 400, 'Choose an item from the menu');
checkPage('drink.php?id=1', 200, 'Preview price');
checkPage('drink.php?id=4', 404, 'unavailable');
checkPage('logout.php', 405, 'Submit the form to continue');
checkPage('review.php', 405, 'Use the drink form');
$order = ['id'=>'1', 'quantity'=>'2', 'size'=>'medium', 'milk'=>'oat', 'syrup'=>'vanilla', 'total'=>'1'];
checkPage('review.php', 200, 'Total: 490 KGS', $order);
checkPage('review.php', 422, 'whole number', array_replace($order,['quantity'=>'6']));
checkPage('review.php', 422, 'valid milk', array_replace($order,['milk'=>'unknown']));
checkPage('review.php', 422, 'valid syrup', array_replace($order,['syrup'=>'hazelnut']));
checkPage('review.php', 422, 'valid temperature', array_replace($order,['temperature'=>'lukewarm']));
checkPage('review.php', 200, 'Total: 680 KGS', array_replace($order,[
    'temperature'=>'iced', 'sugar'=>'2 teaspoons', 'espresso'=>'two extra shots', 'topping'=>'cinnamon',
    'size'=>'large', 'quantity'=>'2'
]));
