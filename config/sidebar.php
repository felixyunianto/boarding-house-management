<?php

return [

    'admin' => [

        [
            'label' => 'Dashboard',
            'icon' => 'mdi-view-dashboard',
            'route' => 'admin.dashboard',
            'active' => 'admin.dashboard',
        ],

        // [
        //     'label' => 'Users',
        //     'icon' => 'mdi-account-group',
        //     'route' => 'admin.users.index',
        // ],

        // [
        //     'label' => 'Tenants',
        //     'icon' => 'mdi-domain',
        //     'route' => 'admin.tenants.index',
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
        [
            'label' => 'Expenses',
            'icon' => 'mdi-cash-minus',
            'route' => 'tenant-owner.expenses.index',
            'active' => 'tenant-owner.expenses.*',
            'tenant_route' => true
        ],
        [
            'label' => 'Reports',
            'icon' => 'mdi-chart-box-outline',
            'route' => 'tenant-owner.reports.index',
            'active' => 'tenant-owner.reports.*',
            'tenant_route' => true
        ],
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
        ],

        [
            'label' => 'Bills',
            'icon' => 'mdi-file-document',
            'route' => 'tenant.bills.index',
        ],

        [
            'label' => 'History',
            'icon' => 'mdi-history',
            'route' => 'tenant.history.index',
        ],
    ],
];
