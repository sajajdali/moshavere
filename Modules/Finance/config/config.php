<?php

return [
    'name' => 'Finance',
    'permission' => [
        [
            'gate' => [
                'finance' => 'مدیریت مالی (مشاهده کاربرگ و گزارش‌ها)',
            ],
            'type' => 'light',
            'display_name' => 'مدیریت مالی',
            'permissions' => [
                'finance.create' => 'ثبت ردیف کاربرگ مالی',
                'finance.edit' => 'ویرایش ردیف کاربرگ مالی',
                'finance.delete' => 'حذف ردیف کاربرگ مالی',
                'finance.export' => 'خروجی اکسل گزارش های مالی',
            ],
        ],
    ],
];
