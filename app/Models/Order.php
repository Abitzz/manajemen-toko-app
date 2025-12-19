<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_no',
        'user_id',
        'order_date',
        'payment_type',
        'total',
        'pay',
        'change'
    ];

    protected $casts = [
        'order_date' => 'datetime',
        'total'      => 'integer',
        'pay'        => 'integer',
        'change'     => 'integer',
    ];

    // RELATIONS
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(OrderDetail::class);
    }
}
