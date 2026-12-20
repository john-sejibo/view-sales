<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Validation\Rule;

class CategoryController extends ResourceController
{
    protected string $model = Category::class;
    protected string $route = 'categories';
    protected string $title = 'Categories';
    protected string $single = 'Category';
    protected string $icon = 'bi-tags';
    protected array $search = ['name'];
    protected array $columns = [['label' => 'Name', 'key' => 'name']];

    public function __construct()
    {
        $this->fields = ['name' => ['label' => 'Category name', 'type' => 'text',
            'rules' => fn ($m) => ['required', 'string', 'max:120', Rule::unique('categories', 'name')->ignore($m?->id)]]];
    }
}
