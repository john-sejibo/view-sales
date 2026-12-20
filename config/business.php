<?php

return [
    'admin_email' => env('ADMIN_EMAIL', 'admin@example.com'),
    'payment_methods' => [
        'cash' => 'Cash',
        'mobile' => 'Mobile money',
        'card' => 'Card',
        'credit' => 'Credit (pay later)',
    ],
    'expense_categories' => [
        'Rent', 'Salaries', 'Electricity', 'Water', 'Transport', 'Marketing',
        'Internet & phone', 'Maintenance', 'Taxes & licences', 'Other',
    ],
];
