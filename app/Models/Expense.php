<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use Auditable;

    protected $fillable = ['user_id', 'category', 'description', 'amount', 'expense_date'];

    protected function casts(): array
    {
        return ['expense_date' => 'date'];
    }

    public function user() { return $this->belongsTo(User::class); }
}
