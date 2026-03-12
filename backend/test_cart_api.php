<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Book;
use App\Models\Cart;

echo "=== CART API STRUCTURE TEST ===\n\n";

// Get or create a test user
$user = User::first();
if (!$user) {
    echo "Creating test user...\n";
    $user = User::factory()->create(['email' => 'test@example.com']);
}
echo "User: {$user->email} (ID: {$user->id})\n\n";

// Get or create cart
$cart = $user->cart()->firstOrCreate();
echo "Cart ID: {$cart->id}\n";

// Get a book
$book = Book::first();
if (!$book) {
    echo "No books found in database!\n";
    exit(1);
}
echo "Test Book: {$book->title} (ID: {$book->id}, Price: {$book->price})\n\n";

// Test 1: Add single item
echo "--- TEST 1: Add single item ---\n";
$cart->addItems([[
    'book_id' => $book->id,
    'quantity' => 2
]]);
echo "Added 2x {$book->title}\n";
echo "Cart items after add: {$cart->items()->count()}\n";
foreach ($cart->items as $item) {
    echo "  - ID: {$item->id}, Book ID: {$item->book_id}, Qty: {$item->quantity}\n";
}
echo "\n";

// Test 2: Add same book again (should merge)
echo "--- TEST 2: Add same book again (should merge) ---\n";
$cart->addItems([[
    'book_id' => $book->id,
    'quantity' => 3
]]);
echo "Added 3x {$book->title} again\n";
$cart->refresh();
echo "Cart items after second add: {$cart->items()->count()}\n";
foreach ($cart->items as $item) {
    echo "  - ID: {$item->id}, Book ID: {$item->book_id}, Qty: {$item->quantity}\n";
}
echo "\n";

// Test 3: Check API response structure
echo "--- TEST 3: Check CartResource structure ---\n";
$cart->load('items.book');
$resource = new \App\Http\Resources\CartResource($cart);
$json = json_decode(json_encode($resource), true);
echo "CartResource JSON:\n";
echo json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n";
echo "\n";

// Test 4: Verify book_id is in items
echo "--- TEST 4: Verify book_id in CartItemResource ---\n";
$items = $json['items'];
if (count($items) > 0) {
    $firstItem = $items[0];
    echo "First item keys: " . implode(', ', array_keys($firstItem)) . "\n";
    if (isset($firstItem['book_id'])) {
        echo "✓ book_id present: {$firstItem['book_id']}\n";
    } else {
        echo "✗ book_id MISSING!\n";
    }
} else {
    echo "No items in cart!\n";
}

echo "\n=== TEST COMPLETE ===\n";
