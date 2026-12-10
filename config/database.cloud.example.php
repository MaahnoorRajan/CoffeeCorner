<?php
// Copy to database.local.php. Set COFFEE_CLOUD_DB_PASSWORD in your shell before starting PHP.
return ['cloud' => [
    'host' => 'coffee-corner-uca-95k3jc.db.enzonic.com',
    'port' => 3306,
    'database' => 'main',
    // The host label is required by clients that do not send a TLS server name.
    'user' => 'u_bmzuaoiuh0.coffee-corner-uca-95k3jc',
    'password' => getenv('COFFEE_CLOUD_DB_PASSWORD') ?: '',
]];
