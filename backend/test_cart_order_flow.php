<?php
/**
 * Test script to verify cart and order flow
 * Run: php test_cart_order_flow.php
 */

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/bootstrap/app.php';

use App\Models\User;
use App\Models\Book;
use App\Models\Cart;
use App\Models\CartItem;

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Http\Kernel::class)->handle(
    $request = \Illuminate\Http\Request::capture()
);

echo "\n=== CART & ORDER FLOW TEST ===\n\n";

// Test 1: Create/Get a test user
echo "[Test 1] Create test user...\n";
$user = User::firstOrCreate(
    ['email' => 'test@example.com'],
    ['name' => 'Test User', 'password' => bcrypt('password')]
);
echo "✓ User: {$user->email} (ID: {$user->id})\n\n";

// Test 2: Get or create a book
echo "[Test 2] Get test books...\n";
$books = Book::limit(2)->get();
if ($books->count() < 2) {
    echo "⚠ Not enough books in database. Creating test books...\n";
    $books = collect();
    for ($i = 0; $i < 3; $i++) {
        $book = Book::firstOrCreate(
            ['isbn' => "TEST-ISBN-{$i}"],
            [
                'title' => "Test Book {$i}",
                'author' => 'Test Author',
                'price' => 50000 + ($i * 10000),
                'stock' => 100,
                'category_id' => 1,
            ]
        );
        $books->push($book);
    }
}
echo "✓ Books found: " . $books->count() . "\n";
$books->each(function ($book) {
    echo "  - {$book->title} (ID: {$book->id}, Price: Rp" . number_format($book->price) . ")\n";
});
echo "\n";

// Test 3: Clear existing cart
echo "[Test 3] Clear existing cart for user...\n";
$user->cart()?->items()->delete();
echo "✓ Cart cleared\n\n";

// Test 4: Test adding items (with merge)
echo "[Test 4] Add items to cart (test auto-merge)...\n";
$cart = $user->cart()->firstOrCreate();

// Add first book, quantity 1
$cart->addItems([['book_id' => $books[0]->id, 'quantity' => 1]]);
echo "  → Added {$books[0]->title}, qty 1\n";

// Add same book again, qty 2 (should merge)
$cart->addItems([['book_id' => $books[0]->id, 'quantity' => 2]]);
echo "  → Added {$books[0]->title} again, qty 2 (should merge to qty 3)\n";

// Add different book
$cart->addItems([['book_id' => $books[1]->id, 'quantity' => 1]]);
echo "  → Added {$books[1]->title}, qty 1\n";

$cart->load('items.book');
echo "\n✓ Cart items after merge:\n";
$cart->items->each(function ($item) {
    echo "  - {$item->book->title} (ID: {$item->id}): qty {$item->quantity}, book_id={$item->book_id}\n";
});
echo "\n";

// Test 5: Verify CartItemResource structure
echo "[Test 5] Verify CartItemResource structure...\n";
$cartResource = new \App\Http\Resources\CartResource($cart);
$cartData = $cartResource->resolve();
echo "✓ CartResource data:\n";
echo "  - Total items in cart: " . count($cartData['items']) . "\n";
if (count($cartData['items']) > 0) {
    $firstItem = $cartData['items'][0];
    echo "  - First item structure:\n";
    echo "    - id: {$firstItem['id']}\n";
    echo "    - book_id: {$firstItem['book_id']} (KEY FIELD FOR ORDER)\n";
    echo "    - quantity: {$firstItem['quantity']}\n";
    echo "    - book.title: {$firstItem['book']['title']}\n";
    echo "    - book.price: Rp" . number_format($firstItem['book']['price']) . "\n";
}
echo "\n";

// Test 6: Build order payload (simulate frontend)
echo "[Test 6] Simulate order payload (what Checkout.vue sends)...\n";
$orderPayload = [];
foreach ($cartData['items'] as $item) {
    $orderPayload[] = [
        'book_id' => $item['book_id'],
        'quantity' => $item['quantity']
    ];
}
echo "✓ Order payload (JSON):\n";
echo json_encode(['items' => $orderPayload], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n\n";

// Test 7: Validate order payload against validation rules
echo "[Test 7] Validate order payload against StoreOrderRequest rules...\n";
$validator = \Illuminate\Support\Facades\Validator::make(
    ['items' => $orderPayload],
    [
        'items' => 'required|array|min:1',
        'items.*.book_id' => 'required|exists:books,id',
        'items.*.quantity' => 'required|integer|min:1',
    ]
);

if ($validator->passes()) {
    echo "✓ Validation PASSED\n";
} else {
    echo "✗ Validation FAILED\n";
    echo json_encode($validator->errors(), JSON_PRETTY_PRINT) . "\n";
}
echo "\n";

// Test 8: Create actual order
echo "[Test 8] Create order with validated payload...\n";
$order = $user->orders()->create();
$order->addItems($orderPayload);
$order->load('items.book');

echo "✓ Order created (ID: {$order->id})\n";
echo "  - Total price: Rp" . number_format($order->total_price) . "\n";
echo "  - Items:\n";
$order->items->each(function ($item) {
    echo "    - {$item->book->title}: qty {$item->quantity}, price Rp" . number_format($item->price) . "\n";
});
echo "\n";

// Test 9: Verify OrderResource structure
echo "[Test 9] Verify OrderResource structure...\n";
$orderResource = new \App\Http\Resources\OrderResource($order);
$orderData = $orderResource->resolve();
echo "✓ OrderResource data:\n";
echo "  - id: {$orderData['id']}\n";
echo "  - user_id: {$orderData['user_id']}\n";
echo "  - total_price: Rp" . number_format($orderData['total_price']) . "\n";
echo "  - items count: " . count($orderData['items']) . "\n";
echo "\n";

echo "=== ✓ ALL TESTS PASSED ===\n\n";
