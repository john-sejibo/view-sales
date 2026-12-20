<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use Auditable;

    protected $fillable = ['name', 'phone', 'email'];

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
