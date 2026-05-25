<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CreateUsersTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up(): void
  {
    // Schema::create('users', function (Blueprint $table) {
    //     $table->id();
    //     $table->string('name');
    //     $table->string('email')->unique();
    //     $table->timestamp('email_verified_at')->nullable();
    //     $table->string('password');
    //     $table->rememberToken();
    //     $table->timestamps();
    // });

    Schema::create('users', function (Blueprint $table) {
      
      // Laravel’s id() helper already makes it unsigned and positive-only by default. This already creates BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
      $table->id();
      // uuid utk Secondary Key, Str::orderedUuid() for time-ordered UUIDs (better indexing),
      // and this is version 4 UUIDs which are random-based, so no info leak. 
      // Plus unique() for safety.
      $table->Str::orderedUuid('uuid')->unique(); 
      $table->foreignId('role_id')->constrained('roles'); // Menghubungkan ke tabel roles
      $table->string('name');
      $table->string('username')->unique(); // Tambahkan username untuk keamanan lebih
      $table->string('email')->unique();
      $table->timestamp('email_verified_at')->nullable();
      $table->string('password');
      $table->boolean('is_active')->default(true); // Layer keamanan: bisa blokir user
      $table->rememberToken();
      $table->timestamps();
      $table->softDeletes();  // creates deleted_at column (nullable timestamp) for soft deletes

    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('users');
  }
}
