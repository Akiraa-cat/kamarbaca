<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id','total_price','status',
        'xendit_invoice_id','xendit_payment_url',
        'discount_amount','promo_code',
    ];
    
    protected $attributes = [
        'total_price' => 0,
        'status' => 'pending',
    ];


    public function user()       { return $this->belongsTo(User::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
    
    public function addItems($items)
    {
        // Ensure items is an array
        if (!is_array($items) || count($items) === 0) {
            return;
        }
        
        $subtotal = 0;
        foreach ($items as $item) {
            $book = Book::findOrFail($item['book_id']);
            OrderItem::create([
                'order_id' => $this->id,
                'book_id' => $item['book_id'],
                'quantity' => $item['quantity'],
                'price' => $book->price,
            ]);
            $subtotal += $book->price * $item['quantity'];
        }
        
        // Calculate total_price after discount
        $discountAmount = $this->discount_amount ?? 0;
        $totalPrice = $subtotal - $discountAmount;
        $this->update(['total_price' => max(0, $totalPrice)]); // Ensure total tidak negatif
    }

    public function updateItems($items)
    {
        $this->orderItems()->delete();
        $this->addItems($items);
    }
}
