<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;
    protected $fillable = ['user_id'];

    public function user() { 
        return $this->belongsTo(User::class); 
    }

    public function items() { 
        return $this->hasMany(CartItem::class); 
    }

    public function addItems($items)
    {
        // Ensure items is an array
        if (!is_array($items) || count($items) === 0) {
            return;
        }
        
        foreach ($items as $item) {
            // Check if item already exists in cart - force fresh query
            $existingItem = CartItem::where('cart_id', $this->id)
                ->where('book_id', $item['book_id'])
                ->first();
            
            if ($existingItem) {
                // Merge quantities - add to existing quantity
                $existingItem->increment('quantity', $item['quantity']);
            } else {
                // Create new cart item
                CartItem::create([
                    'cart_id' => $this->id,
                    'book_id' => $item['book_id'],
                    'quantity' => $item['quantity']
                ]);
            }
        }
    }

    public function updateItems($items)
    {
        $this->items()->delete();
        $this->addItems($items);
    }
}

