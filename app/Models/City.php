<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class City extends Model
{
  use HasFactory, SoftDeletes;

  protected $fillable = ['district_id', 'name', 'pincode', 'status'];

  public function district()
  {
    return $this->belongsTo(District::class);
  }

  public function zones()
  {
    return $this->belongsToMany(Zone::class , 'city_zone');
  }
}
