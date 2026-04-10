<?php

declare(strict_types=1);

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';
$isDebug = filter_var(getenv('YII_DEBUG') ?: '0', FILTER_VALIDATE_BOOL);

$config = [
    'id' => 'shortener-web',
    'name' => $params['appName'],
    'basePath' => dirname(__DIR__),
    'language' => 'ru-RU',
    'sourceLanguage' => 'ru-RU',
    'timeZone' => getenv('APP_TIMEZONE') ?: 'Europe/Samara',
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
            'cookieValidationKey' => getenv('APP_COOKIE_VALIDATION_KEY') ?: 'replace-this-key-before-production',
            'parsers' => [
                'application/json' => yii\web\JsonParser::class,
            ],
        ],
        'cache' => [
            'class' => yii\caching\FileCache::class,
        ],
        'db' => $db,
        'formatter' => [
            'class' => yii\i18n\Formatter::class,
            'locale' => 'ru-RU',
            'defaultTimeZone' => 'UTC',
            'timeZone' => getenv('APP_TIMEZONE') ?: 'Europe/Samara',
            'datetimeFormat' => 'php:d.m.Y H:i',
            'nullDisplay' => '—',
        ],
        'urlManager' => [
            'class' => yii\web\UrlManager::class,
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                '' => 'site/index',
                'api/shorten' => 'site/shorten',
                'stats/<code:[A-Za-z0-9]{6,12}>' => 'short-url/stats',
                '<code:[A-Za-z0-9]{6,12}>' => 'short-url/redirect',
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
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

if ($isDebug) {
    $config['bootstrap'][] = 'debug';
    $config['bootstrap'][] = 'gii';
    $config['modules']['debug'] = [
        'class' => yii\debug\Module::class,
    ];
    $config['modules']['gii'] = [
        'class' => yii\gii\Module::class,
    ];
}

return $config;
