<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        // Admins can see all orders, regular users see only their own
        if (auth()->user()->role === 'admin') {
            $orders = Order::with('user', 'orderItems.book')->latest()->get();
        } else {
            $orders = auth()->user()->orders()->with('orderItems.book')->latest()->get();
        }
        return OrderResource::collection($orders);
    }

    public function store(StoreOrderRequest $request)
    {
        $items = $request->input('items');
        $discountAmount = $request->input('discount_amount', 0);
        $promoCode = $request->input('promo_code', '');
        
        // Validate items is not empty
        if (!$items || count($items) === 0) {
            return response()->json([
                'message' => 'Pesanan harus memiliki minimal 1 item.',
                'errors' => ['items' => ['Pesanan harus memiliki minimal 1 item']]
            ], 422);
        }
        
        $order = auth()->user()->orders()->create([
            'discount_amount' => $discountAmount,
            'promo_code' => $promoCode,
        ]);
        $order->addItems($items);
        return new OrderResource($order->load('orderItems.book'));
    }

    public function show(Order $order)
    {
        // Allow admins to view any order, users can only view their own
        if (auth()->user()->role !== 'admin' && $order->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        $order->load('user', 'orderItems.book');
        return new OrderResource($order);
    }

    public function update(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        $order->updateItems($request->input('items'));
        return new OrderResource($order->load('user', 'orderItems.book'));
    }

    public function destroy(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        $order->delete();
        return response()->json(['message' => 'Order deleted'], 200);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,shipped,delivered,cancelled,completed',
        ]);
        
        $order->update(['status' => $request->status]);
        return new OrderResource($order->load('user', 'orderItems.book'));
    }
}
