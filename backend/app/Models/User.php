<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;


    protected $fillable = [
        'name', 'email', 'password', 'role', 'avatar',
    ];


    protected $hidden = ['password', 'remember_token'];


    protected function casts(): array {
        return ['password' => 'hashed'];
    }

    // One-to-one relationship (user has one active cart)
    public function cart()     { return $this->hasOne(Cart::class); }
    
    // Many relationship (for queries that need all carts)
    public function carts()    { return $this->hasMany(Cart::class); }
    
    public function orders()   { return $this->hasMany(Order::class); }
    
    public function addresses() { return $this->hasMany(Address::class); }
}
