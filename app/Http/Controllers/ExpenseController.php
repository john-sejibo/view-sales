<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Database\Eloquent\Model;

class ExpenseController extends ResourceController
{
    protected string $model = Expense::class;
    protected string $route = 'expenses';
    protected string $title = 'Expenses';
    protected string $single = 'Expense';
    protected string $icon = 'bi-receipt';
    protected array $search = ['category', 'description'];
    protected array $with = ['user'];
    protected string $orderBy = 'expense_date';
    protected array $columns = [
        ['label' => 'Date', 'key' => 'expense_date', 'type' => 'date'],
        ['label' => 'Category', 'key' => 'category'],
        ['label' => 'Description', 'key' => 'description'],
        ['label' => 'Amount', 'key' => 'amount', 'type' => 'money'],
        ['label' => 'Recorded by', 'key' => 'user.name'],
    ];

    public function __construct()
    {
        $this->fields = [
            'category' => ['label' => 'Category', 'type' => 'select', 'rules' => 'required|in:'.implode(',', config('business.expense_categories')),
                'options' => array_combine(config('business.expense_categories'), config('business.expense_categories')), 'col' => 6],
            'expense_date' => ['label' => 'Date', 'type' => 'date', 'rules' => 'required|date|before_or_equal:today', 'col' => 6, 'default' => now()->toDateString()],
            'amount' => ['label' => 'Amount (TSh)', 'type' => 'number', 'rules' => 'required|integer|min:1|max:999999999999', 'col' => 6],
            'description' => ['label' => 'Description', 'type' => 'text', 'rules' => 'nullable|string|max:200', 'col' => 6],
        ];
    }

    protected function beforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();

        return $data;
    }
}
