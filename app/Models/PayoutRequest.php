<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PayoutRequest extends Model
{
  use HasFactory, SoftDeletes;

  protected $fillable = [
    'user_id', 'bank_account_id', 'amount', 'status',
    'remarks', 'processed_at'
  ];

  protected $casts = [
    'processed_at' => 'datetime',
  ];

  public function user()
  {
    return $this->belongsTo(User::class);
  }

  public function bankAccount()
  {
    return $this->belongsTo(BankAccount::class);
  }
}
