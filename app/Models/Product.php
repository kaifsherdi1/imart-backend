<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Product extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'category_id', 'brand_id', 'name', 'slug', 'short_description',
        'description', 'type', 'sku', 'barcode', 'price', 'sale_price',
        'stock_quantity', 'low_stock_threshold', 'manage_stock',
        'is_featured', 'status', 'seo_title', 'seo_description'
    ];

    protected $casts = [
        'manage_stock' => 'boolean',
        'is_featured' => 'boolean',
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($product) {
            $product->slug = $product->slug ?? Str::slug($product->name);
            $product->sku = $product->sku ?? 'SKU-' . strtoupper(Str::random(8));
            $product->barcode = $product->barcode ?? (string)rand(1000000000000, 9999999999999);
        });

        static::saved(function () {
            \Illuminate\Support\Facades\Cache::increment('products_cache_version');
        });

        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::increment('products_cache_version');
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function attributes()
    {
        return $this->belongsToMany(Attribute::class , 'product_attributes');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'sku', 'price', 'stock_quantity', 'status'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
