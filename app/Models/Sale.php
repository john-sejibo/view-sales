<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use Auditable;

    protected $fillable = ['invoice_no', 'customer_id', 'user_id', 'payment_method', 'subtotal', 'discount', 'total',
        'cost_total', 'amount_paid', 'sale_date', 'notes'];

    protected function casts(): array
    {
        return ['sale_date' => 'date'];
    }

    public function customer() { return $this->belongsTo(Customer::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(SaleItem::class); }
    public function returns() { return $this->hasMany(SaleReturn::class); }

    public function getBalanceAttribute(): int
    {
        return max(0, $this->total - $this->amount_paid);
    }
}
