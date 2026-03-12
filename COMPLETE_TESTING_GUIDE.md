# Complete Testing Guide - KamarBaca Payment System

## Quick Start Testing

### Prerequisites

```bash
# Terminal 1: Start Laravel server
cd backend
./artisan serve --host=127.0.0.1 --port=8000

# Terminal 2: Start Frontend dev server
cd frontend
npm run dev

# Terminal 3: Run tests (optional)
cd backend
./artisan test
```

---

## Test Scenario 1: Customer Complete Purchase Flow

### Step 1: Register/Login as Customer

**Frontend:**

1. Go to `http://localhost:5173/login`
2. Click "Daftar sekarang" or login with:
   - Email: `budi@example.com`
   - Password: `password`

**API (Alternative):**

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "credential": "budi@example.com",
    "password": "password"
  }'
```

**Expected:** Redirect to home page `/`

---

### Step 2: Browse and Add Books to Cart

**Frontend:**

1. Click "Jelajahi Buku" or navigate to `/rak-buku`
2. See list of 5 available books
3. Click "Tambah ke Keranjang" on book
4. Select quantity (e.g., 2)
5. Click "Tambah" button

**Expected Results:**

- Toast notification: "Berhasil ditambahkan ke keranjang"
- Cart icon shows item count
- Can navigate to other pages and cart persists

**API Test:**

```bash
TOKEN="your_token_from_login"
curl -X POST http://localhost:8000/api/cart \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"book_id": 1, "quantity": 2}'
```

---

### Step 3: Test Auto-Merge Feature

**Frontend:**

1. Add same book again (qty 3)
2. Navigate to `/keranjang`

**Expected:**

- Should see 1 item with quantity = 5 (merged)
- NOT 2 separate items

**API Test:**

```bash
# Add book 1 again
curl -X POST http://localhost:8000/api/cart \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"book_id": 1, "quantity": 3}'

# Verify
curl -X GET http://localhost:8000/api/cart \
  -H "Authorization: Bearer $TOKEN" | jq '.data.items'
```

**Expected:** 1 item with quantity=5

---

### Step 4: Test Quantity Update

**Frontend Cart Page:**

1. Click "+" button to increase quantity
2. Watch cart total update
3. Click "-" button to decrease
4. Should not go below 1

**Expected:**

- Cart updates without losing other items
- Total price recalculates
- No "cart disappeared" error

**API Test:**

```bash
ITEM_ID=1  # From cart response
curl -X PUT http://localhost:8000/api/cart/$ITEM_ID \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"quantity": 10}'

# Verify cart still has all items
curl -X GET http://localhost:8000/api/cart \
  -H "Authorization: Bearer $TOKEN" | jq '.data.items | length'
