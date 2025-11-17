<?php declare(strict_types=1);

use Monolog\Logger;

use function DI\env;

return [
    'settings' => [
        'displayErrorDetails' => true, // Should be set to false in production
        'whoopsEditor' => env('WHOOPS_EDITOR', null),
        'default_timezone' => 'Europe/Stockholm',

        'logger' => [
            'name' => 'slim-app',
            'path' => isset($_SERVER['docker']) ? 'php://stdout' : __DIR__ . '/../logs/app.log',
            'level' => Logger::DEBUG,
        ],

        'doctrine' => [
            'proxy_dir' => dirname(__DIR__) . '/var/doctrine_proxy',
            'metadata_dirs' => __DIR__ . '/../src/',
            'cache_dir' => dirname(__DIR__) . '/var/doctrine',
        ],
    ],
];
