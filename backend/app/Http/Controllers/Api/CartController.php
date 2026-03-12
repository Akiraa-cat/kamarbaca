<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CartResource;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = auth()->user()->cart()->with('items.book')->firstOrCreate();
        return new CartResource($cart);
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = auth()->user()->cart()->with('items.book')->firstOrCreate();
        
        // Add item to cart (will auto-merge if duplicate)
        $cart->addItems([[
            'book_id' => $request->input('book_id'),
            'quantity' => $request->input('quantity', 1)
        ]]);

        return new CartResource($cart->load('items.book'));
    }

    public function show()
    {
        $cart = auth()->user()->cart()->with('items.book')->first();
        if ($cart) {
            return new CartResource($cart);
        }
        return response()->json(['message' => 'Cart not found'], 404);
    }

    public function update(Request $request, $cartItemId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = auth()->user()->cart()->with('items.book')->first();
        if (!$cart) {
            return response()->json(['message' => 'Cart not found'], 404);
        }

        $cartItem = $cart->items()->findOrFail($cartItemId);
        $cartItem->update(['quantity' => $request->input('quantity')]);

        // Return updated cart with all items
        return new CartResource($cart->load('items.book'));
    }

    public function destroy($cartItemId)
    {
        $cart = auth()->user()->cart()->first();
        if (!$cart) {
            return response()->json(['message' => 'Cart not found'], 404);
        }

        $cart->items()->find($cartItemId)?->delete();
        
        // Return updated cart
        return new CartResource($cart->load('items.book'));
    }
}
