<?php

$nav = [
    [
        'category' => 'MENU',
        'items' => [
            [
                'name' => 'Dashboard',
                'href' => '/dashboard',
                'icon' => 'dashboard',
                'activeKey' => 'dashboard',
            ],
            [
                'name' => 'Analytics',
                'href' => '/analytics',
                'icon' => 'analytic',
                'activeKey' => 'analytics',
            ],
            [
                'name' => 'Panel Listrik',
                'href' => '/panel-listrik',
                'icon' => 'solar:lightning-bold-duotone',
                'activeKey' => 'panel-listrik',
            ],
        ],
    ],

    [
        'category' => 'MANAGEMENT',
        'items' => [
            [
                'name' => 'Master Data',
                'icon' => 'ph:stack-fill',
                'activeKey' => 'master-data',
                'groupItem' => [
                    [
                        'name' => 'Users',
                        'href' => '/management/users',
                        'icon' => 'users',
                        'activeKey' => 'users',
                    ],
                    [
                        'name' => 'Roles',
                        'href' => '/management/roles',
                        'icon' => 'shield-check',
                        'activeKey' => 'roles',
                    ],
                ],
            ],
            [
                'name' => 'Settings',
                'href' => '/management/settings',
                'icon' => 'settings',
                'activeKey' => 'settings',
            ],
        ],
    ],

    [
        'category' => 'REPORTS',
        'items' => [
            [
                'name' => 'Sales Report',
                'href' => '/reports/sales',
                'icon' => 'chart-bar',
                'activeKey' => 'sales-report',
            ],
            [
                'name' => 'User Activity',
                'href' => '/reports/user-activity',
                'icon' => 'activity',
                'activeKey' => 'user-activity',
            ],
        ],
    ],
];

return $nav;
