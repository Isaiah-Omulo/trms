<?php

return [
    'users' => [
        'itemTitle' => 'User',
        'collectionTitle' => 'Users',
        'inputs' => [
            'name' => [
                'label' => 'Name',
                'placeholder' => 'Name',
            ],
            'email' => [
                'label' => 'Email',
                'placeholder' => 'Email',
            ],
            'google_id' => [
                'label' => 'Google id',
                'placeholder' => 'Google id',
            ],
            'logged_in_at' => [
                'label' => 'Logged in at',
                'placeholder' => 'Logged in at',
            ],
            'logged_out_at' => [
                'label' => 'Logged out at',
                'placeholder' => 'Logged out at',
            ],
            'password' => [
                'label' => 'Password',
                'placeholder' => 'Password',
            ],
        ],
    ],
    'requests' => [
        'itemTitle' => 'Request',
        'collectionTitle' => 'Requests',
        'inputs' => [
            'user_id' => [
                'label' => 'User id',
                'placeholder' => 'User id',
            ],
            'request_code' => [
                'label' => 'Request code',
                'placeholder' => 'Request code',
            ],
            'title' => [
                'label' => 'Title',
                'placeholder' => 'Title',
            ],
            'description' => [
                'label' => 'Description',
                'placeholder' => 'Description',
            ],
            'venue' => [
                'label' => 'Venue',
                'placeholder' => 'Venue',
            ],
            'event_date' => [
                'label' => 'Event date',
                'placeholder' => 'Event date',
            ],
            'event_time' => [
                'label' => 'Event time',
                'placeholder' => 'Event time',
            ],
            'status' => [
                'label' => 'Status',
                'placeholder' => 'Status',
            ],
            'approved_by' => [
                'label' => 'Approved by',
                'placeholder' => 'Approved by',
            ],
            'supervised_by' => [
                'label' => 'Supervised by',
                'placeholder' => 'Supervised by',
            ],
            'schedule_date' => [
                'label' => 'Schedule date',
                'placeholder' => 'Schedule date',
            ],
            'remarks' => [
                'label' => 'Remarks',
                'placeholder' => 'Remarks',
            ],
        ],
    ],
    'requestItems' => [
        'itemTitle' => 'Request Item',
        'collectionTitle' => 'Request Items',
        'inputs' => [
            'item_name' => [
                'label' => 'Item name',
                'placeholder' => 'Item name',
            ],
            'quantity' => [
                'label' => 'Quantity',
                'placeholder' => 'Quantity',
            ],
            'remarks' => [
                'label' => 'Remarks',
                'placeholder' => 'Remarks',
            ],
            'status' => [
                'label' => 'Status',
                'placeholder' => 'Status',
            ],
            'request_id' => [
                'label' => 'Request id',
                'placeholder' => 'Request id',
            ],
        ],
    ],
    'requestStatusLogs' => [
        'itemTitle' => 'Request Status Log',
        'collectionTitle' => 'Request Status Logs',
        'inputs' => [
            'changed_by' => [
                'label' => 'Changed by',
                'placeholder' => 'Changed by',
            ],
            'old_status' => [
                'label' => 'Old status',
                'placeholder' => 'Old status',
            ],
            'new_status' => [
                'label' => 'New status',
                'placeholder' => 'New status',
            ],
            'remarks' => [
                'label' => 'Remarks',
                'placeholder' => 'Remarks',
            ],
            'request_id' => [
                'label' => 'Request id',
                'placeholder' => 'Request id',
            ],
        ],
    ],
];
