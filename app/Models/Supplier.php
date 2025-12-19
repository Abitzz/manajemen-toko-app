<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'shopname',
        'bank_name',
        'account_holder',
        'account_number',
        'photo',
    ];

    // RELATIONS
    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }
}
