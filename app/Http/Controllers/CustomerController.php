<?php

namespace App\Http\Controllers;

use App\Models\Customer;

class CustomerController extends ResourceController
{
    protected string $model = Customer::class;
    protected string $route = 'customers';
    protected string $title = 'Customers';
    protected string $single = 'Customer';
    protected string $icon = 'bi-people';
    protected array $search = ['name', 'phone', 'email'];
    protected array $createRoles = ['admin', 'manager', 'cashier'];
    protected array $columns = [
        ['label' => 'Name', 'key' => 'name'],
        ['label' => 'Phone', 'key' => 'phone'],
        ['label' => 'Email', 'key' => 'email'],
    ];
    protected array $fields = [
        'name' => ['label' => 'Customer name', 'type' => 'text', 'rules' => 'required|string|max:150'],
        'phone' => ['label' => 'Phone', 'type' => 'text', 'rules' => 'nullable|string|max:30', 'col' => 6],
        'email' => ['label' => 'Email', 'type' => 'email', 'rules' => 'nullable|email|max:150', 'col' => 6],
    ];
}
