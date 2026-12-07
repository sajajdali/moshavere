<?php

return [
    'name' => 'Discount',
    'permission' => [
        [
            'gate' => [
                'discount' => 'کد تخفیف',
            ],
            'type' => 'light',
            'display_name' => 'دسترسی به کد تخفیف',
            'permissions' => [
                'discount.update' => 'ویرایش کد تخفیف',
                'discount.create' => 'ایجاد کد تخفیف',
                'discount.delete' => 'حذف کد تخفیف',
            ],
        ],
    ],
    'menu' => [
        'title' => 'امور مالی',
        'gate' => ['viewAny','Transction', 'finance'],
        'policy_class' => \Modules\Discount\app\Models\Discount::class,
        'has_divider' => true,
        'priority' => 70,
        'children' => [ //it is required
            [
                'title' => 'داشبورد مالی',
                'module' => 'Finance',
                'gate' => 'finance',
                'policy_class' => null,
                'icon' => 'fe fe-trending-up',
                'route' => 'admin.finance.dashboard',
                'has_badge' => false,
                'has_child' => false,
                'children' => null,
            ],
            [
                'title' => 'کاربرگ مالی',
                'module' => 'Finance',
                'gate' => 'finance',
                'policy_class' => null,
                'icon' => 'fe fe-file-text',
                'route' => 'admin.finance.worksheet',
                'has_badge' => false,
                'has_child' => false,
                'children' => null,
            ],
            [
                'title' => 'گزارش مالی مراجعین',
                'module' => 'Finance',
                'gate' => 'finance',
                'policy_class' => null,
                'icon' => 'fe fe-file-text',
                'route' => 'admin.finance.patients',
                'has_badge' => false,
                'has_child' => false,
                'children' => null,
            ],
            [
                'title' => 'کد تخفیف',
                'gate' => 'viewAny',
                'policy_class' => \Modules\Discount\app\Models\Discount::class,
                'icon' => 'fe fe-percent',
                'route' => null,
                'has_badge' => false,
                'has_child' => true,
                'children' => [
                    [
                        'title' => 'افزودن',
                        'gate' => 'create',
                        'policy_class' => \Modules\Discount\app\Models\Discount::class,
                        'icon' => 'fe fe-percent',
                        'route' => 'admin.discount.create',
                        'has_child' => false,
                        'children' => null
                    ],
                    [
                        'title' => 'لیست',
                        'gate' => 'viewAny',
                        'policy_class' => \Modules\Discount\app\Models\Discount::class,
                        'icon' => 'fa fa-plus-circle',
                        'route' => 'admin.discount.list',
                        'has_child' => false,
                        'children' => null,
                    ],
                ]
            ],[
                'title' => 'تراکنش ها',
                'gate' => 'Transction',
                'policy_class' => null,
                'icon' => 'fe fe-dollar-sign',
                'route' => 'admin.Transction',
                'has_badge' => false,
                'has_child' => false,
                'children' => null
            ],

        ],
    ],

];
