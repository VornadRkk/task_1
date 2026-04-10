<?php

declare(strict_types=1);

$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbPort = getenv('DB_PORT') ?: '3306';
$dbName = getenv('DB_NAME') ?: 'shortener';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPassword = getenv('DB_PASSWORD') ?: '';
$dbCharset = getenv('DB_CHARSET') ?: 'utf8mb4';

return [
    'class' => yii\db\Connection::class,
    'dsn' => "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset={$dbCharset}",
    'username' => $dbUser,
    'password' => $dbPassword,
    'charset' => $dbCharset,
];
