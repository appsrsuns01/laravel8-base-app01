<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// use Illuminate\Contracts\Auth\Access\Authorizable;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


class User extends Authenticatable
{
  use HasFactory, Notifiable, HasRoles; // Tambahkan HasRoles untuk integrasi dengan spatie/laravel-permission

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'name',
    'username', // Tambahkan ini
    'role_id',  // Tambahkan ini
    'email',
    'password',
    'is_active',
  ];

  /**
   * The attributes that should be hidden for arrays.
   *
   * @var array
   */
  protected $hidden = [
    'password', 'remember_token',
  ];

  /**
   * The attributes that should be cast to native types.
   *
   * @var array
   */
  protected $casts = [
    'email_verified_at' => 'datetime',
  ];

  // This is old method of managing roles, but since we are using spatie/laravel-permission, we will manage role via spatie package instead
  // potentially raise conflicts with spatie/laravel-permission, so we will manage role via spatie package instead

  public function role()
  {
    return $this->belongsTo(Role::class);
  }
}
