<?php

return [

    'admin' => [

        [
            'label' => 'Dashboard',
            'icon' => 'mdi-view-dashboard',
            'route' => 'admin.dashboard',
            'active' => 'admin.dashboard',
            'tenant_route' => true,
        ],

        [
            'label' => 'Owner',
            'icon' => 'mdi-account-group',
            'route' => 'admin.owners.index',
            'active' => 'admin.owners.*',
            'tenant_route' => true,
        ],

        [
            'label' => 'Tenants',
            'icon' => 'mdi-domain',
            'route' => 'admin.tenants.index',
            'active' => 'admin.tenants.*',
            'tenant_route' => true,
        ],
        // [
        //     'label' => 'Payment Monitoring',
        //     'icon' => 'mdi-cash-multiple',
        //     'route' => 'admin.payments.index',
        //     'active' => 'admin.payments.*',
        //     'tenant_route' => true,
        // ],
    ],

    'owner' => [

        [
            'label' => 'Dashboard',
            'icon' => 'mdi-view-dashboard',
            'route' => 'owner.dashboard',
            'active' => 'owner.dashboard',
            'tenant_route' => true,
        ],

        [
            'label' => 'Tenants',
            'icon' => 'mdi-domain',
            'route' => 'owner.tenants.index',
            'active' => 'owner.tenants.*',
            'tenant_route' => true
        ],
    ],

    'tenant-owner' => [

        [
            'label' => 'Dashboard',
            'icon' => 'mdi-view-dashboard',
            'route' => 'tenant-owner.dashboard',
            'active' => 'tenant-owner.dashboard',
            'tenant_route' => true
        ],

        [
            'label' => 'Rooms',
            'icon' => 'mdi-door',
            'route' => 'tenant-owner.rooms.index',
            'active' => 'tenant-owner.rooms.*',
            'tenant_route' => true
        ],

        [
            'label' => 'Penghuni',
            'icon' => 'mdi-account-group-outline',
            'route' => 'tenant-owner.residents.index',
            'active' => 'tenant-owner.residents.*',
            'tenant_route' => true
        ],

        [
            'label' => 'Bills',
            'icon' => 'mdi-file-document',
            'route' => 'tenant-owner.bills.index',
            'active' => 'tenant-owner.bills.*',
            'tenant_route' => true
        ],

        [
            'label' => 'Payments',
            'icon' => 'mdi-cash',
            'route' => 'tenant-owner.payments.index',
            'active' => 'tenant-owner.payments.*',
            'tenant_route' => true
        ],
        // [
        //     'label' => 'Expenses',
        //     'icon' => 'mdi-cash-minus',
        //     'route' => 'tenant-owner.expenses.index',
        //     'active' => 'tenant-owner.expenses.*',
        //     'tenant_route' => true
        // ],
        // [
        //     'label' => 'Reports',
        //     'icon' => 'mdi-chart-box-outline',
        //     'route' => 'tenant-owner.reports.index',
        //     'active' => 'tenant-owner.reports.*',
        //     'tenant_route' => true
        // ],
        [
            'label' => 'Settings',
            'icon' => 'mdi-cog-outline',
            'route' => 'tenant-owner.settings.index',
            'active' => 'tenant-owner.settings.*',
            'tenant_route' => true
        ],
    ],

    'tenant' => [

        [
            'label' => 'Dashboard',
            'icon' => 'mdi-view-dashboard',
            'route' => 'tenant.dashboard',
            'active' => 'tenant.dashboard',
            'tenant_route' => true
        ],

        [
            'label' => 'Bills',
            'icon' => 'mdi-file-document',
            'route' => 'tenant.bills.index',
            'active' => 'tenant.bills.*',
            'tenant_route' => true
        ],

        [
            'label' => 'History',
            'icon' => 'mdi-history',
            'route' => 'tenant.payments.index',
            'active' => 'tenant.payments.*',
            'tenant_route' => true
        ],

        [
            'label' => 'Profile',
            'icon' => 'mdi-account-outline',
            'route' => 'tenant.profile.index',
            'active' => 'tenant.profile.*',
            'tenant_route' => true
        ],
    ],
];
