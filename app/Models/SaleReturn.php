<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;

class SaleReturn extends Model
{
    use Auditable;

    protected $fillable = ['sale_id', 'sale_item_id', 'user_id', 'quantity', 'refund_amount', 'cost_amount', 'reason', 'return_date'];

    protected function casts(): array
    {
        return ['return_date' => 'date'];
    }

    public function item() { return $this->belongsTo(SaleItem::class, 'sale_item_id'); }
    public function user() { return $this->belongsTo(User::class); }
}
