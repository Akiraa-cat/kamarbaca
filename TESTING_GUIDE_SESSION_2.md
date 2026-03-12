# Testing Guide - Session 2 Bug Fixes

## Quick Start

**Frontend:** http://localhost:5174 (or 5173)
**Backend:** http://localhost:8000/api
**Database:** Check `.env` for database config

---

## Test Cases

### 1. Login & Authentication ✅

#### Test 1.1: Login with Email

```
1. Navigate to /login
2. Enter: "kamu@example.com" (use existing account email)
3. Enter password
4. Click "Masuk"
5. Expected: Redirect to home page, no blank screen
6. Check: Cart badge appears in Navbar (if cart has items)
```

#### Test 1.2: Login with Username

```
1. Navigate to /login
2. Enter: "nama_pengguna" (use existing account username)
3. Enter password
4. Click "Masuk"
5. Expected: Redirect to home page, no blank screen
```

#### Test 1.3: Invalid Credential

```
1. Navigate to /login
2. Enter: "wrong@email.com"
3. Enter: "wrongpassword"
4. Click "Masuk"
5. Expected Error: "Akun tidak ditemukan dengan email atau nama tersebut."
6. Check: Error message stays visible
7. Check: Form data preserved (can try again)
```

#### Test 1.4: Wrong Password

```
1. Navigate to /login
2. Enter: "kamu@example.com" (existing account)
3. Enter: "wrongpassword"
4. Click "Masuk"
5. Expected Error: "Password yang Anda masukkan salah."
6. Check: Error message stays visible
7. Check: Form data preserved
```

#### Test 1.5: Admin Login

```
1. Navigate to /login
2. Enter: admin email/name
3. Enter: admin password
4. Click "Masuk"
5. Expected: Redirect to /admin (admin dashboard)
6. Check: Should see admin panels (Kelola Buku, etc.)
```

---

### 2. Cart Functionality ✅

#### Test 2.1: Add to Cart

```
1. Login as customer
2. Navigate to /rak-buku
3. Click "Add to Cart" on any book
4. Expected: Toast notification (should appear)
5. Expected: Cart counter updates in Navbar
6. Navigate to /keranjang
7. Expected: Item appears in cart with correct price and quantity
```

#### Test 2.2: Multiple Items

```
1. Add 3 different books to cart
2. Navigate to /keranjang
3. Expected: All 3 items show with correct prices
4. Expected: Cart counter shows "3"
5. Expected: Subtotal calculation is correct
```

#### Test 2.3: Update Quantity

```
1. In cart, change quantity of item
2. Expected: Price updates automatically
3. Expected: Cart counter updates
4. Expected: Subtotal updates
```

#### Test 2.4: Remove Item

```
1. In cart, click remove button
2. Expected: Item disappears
3. Expected: Cart counter decreases
4. Expected: Subtotal recalculates
```

#### Test 2.5: Cart Persistence

```
1. Add items to cart
2. Refresh page
3. Expected: Items still in cart
4. Logout
5. Login again
6. Expected: Items still in cart
```

---

### 3. Toast Notifications ⏳

#### Test 3.1: Toast Auto-Close

```
1. Add item to cart
2. Toast appears in top-right
3. Expected: Toast disappears after ~3 seconds (success) or ~6 seconds (error)
4. Repeat: Try multiple toasts
5. Expected: Each toast closes on its own timeline
```

#### Test 3.2: Toast Manual Close

```
1. Add item to cart
2. Toast appears
3. Click X button on toast
4. Expected: Toast closes immediately
5. No other toasts affected
```

#### Test 3.3: Multiple Toasts

```
1. Add 3 items quickly
2. Expected: All 3 toasts appear
3. Expected: Each closes on its timer
4. OR click X on one
5. Expected: Only that toast closes
```

#### Test 3.4: Error Toast

