<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;
    protected $fillable = [
        'category_id','title','author','description',
        'price','stock','cover_image',
    ];


    public function category() {
        return $this->belongsTo(Category::class);
    }
    public function carts()      { return $this->hasMany(Cart::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
}

