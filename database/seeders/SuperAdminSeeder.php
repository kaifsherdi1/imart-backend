<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $admin = User::updateOrCreate(
    ['email' => 'admin@imart.com'],
    [
      'name' => 'Super Admin',
      'password' => Hash::make('password123'),
      'email_verified_at' => now(),
    ]
    );

    $admin->assignRole('Super Admin');
  }
}
