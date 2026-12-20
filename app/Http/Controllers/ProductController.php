<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\StockService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class ProductController extends ResourceController
{
    protected string $model = Product::class;
    protected string $route = 'products';
    protected string $title = 'Products';
    protected string $single = 'Product';
    protected string $icon = 'bi-box-seam';
    protected array $search = ['name', 'sku'];
    protected array $with = ['category'];
    protected string $orderBy = 'name';
    protected string $dir = 'asc';

    public function __construct()
    {
        $this->columns = [
            ['label' => 'SKU', 'key' => 'sku'],
            ['label' => 'Product', 'key' => 'name'],
            ['label' => 'Category', 'key' => 'category.name'],
            ['label' => 'Cost', 'key' => 'cost_price', 'type' => 'money', 'roles' => ['admin', 'manager']],
            ['label' => 'Price', 'key' => 'selling_price', 'type' => 'money'],
            ['label' => 'Margin', 'key' => 'margin_percent', 'type' => 'percent', 'roles' => ['admin', 'manager']],
            ['label' => 'Stock', 'key' => 'stock_qty', 'type' => 'stock'],
            ['label' => 'Status', 'key' => 'is_active', 'type' => 'bool'],
        ];

        $this->fields = [
            'name' => ['label' => 'Product name', 'type' => 'text', 'rules' => 'required|string|max:200', 'col' => 8],
            'sku' => ['label' => 'SKU / code', 'type' => 'text', 'col' => 4,
                'rules' => fn ($m) => ['required', 'string', 'max:50', Rule::unique('products', 'sku')->ignore($m?->id)]],
            'category_id' => ['label' => 'Category', 'type' => 'select', 'rules' => 'nullable|exists:categories,id', 'col' => 4,
                'options' => fn () => Category::orderBy('name')->pluck('name', 'id')->all(), 'blank' => true],
            'cost_price' => ['label' => 'Cost price (TSh)', 'type' => 'number', 'rules' => 'required|integer|min:0|max:999999999999', 'col' => 4],
            'selling_price' => ['label' => 'Selling price (TSh)', 'type' => 'number', 'rules' => 'required|integer|min:0|max:999999999999', 'col' => 4],
            'stock_qty' => ['label' => 'Opening stock', 'type' => 'number', 'rules' => 'required|integer|min:0|max:10000000', 'col' => 4, 'only' => 'create', 'default' => 0,
                'help' => 'Later changes to stock are made through Purchases or Stock adjustments.'],
            'reorder_level' => ['label' => 'Low-stock alert level', 'type' => 'number', 'rules' => 'required|integer|min:0|max:1000000', 'col' => 4, 'default' => 5],
            'is_active' => ['label' => 'Active (can be sold)', 'type' => 'checkbox', 'rules' => 'boolean', 'default' => true],
        ];
    }

    protected function afterCreate(Model $item, array $data): void
    {
        // Opening stock is recorded as a movement (saveQuietly in the service handles the stock column).
        $qty = (int) ($data['stock_qty'] ?? 0);
        if ($qty > 0) {
            $item->stock_qty = 0;
            $item->saveQuietly();
            StockService::move($item, $qty, 'adjustment', 'Opening stock');
        }
    }
}
