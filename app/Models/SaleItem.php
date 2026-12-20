<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    public $timestamps = false;

    protected $fillable = ['sale_id', 'product_id', 'quantity', 'unit_price', 'unit_cost', 'subtotal', 'returned_qty'];

    public function sale() { return $this->belongsTo(Sale::class); }
    public function product() { return $this->belongsTo(Product::class)->withTrashed(); }

    public function getReturnableAttribute(): int
    {
        return $this->quantity - $this->returned_qty;
    }
}
