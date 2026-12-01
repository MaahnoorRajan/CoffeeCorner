<?php
function drink_photo(string $name): ?string {
    return match (strtolower(trim($name))) {
        'cappuccino' => 'images/cappuccino.jpg',
        'latte' => 'images/latte.jpg',
        'masala chai' => 'images/masala-chai.jpg',
        'americano' => 'images/americano.jpg',
        'flat white' => 'images/flat-white.jpg',
        'espresso' => 'images/espresso.jpg',
        'cortado' => 'images/cortado.jpg',
        'caramel macchiato' => 'images/caramel-macchiato.jpg',
        'matcha latte' => 'images/matcha-latte.jpg',
        'earl grey' => 'images/earl-grey.jpg',
        'mint tea' => 'images/mint-tea.jpg',
        'ginger lemon tea' => 'images/ginger-lemon-tea.jpg',
        default => null,
    };
}
