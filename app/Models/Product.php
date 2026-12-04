<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'shop_id',
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'weight',
        'weight_unit',
        'image',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'weight' => 'integer',
        'is_active' => 'boolean',
    ];

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class, 'shop_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class, 'product_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'product_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'product_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Foto Tambahan
    |--------------------------------------------------------------------------
    */

    public function additionalImages(): HasMany
    {
        return $this->hasMany(ProductImage::class, 'product_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /*
    |--------------------------------------------------------------------------
    | Seluruh Foto Produk
    |--------------------------------------------------------------------------
    */

    public function getAllImagesAttribute(): array
    {
        $images = [];

        if ($this->image) {
            $images[] = $this->image;
        }

        foreach ($this->additionalImages as $photo) {
            if ($photo->image_path) {
                $images[] = $photo->image_path;
            }
        }

        return array_slice($images, 0, 6);
    }

    public function getImageCountAttribute(): int
    {
        return count($this->all_images);
    }

    /*
    |--------------------------------------------------------------------------
    | Rating
    |--------------------------------------------------------------------------
    */

    public function averageRating(): float
    {
        return (float) ($this->reviews()->avg('rating') ?? 0);
    }

    public function totalReviews(): int
    {
        return $this->reviews()->count();
    }

    public function ratingCount(int $rating): int
    {
        if ($rating < 1 || $rating > 5) {
            return 0;
        }

        return $this->reviews()
            ->where('rating', $rating)
            ->count();
    }
}
