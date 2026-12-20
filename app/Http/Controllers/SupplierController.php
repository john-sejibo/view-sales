<?php

namespace App\Http\Controllers;

use App\Models\Supplier;

class SupplierController extends ResourceController
{
    protected string $model = Supplier::class;
    protected string $route = 'suppliers';
    protected string $title = 'Suppliers';
    protected string $single = 'Supplier';
    protected string $icon = 'bi-truck';
    protected array $search = ['name', 'phone', 'email'];
    protected array $columns = [
        ['label' => 'Name', 'key' => 'name'],
        ['label' => 'Phone', 'key' => 'phone'],
        ['label' => 'Email', 'key' => 'email'],
        ['label' => 'Address', 'key' => 'address'],
    ];
    protected array $fields = [
        'name' => ['label' => 'Supplier name', 'type' => 'text', 'rules' => 'required|string|max:150'],
        'phone' => ['label' => 'Phone', 'type' => 'text', 'rules' => 'nullable|string|max:30', 'col' => 6],
        'email' => ['label' => 'Email', 'type' => 'email', 'rules' => 'nullable|email|max:150', 'col' => 6],
        'address' => ['label' => 'Address', 'type' => 'text', 'rules' => 'nullable|string|max:200'],
    ];
}
