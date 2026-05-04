<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role_id', 'is_active', 'phone', 'avatar'];
    protected $hidden   = ['password', 'remember_token'];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
    public function hasRole($role)
    {
        return $this->role->name === $role;
    }
    public function isAdmin()
    {
        return $this->hasRole('admin');
    }
    public function isGudang()
    {
        return $this->hasRole('staff_gudang');
    }
    public function isPenjualan()
    {
        return $this->hasRole('staff_penjualan');
    }
}
