<?php

return [
    [
        'label' => 'Dashboard',
        'icon' => 'layout-dashboard',
        'permission' => 'view.dashboard',
        'route' => 'dashboards.index',
        'activeRoute' => 'dashboards.*',
    ],
    [
        'label' => 'Department',
        'icon' => 'building-2',
        'permission' => 'view.departments',
        'route' => 'departments.index',
        'activeRoute' => 'departments.*',
    ],
    [
        'label' => 'Position',
        'icon' => 'briefcase-business',
        'permission' => 'view.positions',
        'route' => 'positions.index',
        'activeRoute' => 'positions.*',
    ],
    [
        'label' => 'User',
        'icon' => 'users',
        'permission' => 'view.users',
        'route' => 'users.index',
        'activeRoute' => 'users.*',
    ],
    [
        'label' => 'Role & Permission',
        'icon' => 'shield-user',
        'permission' => ['view.roles', 'view.permissions'],
        'route' => 'roles.index',
        'activeRoute' => ['roles.*', 'permissions.*'],
        'children' => [
            [
                'label' => 'Role',
                'icon' => 'user-shield',
                'permission' => 'view.roles',
                'route' => 'roles.index',
                'activeRoute' => 'roles.*',
            ],
            [
                'label' => 'Permission',
                'icon' => 'key-round',
                'permission' => 'view.permissions',
                'route' => 'permissions.index',
                'activeRoute' => 'permissions.*',
            ],
        ],
    ],
];
