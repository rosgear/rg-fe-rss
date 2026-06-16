<?php
/**
 * Этот файл является частью модуля веб-приложения RosGear.
 * 
 * Файл конфигурации установки модуля.
 * 
 * @link https://rosgear.ru/
 * @copyright Copyright (c) 2015 RosGear
 * @license https://rosgear.ru/license/
 */

return [
    'use'         => FRONTEND,
    'id'          => 'rg.fe.rss',
    'name'        => 'Publishing an RSS feed',
    'description' => 'Publishing and updating the RSS feed on the website',
    'namespace'   => 'Rg\Frontend\Rss',
    'path'        => '/rg/rg.fe.rss',
    'route'       => 'feed', // использует BACKEND
    'routes'      => [
        [
            'use'     => FRONTEND,
            'type'    => 'parts',
            'options' => [
                'module' => 'rg.fe.rss',
                'route'  => 'feed',
                'size'   => 2,
                'assign' => ['slug' => 1]
            ]
        ],
        [
            'use'     => BACKEND,
            'type'    => 'crudSegments',
            'options' => [
                'module' => 'rg.fe.rss',
                'route'  => 'feed',
                'prefix' => BACKEND
            ]
        ]
    ],
    'locales'     => ['ru_RU', 'en_GB'],
    'permissions' => ['info'],
    'events'      => [],
    'required'    => [
        ['php', 'version' => '8.2'],
        ['app', 'code' => 'RG CMS']
    ]
];
