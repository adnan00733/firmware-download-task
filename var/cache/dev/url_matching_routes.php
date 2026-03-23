<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/admin/software-versions' => [[['_route' => 'admin_software_versions_index', '_controller' => 'App\\Controller\\Admin\\SoftwareVersionController::index'], null, ['GET' => 0], null, false, false, null]],
        '/admin/software-versions/new' => [[['_route' => 'admin_software_versions_new', '_controller' => 'App\\Controller\\Admin\\SoftwareVersionController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/api2/carplay/software/version' => [[['_route' => 'api_software_version', '_controller' => 'App\\Controller\\Api\\SoftwareVersionController'], null, ['POST' => 0], null, false, false, null]],
        '/' => [[['_route' => 'app_home', '_controller' => 'App\\Controller\\DownloadController'], null, ['GET' => 0], null, false, false, null]],
        '/carplay/software-download' => [[['_route' => 'app_software_download', '_controller' => 'App\\Controller\\DownloadController'], null, ['GET' => 0], null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/admin/software\\-versions/([^/]++)/(?'
                    .'|edit(*:49)'
                    .'|delete(*:62)'
                .')'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        49 => [[['_route' => 'admin_software_versions_edit', '_controller' => 'App\\Controller\\Admin\\SoftwareVersionController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        62 => [
            [['_route' => 'admin_software_versions_delete', '_controller' => 'App\\Controller\\Admin\\SoftwareVersionController::delete'], ['id'], ['POST' => 0], null, false, false, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
