<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;


class DatabaseSeeder extends Seeder
{
  /**
   * Seed the application's database.
   *
   * @return void
   */
  public function run()
  {
    // User::factory(10)->create();

    $adminRole = Role::create(['name' => 'Administrator', 'slug' => 'admin']);
    $userRole = Role::create(['name' => 'User Biasa', 'slug' => 'user']);

    User::create([
      'role_id' => $adminRole->id,
      'name' => 'Admin Utama',
      'username' => 'admin',
      'email' => 'admin@mail.com',
      'password' => bcrypt('password123'),
      'is_active' => true
    ]);

    $this->command->info('Seeding berhasil! User: admin, Pass: password123');

  }


}
