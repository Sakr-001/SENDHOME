<?php
// Points .env at the XAMPP MySQL database. Run from the project folder.
$env = file_get_contents('.env');
$values = [
    'DB_CONNECTION' => 'mysql', 'DB_HOST' => '127.0.0.1', 'DB_PORT' => '3306',
    'DB_DATABASE' => 'remittance_demo', 'DB_USERNAME' => 'root', 'DB_PASSWORD' => '',
];
foreach ($values as $key => $value) {
    $pattern = '/^[# \t]*'.$key.'=[^\r\n]*/m';
    $line = "$key=$value";
    $env = preg_match($pattern, $env) ? preg_replace($pattern, $line, $env, 1) : rtrim($env)."\n$line\n";
}
file_put_contents('.env', $env);
echo ".env updated\n";
