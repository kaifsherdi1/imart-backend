<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class AttributeValue extends Model
{
    use SoftDeletes;

    protected $fillable = ['attribute_id', 'value', 'slug'];

    protected static function boot()
    {
        parent::boot();
        static::creating(fn($val) => $val->slug = $val->slug ?? Str::slug($val->value));
    }

    public function attribute()
    {
        return $this->belongsTo(Attribute::class);
    }
}
