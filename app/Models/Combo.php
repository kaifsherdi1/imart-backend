<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Combo extends Model
{
  use HasFactory, SoftDeletes;

  protected $fillable = ['name', 'slug', 'description', 'price', 'sale_price', 'status'];

  protected static function boot()
  {
    parent::boot();
    static::creating(fn($combo) => $combo->slug = $combo->slug ?? Str::slug($combo->name));
  }

  public function items()
  {
    return $this->hasMany(ComboItem::class);
  }

  public function products()
  {
    return $this->belongsToMany(Product::class , 'combo_items')->withPivot('quantity');
  }
}
