<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    protected $fillable = ['role_id', 'name', 'email', 'phone', 'address', 'password'];

    protected $hidden = ['password', 'remember_token'];

    // Пользователь принадлежит одной роли
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // Вспомогательные методы проверки роли
    public function isAdmin()
    {
        return $this->role->name === 'admin';
    }

    public function isModerator()
    {
        return $this->role->name === 'moderator';
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
