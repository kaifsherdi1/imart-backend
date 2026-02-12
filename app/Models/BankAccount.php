<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankAccount extends Model
{
  use HasFactory, SoftDeletes;

  protected $fillable = [
    'user_id', 'bank_name', 'account_number', 'ifsc_code',
    'branch', 'account_holder_name', 'is_primary', 'status'
  ];

  public function user()
  {
    return $this->belongsTo(User::class);
  }
}
