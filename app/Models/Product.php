<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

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
        static::creating(fn($product) => $product->slug = $product->slug ?? Str::slug($product->name));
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
}
