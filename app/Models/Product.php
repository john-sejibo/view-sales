<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = ['category_id', 'sku', 'name', 'cost_price', 'selling_price', 'stock_qty', 'reorder_level', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeLowStock($q)
    {
        return $q->where('is_active', true)->whereColumn('stock_qty', '<=', 'reorder_level');
    }

    public function getMarginPercentAttribute(): float
    {
        return $this->selling_price > 0
            ? round((($this->selling_price - $this->cost_price) / $this->selling_price) * 100, 1)
            : 0;
    }
}