```
1. Try invalid login
2. Error message shown
3. Try again, add item to cart
4. Expected: Error toast (6s duration) and success toast (3s) both work
```

---

### 4. Error Messages ✅

#### Test 4.1: Error Persistence

```
1. Login with wrong password
2. Read error message: "Password yang Anda masukkan salah."
3. Don't click anything
4. Wait 10 seconds
5. Expected: Error message STILL visible (not auto-dismissed)
```

#### Test 4.2: Error Clear on Success

```
1. Login with wrong password
2. Error message appears
3. Correct password and login
4. Expected: Redirect to home
5. Expected: Error message cleared
```

#### Test 4.3: Form Data Preservation

```
1. Enter email: "test@example.com"
2. Enter wrong password
3. Click "Masuk"
4. Error message appears
5. Expected: Email field still shows "test@example.com"
6. Expected: Password field is empty (cleared)
7. Fix password and try again
```

---

### 5. Database Verification

#### Check Database Directly

```sql
-- Check cart items added
SELECT c.id, c.user_id, ci.id as item_id, ci.book_id, ci.quantity
FROM carts c
LEFT JOIN cart_items ci ON c.id = ci.cart_id
WHERE c.user_id = 1
ORDER BY c.created_at DESC;

-- Check orders created
SELECT o.id, o.user_id, o.status, o.total, COUNT(oi.id) as item_count
FROM orders o
LEFT JOIN order_items oi ON o.id = oi.order_id
WHERE o.user_id = 1
GROUP BY o.id
ORDER BY o.created_at DESC;
```

---

### 6. Browser Console Check

#### Expected: No Errors

- Open DevTools (F12)
- Go to Console tab
- Add to cart, login, navigate
- Expected: No red error messages
- Expected: No "Uncaught TypeError" or similar

#### Watch For:

```
❌ "TypeError: items.value.reduce is not a function"
❌ "items.value is null"
❌ "Cannot read property 'items' of undefined"
✅ Normal logs and warnings are OK
```

---

## Regression Testing

### Must Not Break

- [ ] Home page still loads
- [ ] Book list still loads
- [ ] Book detail still loads
- [ ] Register still works
- [ ] Forgot password page accessible
- [ ] Profile page works
- [ ] Orders page works
- [ ] Navigation links work

---

## Performance Notes

- Cart load time: <500ms expected
- Login redirect: <2s expected
- Toast animation: 0.3s smooth
- No major lag when adding items

---

## Known Limitations

1. **Xendit Integration:** Not yet implemented
2. **Toast on Mobile:** Test on phone/tablet too
3. **Old Browser:** Test on older browsers if needed
4. **Network**: Test on slow connections

---

## Debugging Tips

### If Cart Still Blank

```javascript
// In browser console:
const store = JSON.parse(localStorage.getItem("kamarbaca_user"));
console.log(store); // Check if logged in

// Check API response
fetch("http://localhost:8000/api/cart", {
  headers: {
    Authorization: "Bearer " + localStorage.getItem("kamarbaca_token"),
  },
})
  .then((r) => r.json())
  .then((d) => console.log(d));
```

### If Login Fails

```javascript
// Check stored credentials
localStorage.getItem("kamarbaca_token");
localStorage.getItem("kamarbaca_user");

// Watch network tab (F12 > Network)
// Check POST /api/login request/response
```

### If Toast Stuck

```javascript
// In console:
// Try to clear notifications
const pinia = window.__PINIA__; // Depends on setup
const store = pinia.state.notifications;
store.notifications = [];
```

---

## Deployment Checklist

Before going live:

- [ ] All tests pass locally
- [ ] No console errors
- [ ] Cart items save to DB
- [ ] No 500 errors in Laravel logs
- [ ] Database migrations run successfully
- [ ] `.env` files configured (FRONTEND & BACKEND)
- [ ] API URL correct in frontend
- [ ] Clear browser cache
- [ ] Test on multiple browsers
- [ ] Test on mobile devices
