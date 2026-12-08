<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'product_variant_id',
        'quantity',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function getUnitPriceAttribute(): int
    {
        return $this->quotedUnitPrice ?? $this->product->salePrice($this->variant?->price);
    }

    private ?int $quotedUnitPrice = null;

    public function freezeUnitPrice(int $price): void
    {
        $this->quotedUnitPrice = $price;
    }

    public function getAvailableStockAttribute(): int
    {
        return $this->variant ? (int) $this->variant->stock : (int) $this->product->stock;
    }
}