```

**Expected:**

- Update successful
- All items still in cart (2 items if you added book 2)

---

### Step 5: Test Item Selection

**Frontend Cart Page:**

1. See checkboxes before each item
2. Uncheck first item, keep second checked
3. Watch "Subtotal" and "Total" update
4. Only shows subtotal for selected items

**Expected:**

- Subtotal shows: "Subtotal (1 item dipilih)"
- Price only for checked item
- Discount applies only to selected

---

### Step 6: Test Promo Code

**Frontend Cart Page:**

1. In "Kode Promo" section, enter: `KAMARBACA10`
2. Click "Pakai" button

**Expected:**

- Green success message: "Promo berhasil digunakan! Diskon 10%"
- "Diskon" row shows 10% of selected items
- Total = Subtotal - Discount

**Example:**

- Selected item: Rp95,000
- Discount 10%: -Rp9,500
- Total: Rp85,500

**Try Invalid Promo:**

- Enter: `INVALID123`
- Click "Pakai"
- Red error: "Kode promo tidak valid."

---

### Step 7: Add Different Book

**Frontend:**

1. Go back to `/rak-buku`
2. Add different book (e.g., book 2) with qty 1
3. Go back to `/keranjang`

**Expected:**

- Now have 2 items in cart
- Example: Book 1 (qty 10) + Book 2 (qty 1)
- Can select/deselect each independently

---

### Step 8: Proceed to Checkout

**Frontend Cart Page:**

1. Ensure at least 1 item is selected
2. Click "Lanjut ke Pembayaran" button

**Test Empty Selection:**

1. Uncheck all items
2. Click "Lanjut ke Pembayaran"
3. See error toast: "Pilih minimal 1 item untuk checkout"
4. Should NOT navigate to checkout

**When Selection is Valid:**

1. Check at least 1 item
2. Click "Lanjut ke Pembayaran"
3. Should navigate to `/pembayaran`

---

### Step 9: Select Payment Method on Checkout

**Frontend Checkout Page:**

1. See payment method grid
2. Each method shows emoji logo:
   - 🟣 OVO
   - 🔵 DANA
   - 🟢 GoPay
   - etc.
3. Click any method - radio selection updates

**Right sidebar shows:**

- Selected items only (matching your selection from cart)
- Discount applied (if you applied KAMARBACA10)
- Shipping: Rp7,000
- **Total** = sum of selected items + shipping - discount

**Example Calculation:**

- Book 1: 10 × Rp95,000 = Rp950,000
- Book 2: 1 × Rp115,000 = Rp115,000
- Subtotal = Rp1,065,000
- Discount (10%) = -Rp106,500
- Shipping = +Rp7,000
- **Total = Rp965,500**

---

### Step 10: Create Order and Pay

**Frontend Checkout Page:**

1. Ensure payment method selected
2. Click "Bayar Sekarang" button
3. Loading indicator shows
4. **Order should be created via API** (check browser DevTools Network tab)

**Check Network Tab:**

1. Open DevTools (F12)
2. Go to Network tab
3. Click "Bayar Sekarang"
4. Should see two requests:
   - POST /orders → 200 ✅
   - POST /payment/create → 200 ✅

**Expected Response from /orders:**

```json
{
  "data": {
    "id": 1,
    "user_id": 2,
    "total_price": 1065000,
    "status": "pending",
    "items": [
      {
        "id": 1,
        "book_id": 1,
        "quantity": 10,
        "price": 95000
      },
      {
        "id": 2,
        "book_id": 2,
        "quantity": 1,
        "price": 115000
      }
    ]
  }
}
```

**Expected Response from /payment/create:**

```json
{
  "payment_url": "https://app.xendit.co/web/invoices/...",
  "invoice_id": "61e06e67bff60a3c6edc98b4",
  "amount": 1065000
}
```

---

### Step 11: Complete Payment

**Frontend:**

1. After order creation, should redirect to Xendit payment page
2. OR see "Bayar Sekarang" still if Xendit URL not available

**Using Test Card:**

1. Click continue with Credit Card
2. Enter card: `4111 1111 1111 1111`
3. Exp: `12/25`
4. CVV: `123`
5. Fill name and email
6. Click "Pay"

**After Payment:**

1. Success page shows order confirmation
2. Can view order details
3. Can return to shop or view orders

---

### Step 12: Verify Backend Order Created

**API Test - Get Order:**

```bash
TOKEN="your_customer_token"
curl http://localhost:8000/api/orders \
  -H "Authorization: Bearer $TOKEN" | jq '.data[0]'
```

**Should return:**

```json
{
  "id": 1,
  "user_id": 2,
  "total_price": 1065000,
  "status": "pending",
  "items": [
    {"book_id": 1, "quantity": 10, ...},
    {"book_id": 2, "quantity": 1, ...}
  ]
}
```

**Note:** Status stays `pending` until Xendit webhook confirms payment

---

## Test Scenario 2: Admin Login Redirect

### Step 1: Admin Login

**Frontend:**

1. Go to `/login`
2. Enter email: `admin@kamarbaca.com`
3. Enter password: `password`
4. Click "Masuk"

**Expected:**

- ✅ Login succeeds
- ✅ Redirects to `/admin` (or `/admin/dashboard`)
- NOT to home page

**API Test:**

```bash
curl -s -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "credential": "admin@kamarbaca.com",
    "password": "password"
  }' | jq '.user.role'
```

**Expected:** `"admin"`

### Step 2: Verify Role in LocalStorage

**Browser DevTools → Application → LocalStorage:**

1. Find key: `kamarbaca_user`
2. Value should contain: `"role":"admin"`

**Example:**

```json
{
  "id": 1,
  "name": "Admin KamarBaca",
  "email": "admin@kamarbaca.com",
  "role": "admin",
  "created_at": "2026-03-11T13:06:43.000000Z"
}
```

---

## Test Scenario 3: Xendit Payment Status Webhook

### Manual Webhook Test

```bash
# Simulate Xendit webhook for paid order
curl -X POST http://localhost:8000/api/payment/webhook \
  -H "x-callback-token: yfsmjN0JPfqAgqrmPDTPZyUfUQ94NjTFlu0XZpSv7ZNn94Vk" \
  -H "Content-Type: application/json" \
  -d '{
    "id": "61e06e67bff60a3c6edc98b4",
    "external_id": "order-1-1234567890",
    "status": "PAID",
    "amount": 1065000,
    "paid_at": "2026-03-11T13:45:00Z"
  }'
