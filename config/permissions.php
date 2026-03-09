<?php

return [
    /*
    --------------------------------------------------------------------------
    | Permissions Configuration
    --------------------------------------------------------------------------
    |
    | This file defines the complete permission structure for the application.
    | It includes permission assignments based on roles and authorization rules.
    |
    */

    // Permissions groups
    'permissions' => [
        // Orders permissions
        'orders' => [
            'view' => 'orders.view',
            'create' => 'orders.create',
            'update' => 'orders.update',
            'delete' => 'orders.delete',
            'force_delete' => 'orders.force_delete',
            'restore' => 'orders.restore',
            'update_status' => 'orders.update_status',
            'cancel' => 'orders.cancel',
            'refund' => 'orders.refund',
            'export' => 'orders.export',
            'download_invoice' => 'orders.download_invoice',
            'view_timeline' => 'orders.view_timeline',
            'bulk_update_status' => 'orders.bulk_update_status',
            'view_report' => 'orders.view_report',
        ],

        // Order Details permissions
        'order_details' => [
            'view' => 'order_details.view',
            'create' => 'order_details.create',
            'update' => 'order_details.update',
            'delete' => 'order_details.delete',
            'force_delete' => 'order_details.force_delete',
            'restore' => 'order_details.restore',
            'bulk_create' => 'order_details.bulk_create',
            'bulk_update' => 'order_details.bulk_update',
            'bulk_delete' => 'order_details.bulk_delete',
        ],

        // Payments permissions
        'payments' => [
            'view' => 'payments.view',
            'create' => 'payments.create',
            'update' => 'payments.update',
            'delete' => 'payments.delete',
            'process' => 'payments.process',
            'refund' => 'payments.refund',
            'validate' => 'payments.validate',
            'webhook' => 'payments.webhook',
        ],

        // Refunds permissions
        'refunds' => [
            'view' => 'refunds.view',
            'create' => 'refunds.create',
            'update' => 'refunds.update',
            'delete' => 'refunds.delete',
            'process' => 'refunds.process',
            'approve' => 'refunds.approve',
            'reject' => 'refunds.reject',
            'bulk_process' => 'refunds.bulk_process',
            'view_full_requests' => 'refunds.view_full_requests',
            'approve_full' => 'refunds.approve_full',
            'reject_full' => 'refunds.reject_full',
            'view_partial_requests' => 'refunds.view_partial_requests',
            'approve_partial' => 'refunds.approve_partial',
            'reject_partial' => 'refunds.reject_partial',
        ],

        // Order Tracking permissions
        'order_tracking' => [
            'view' => 'order_tracking.view',
            'track_by_number' => 'order_tracking.track_by_number',
            'track_by_user' => 'order_tracking.track_by_user',
            'track_by_store' => 'order_tracking.track_by_store',
            'track_by_phone' => 'order_tracking.track_by_phone',
            'search' => 'order_tracking.search',
            'view_details' => 'order_tracking.view_details',
            'view_timeline' => 'order_tracking.view_timeline',
            'view_locations' => 'order_tracking.view_locations',
            'view_estimated_delivery' => 'order_tracking.view_estimated_delivery',
            'add_event' => 'order_tracking.add_event',
            'update_event' => 'order_tracking.update_event',
            'delete_event' => 'order_tracking.delete_event',
            'view_events' => 'order_tracking.view_events',
            'live_tracking' => 'order_tracking.live_tracking',
            'view_shipping_route' => 'order_tracking.view_shipping_route',
            'update_shipping_location' => 'order_tracking.update_shipping_location',
        ],

        // Shipping Tracking permissions
        'shipping_tracking' => [
            'view' => 'shipping_tracking.view',
            'track_shipment' => 'shipping_tracking.track_shipment',
            'live_tracking' => 'shipping_tracking.live_tracking',
            'update_location' => 'shipping_tracking.update_location',
            'view_route' => 'shipping_tracking.view_route',
            'view_history' => 'shipping_tracking.view_history',
            'view_status' => 'shipping_tracking.view_status',
            'estimate_delivery' => 'shipping_tracking.estimate_delivery',
            'view_delays' => 'shipping_tracking.view_delays',
            'add_event' => 'shipping_tracking.add_event',
            'update_status' => 'shipping_tracking.update_status',
        ],

        // Invoices permissions
        'invoices' => [
            'view' => 'invoices.view',
            'create' => 'invoices.create',
            'update' => 'invoices.update',
            'delete' => 'invoices.delete',
            'download' => 'invoices.download',
            'send_email' => 'invoices.send_email',
        ],

        // Addresses permissions
        'addresses' => [
            'view' => 'addresses.view',
            'create' => 'addresses.create',
            'update' => 'addresses.update',
            'delete' => 'addresses.delete',
            'shipping' => 'addresses.shipping',
            'billing' => 'addresses.billing',
        ],
    ],

    // Role definitions
    'roles' => [
        'admin' => [
            'name' => 'admin',
            'description' => 'Full system access',
            'permissions' => '*', // All permissions
        ],

        'store_owner' => [
            'name' => 'store_owner',
            'description' => 'Store owner with full access to their store orders',
            'permissions' => [
                // Orders permissions
                'orders.view', 'orders.create', 'orders.update', 'orders.delete', 'orders.restore',
                'orders.update_status', 'orders.cancel', 'orders.refund', 'orders.export',
                'orders.download_invoice', 'orders.view_timeline', 'orders.view_report',

                // Order Details permissions
                'order_details.view', 'order_details.create', 'order_details.update', 'order_details.delete',
                'order_details.restore', 'order_details.bulk_create', 'order_details.bulk_update',
                'order_details.bulk_delete',

                // Payments permissions
                'payments.view', 'payments.process', 'payments.validate',

                // Refunds permissions
                'refunds.view', 'refunds.create', 'refunds.process', 'refunds.approve', 'refunds.reject',
                'refunds.view_full_requests', 'refunds.approve_full', 'refunds.reject_full',
                'refunds.view_partial_requests', 'refunds.approve_partial', 'refunds.reject_partial',

                // Order Tracking permissions
                'order_tracking.view', 'order_tracking.track_by_store', 'order_tracking.search',
                'order_tracking.view_details', 'order_tracking.view_timeline', 'order_tracking.view_locations',
                'order_tracking.view_estimated_delivery', 'order_tracking.add_event', 'order_tracking.update_event',
                'order_tracking.delete_event', 'order_tracking.view_events', 'order_tracking.live_tracking',
                'order_tracking.view_shipping_route', 'order_tracking.update_shipping_location',

                // Shipping Tracking permissions
                'shipping_tracking.view', 'shipping_tracking.track_shipment', 'shipping_tracking.live_tracking',
                'shipping_tracking.update_location', 'shipping_tracking.view_route', 'shipping_tracking.view_history',
                'shipping_tracking.view_status', 'shipping_tracking.estimate_delivery', 'shipping_tracking.view_delays',
                'shipping_tracking.add_event', 'shipping_tracking.update_status',

                // Invoices permissions
                'invoices.view', 'invoices.create', 'invoices.download', 'invoices.send_email',

                // Addresses permissions
                'addresses.view', 'addresses.create', 'addresses.update', 'addresses.delete',
                'addresses.shipping', 'addresses.billing',
            ],
        ],

        'authenticated_user' => [
            'name' => 'authenticated_user',
            'description' => 'Basic authenticated user',
            'permissions' => [
                // Basic Orders permissions
                'orders.view', 'orders.create', 'orders.update', 'orders.cancel',
                'orders.download_invoice', 'orders.view_timeline',

                // Basic Order Details permissions
                'order_details.view', 'order_details.create', 'order_details.update',

                // Basic Payments permissions
                'payments.view', 'payments.process',

                // Refunds permissions
                'refunds.view', 'refunds.create',

                // Order Tracking permissions
                'order_tracking.view', 'order_tracking.track_by_user', 'order_tracking.track_by_phone',
                'order_tracking.view_details', 'order_tracking.view_timeline', 'order_tracking.view_locations',
                'order_tracking.view_estimated_delivery', 'order_tracking.view_events',
                'order_tracking.live_tracking', 'order_tracking.view_shipping_route',

                // Shipping Tracking permissions
                'shipping_tracking.view', 'shipping_tracking.track_shipment', 'shipping_tracking.live_tracking',
                'shipping_tracking.view_route', 'shipping_tracking.view_history', 'shipping_tracking.view_status',
                'shipping_tracking.estimate_delivery',

                // Invoices permissions
                'invoices.view', 'invoices.download',

                // Addresses permissions
                'addresses.view', 'addresses.create', 'addresses.update', 'addresses.delete',
            ],
        ],
    ],

    // Admin-only permissions (require explicit admin role)
    'admin_only' => [
        'orders.force_delete',
        'orders.bulk_update_status',
        'order_details.force_delete',
        'payments.delete',
        'payments.webhook',
        'refunds.delete',
        'refunds.bulk_process',
        'order_tracking.delete_event',
        'shipping_tracking.add_event',
        'shipping_tracking.update_status',
        'invoices.delete',
    ],

    // Owner permissions (can be granted to resource owners)
    'owner_permissions' => [
        'orders' => ['orders.view', 'orders.update', 'orders.delete', 'orders.restore', 'orders.update_status', 'orders.cancel', 'orders.refund'],
        'order_details' => ['order_details.view', 'order_details.create', 'order_details.update', 'order_details.delete', 'order_details.restore'],
        'payments' => ['payments.view', 'payments.process', 'payments.validate'],
        'refunds' => ['refunds.view', 'refunds.create', 'refunds.process', 'refunds.approve', 'refunds.reject'],
        'order_tracking' => ['order_tracking.view', 'order_tracking.view_details', 'order_tracking.add_event', 'order_tracking.update_event'],
        'shipping_tracking' => ['shipping_tracking.view', 'shipping_tracking.update_location', 'shipping_tracking.add_event'],
        'invoices' => ['invoices.view', 'invoices.create', 'invoices.download', 'invoices.send_email'],
        'addresses' => ['addresses.view', 'addresses.create', 'addresses.update', 'addresses.delete'],
    ],
];
