<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'product_name',
        'category_id',
        'unit_id',
        'product_code',
        'buying_price',
        'selling_price',
        'stock',
        'product_image',
    ];

    protected $casts = [
        'buying_price'  => 'integer',
        'selling_price' => 'integer',
        'stock'         => 'integer',
    ];

    //Relations

    //category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    //unit
        public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    //purchase details
    public function purchaseDetails()
    {
        return $this->hasMany(PurchaseDetail::class);
    }

    //order details
    public function orderDetails()
    {
        return $this->hasMany(orderDetail::class);
    }
}   
