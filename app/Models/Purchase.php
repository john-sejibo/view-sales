<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use Auditable;

    protected $fillable = ['reference', 'supplier_id', 'user_id', 'purchase_date', 'total', 'notes'];

    protected function casts(): array
    {
        return ['purchase_date' => 'date'];
    }

    public function supplier() { return $this->belongsTo(Supplier::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(PurchaseItem::class); }
}
