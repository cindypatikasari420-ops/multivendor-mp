<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $table = 'order_items';

    protected $fillable = [
        'shop_order_id',
        'product_id',
        'product_name',
        'price',
        'quantity',
        'subtotal',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'quantity' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi Shop Order
    |--------------------------------------------------------------------------
    */

    public function shopOrder()
    {
        return $this->belongsTo(
            ShopOrder::class,
            'shop_order_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Produk
    |--------------------------------------------------------------------------
    */

    public function product()
    {
        return $this->belongsTo(
            Product::class,
            'product_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Review
    |--------------------------------------------------------------------------
    */

    public function review()
    {
        return $this->hasOne(
            Review::class,
            'order_item_id'
        );
    }
}
