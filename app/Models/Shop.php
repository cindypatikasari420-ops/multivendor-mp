<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Metode Pembayaran Foodora Market
    |--------------------------------------------------------------------------
    */

    public const ALL_PAYMENT_CHANNELS = [
        'dana',
        'gopay',
        'ovo',
        'bca',
        'bri',
        'bni',
        'qris',
        'cod',
    ];

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'description',
        'logo',
        'banner',
        'city',
        'phone',
        'address',
        'status',
        'payment_channels',
        'payout_accounts',
    ];

    protected $casts = [
        'payment_channels' => 'array',
        'payout_accounts' => 'encrypted:array',
        'suspended_at' => 'datetime',
    ];

    protected $hidden = [
        'payout_accounts',
    ];

    /*
    |--------------------------------------------------------------------------
    | Status Toko
    |--------------------------------------------------------------------------
    */

    public function getIsActiveAttribute(): bool
    {
        return $this->status === 'active'
            && is_null($this->suspended_at);
    }

    public function getIsSuspendedAttribute(): bool
    {
        return !is_null($this->suspended_at);
    }

    /*
    |--------------------------------------------------------------------------
    | Aktivasi Otomatis Setelah Verifikasi Email
    |--------------------------------------------------------------------------
    */

    public function activateAfterEmailVerification(): bool
    {
        if (!$this->user) {
            return false;
        }

        if (!$this->user->hasRole('vendor')) {
            return false;
        }

        if (!$this->user->hasVerifiedEmail()) {
            return false;
        }

        if (blank($this->name) || blank($this->city)) {
            return false;
        }

        if ($this->status === 'active') {
            return !$this->is_suspended;
        }

        $updated = static::query()
            ->whereKey($this->id)
            ->whereNull('suspended_at')
            ->where('status', 'pending')
            ->update([
                'status' => 'active',
            ]);

        $this->refresh();

        return $updated > 0 || $this->is_active;
    }

    /*
    |--------------------------------------------------------------------------
    | Metode Pembayaran Aktif
    |--------------------------------------------------------------------------
    */

    public function getEnabledChannelsAttribute(): array
    {
        if (is_null($this->payment_channels)) {

            return self::ALL_PAYMENT_CHANNELS;
        }

        return array_values(
            array_intersect(
                self::ALL_PAYMENT_CHANNELS,
                $this->payment_channels
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Pemilik Toko
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Produk Seller
    |--------------------------------------------------------------------------
    */

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Pesanan Seller
    |--------------------------------------------------------------------------
    */

    public function orders()
    {
        return $this->hasManyThrough(
            Order::class,
            ShopOrder::class,
            'shop_id',
            'id',
            'id',
            'order_id'
        )->distinct();
    }

    /*
    |--------------------------------------------------------------------------
    | Pesanan Multivendor
    |--------------------------------------------------------------------------
    */

    public function shopOrders()
    {
        return $this->hasMany(
            ShopOrder::class,
            'shop_id'
        );
    }
}