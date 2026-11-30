<?php
function drink_photo(string $name): ?string {
    return match (strtolower(trim($name))) {
        'cappuccino' => 'images/cappuccino.jpg',
        'latte' => 'images/latte.jpg',
        'masala chai' => 'images/masala-chai.jpg',
        default => null,
    };
}