```

**Expected Response:**

```json
{ "received": true }
```

### Verify Order Status Updated

```bash
TOKEN="customer_token"
curl http://localhost:8000/api/orders/1 \
  -H "Authorization: Bearer $TOKEN" | jq '.data.status'
```

**Expected:** `"paid"` (changed from `"pending"`)

---

## Troubleshooting Tests

### Issue: Login Always Redirects to Home

**Check:**

1. Open DevTools Network tab
2. Login
3. Check `/api/login` response has `user.role` field
4. If missing, run: `php artisan migrate:fresh --seed`

### Issue: Cart Disappears After Update

**Check:**

1. Open DevTools Network tab
2. Click quantity +/- button
3. Check `/api/cart/{id}` response contains all cart items
4. If response is incomplete, restart Laravel server

### Issue: Order Not Creating

**Check:**

1. Open DevTools Network tab
2. Click "Bayar Sekarang"
3. Check `/api/orders` request body has `items` array
4. Check response status (should be 200, not 422)
5. If 422: check items format `{"book_id": X, "quantity": Y}`

### Issue: Empty Selection Doesn't Block Checkout

**Check:**

1. In Chrome DevTools, go to Console
2. Login and navigate to `/keranjang`
3. Open `src/pages/Cart.vue` source
4. Verify `proceedToCheckout()` function has validation
5. If missing, restart frontend dev server (`npm run dev`)

### Issue: Payment Redirects Not Working

**Check:**

1. Verify `APP_URL` in backend `.env` is correct
2. Verify Xendit redirect URLs configured in `config/services.php`
3. Test with curl:

```bash
curl http://localhost:8000/api/payment/create \
  -H "Authorization: Bearer $TOKEN" \
  -d '{"order_id": 1}' | jq '.payment_url'
```

---

## Database Integrity Checks

### Check Cart Structure

```bash
./artisan tinker
>>> $user = User::find(2); // Customer
>>> $user->cart->items->map(fn($i) => ['id' => $i->id, 'book_id' => $i->book_id, 'qty' => $i->quantity]);
```

### Check Order Structure

```bash
>>> $order = Order::with('orderItems.book')->find(1);
>>> $order->total_price; // Should equal sum of items
>>> $order->orderItems->sum(fn($i) => $i->price * $i->quantity);
```

### Reset Database

```bash
./artisan migrate:fresh --seed
```

---

## Performance Testing

### Load Test Cart Operations

```bash
# Add 10 items rapidly
for i in {1..10}; do
  curl -s -X POST http://localhost:8000/api/cart \
    -H "Authorization: Bearer $TOKEN" \
    -H "Content-Type: application/json" \
    -d "{\"book_id\": 1, \"quantity\": 1}" &
done
```

**Expected:** All succeed, quantities merge to 10

---

## Security Tests

### Test Unauthorized Access

```bash
# Try to create order without login
curl -X POST http://localhost:8000/api/orders \
  -H "Content-Type: application/json" \
  -d '{"items": [{"book_id": 1, "quantity": 1}]}'
```

**Expected:** 401 Unauthorized

### Test CSRF Protection

```bash
# Try POST without token header (should pass for API)
curl -X POST http://localhost:8000/api/cart \
  -H "Content-Type: application/json" \
  -d '{"book_id": 1, "quantity": 1}'
```

**Expected:** 401 (no Authorization header)

---

## Final Checklist

Complete all tests below:

### Cart Operations

- [ ] Add item to cart
- [ ] Add same item again (merges)
- [ ] Update quantity (cart preserved)
- [ ] Delete item (cart preserved)
- [ ] Cart persists after page reload

### Checkout

- [ ] Select items
- [ ] Unselect items
- [ ] See selected total update
- [ ] Apply promo code
- [ ] Empty checkout shows error

### Payment

- [ ] Select payment method
- [ ] Create order with selected items
- [ ] See Xendit redirect
- [ ] Order status updates after webhook

### Admin

- [ ] Admin logs in
- [ ] Gets role = "admin"
- [ ] Redirects to /admin (or dashboard)
- [ ] Not redirected to home

### API Integrity

- [ ] Orders have correct total_price
- [ ] Orders have correct items list
- [ ] Cart items have book_id
- [ ] User has role field

---

## Success Criteria

✅ All tests pass  
✅ No console errors  
✅ No network 500 errors  
✅ All redirects correct  
✅ Data persists across pages  
✅ Calculations accurate  
✅ Validations working

---

**Happy Testing! 🚀**
