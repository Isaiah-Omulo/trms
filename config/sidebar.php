<?php

return [
    'menu' => [
        // Dashboard
        [
            'icon'       => 'fa fa-tachometer-alt',
            'title'      => 'Dashboard',
            'route-name' => 'dashboard-v2',
        ],

        // Users
        [
            'icon'       => 'fa fa-user',
            'title'      => 'Users',
            'route-name' => 'user.index',
        ],

        // Requests
        [
            'icon'       => 'fa fa-clipboard-list',
            'title'      => 'Requests',
            'route-name' => 'requests.index',
        ],

       

        // Request Status Logs
        [
            'icon'       => 'fa fa-history',
            'title'      => 'Status Logs',
            'route-name' => 'request-status-logs.index',
        ],

        [
            'icon' => 'fa fa-archive',
            'title' => 'Inventory',
            'sub_menu' => [
                // The menu of requestable things
                [
                    'icon' => 'fa fa-book-open', // Icon for a catalog/menu
                    'title' => 'Service Catalog',
                    'route-name' => 'services.index', // This route is now for ServiceCatalogController
                ],
                // The list of physical items
                [
                    'icon' => 'fa fa-boxes', // The new, clear icon for assets
                    'title' => 'Asset Inventory',
                    'route-name' => 'inventory.index', // The new route for AssetController
                ],
            ]
        ],

        [
            'icon'       => 'fa fa-shield-alt',
            'title'      => 'Permissions',
            'route-name' => 'permissions.index',
        ],


        [
            'icon'       => 'fa fa-undo',
            'title'      => 'Returns',
            'route-name' => 'returns.index',
        ],


        
    ],
];
