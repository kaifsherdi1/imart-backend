<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Attribute extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'slug', 'status'];
    protected $casts = ['status' => 'boolean'];

    protected static function boot()
    {
        parent::boot();
        static::creating(fn($attribute) => $attribute->slug = $attribute->slug ?? Str::slug($attribute->name));
    }

    public function values()
    {
        return $this->hasMany(AttributeValue::class);
    }
}
