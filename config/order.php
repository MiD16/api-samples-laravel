<?php

// Order Service Configuration
return [
    'order' => [
        'auto_confirm' => false,
        'auto_invoice' => true,
        'cancel_timeout' => 24, // hours
        'max_items_per_order' => 50,
    ],
    'payment_integration' => [
        'payment_service_url' => env('PAYMENT_SERVICE_URL'),
        'payment_service_timeout' => 30, // seconds
        'webhook_secret' => env('PAYMENT_WEBHOOK_SECRET'),
        'auto_sync_status' => true,
        'sync_interval' => 300, // seconds
    ],
    'invoice' => [
        'auto_generate' => false, // handled by payment service
        'auto_send' => false,
        'template' => 'default',
        'include_tax' => true,
    ],
    'tracking' => [
        'enable_live_tracking' => true,
        'update_interval' => 30, // seconds
        'max_location_history' => 1000,
        'auto_estimate_delivery' => true,
        'notification_events' => [
            'status_changed',
            'location_updated',
            'delivery_attempted',
            'exception_occurred'
        ],
        'supported_carriers' => [
            'aramex',
            'dhl',
            'fedex',
            'local_courier'
        ],
        'delivery_estimation' => [
            'base_time' => 24, // hours
            'distance_factor' => 0.1, // hours per km
            'traffic_factor' => 1.5,
            'weather_factor' => 1.2
        ]
    ],
    'shipping' => [
        'default_cost' => 0,
        'free_shipping_threshold' => 100,
        'calculate_tax' => true,
        'tracking_url_template' => 'https://track.example.com/{tracking_number}',
        'auto_generate_labels' => true,
        'supported_methods' => [
            'standard',
            'express',
            'overnight',
            'pickup'
        ]
    ],
    'notifications' => [
        'tracking_updates' => true,
        'delivery_notifications' => true,
        'delay_alerts' => true,
        'exception_alerts' => true,
        'channels' => [
            'email',
            'sms',
            'push',
            'webhook'
        ]
    ]
];
