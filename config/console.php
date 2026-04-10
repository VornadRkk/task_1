<?php

declare(strict_types=1);

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';
$isDebug = filter_var(getenv('YII_DEBUG') ?: '0', FILTER_VALIDATE_BOOL);

return [
    'id' => 'shortener-console',
    'name' => $params['appName'],
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'app\commands',
    'timeZone' => getenv('APP_TIMEZONE') ?: 'Europe/Samara',
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset',
    ],
    'components' => [
        'db' => $db,
        'log' => [
            'traceLevel' => $isDebug ? 3 : 0,
            'targets' => [
                [
                    'class' => yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
    ],
    'params' => $params,
];
