<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = ['product_id', 'user_id', 'type', 'quantity', 'balance_after', 'reference'];

    public function product() { return $this->belongsTo(Product::class)->withTrashed(); }
    public function user() { return $this->belongsTo(User::class); }
}
