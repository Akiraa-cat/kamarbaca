# Final Fixes Summary - Session 2

## Issues Fixed

### 1. ✅ AddToCart 500 Error - FIXED

**Problem:** Users got 500 error when adding items to cart

```
Error: Call to undefined method App\Models\User::cart()
```

**Root Cause:**

- `CartController` calls `auth()->user()->cart()` (singular)
- `User` model only had `carts()` method (plural)

**Solution:**

- Added `cart()` method to `User` model for one-to-one relationship
- Kept existing `carts()` method for backward compatibility

**File Changed:**

- `backend/app/Models/User.php`

**Code Added:**

```php
public function cart()
{
    return $this->hasOne(Cart::class);
}
```

---

### 2. ✅ Toast Notifications Stuck - FIXED

**Problem:** Toast notifications not auto-dismissing, stuck on screen

**Root Cause:**

- Used `Date.now()` as notification ID
- Multiple rapid notifications could get same ID
- Timeout wasn't triggered for duplicates

**Solution:**

- Switch from `Date.now()` to incremental counter
- Guaranteed unique IDs for each notification
- Increased error message duration to 6 seconds

**File Changed:**

- `frontend/src/stores/notifications.js`

**Code Changes:**

```javascript
// Before
const id = Date.now();

// After
let nextId = 1;
const id = nextId++; // Guaranteed unique
```

---

### 3. ✅ Login with Email/Name + Better Errors - FIXED

#### Backend Changes

**Problem:**

- Only accepted email field
- Generic "Invalid credentials" message
- Didn't distinguish between user not found vs wrong password

**Solution:**

- Changed to accept `credential` field (email OR name)
- Search user by both email and name
- Return specific error messages

**File Changed:**

- `backend/app/Http/Controllers/Api/AuthController.php`

**New Login Flow:**

```php
1. Validate that credential and password are provided
2. Search for user by email OR name
3. If not found → return "Akun tidak ditemukan dengan email atau nama tersebut."
4. If found but wrong password → return "Password yang Anda masukkan salah."
5. If correct → return token
```

#### Frontend Changes

**Problem:**

- Form only accepted email with email format validation
- No field for name-based login

**Solution:**

- Changed field from `email` to `credential` (type="text")
- Updated label: "Email" → "Email atau Nama"
- Updated placeholder: "kamu@example.com" → "Email atau nama kamu"

**Files Changed:**

- `frontend/src/pages/auth/Login.vue` (3 updates):
  1. Form label and input field
  2. Form object definition
  3. Error message handling

**Key Features:**

- Form data NOT cleared on login failure (user can retry)
- Shows specific error from backend
- Accepts flexible credential input

---

## Testing Checklist

- [ ] Add item to cart - verify no 500 error
- [ ] Toast appears and auto-closes after 3-6 seconds
- [ ] Login with email address
- [ ] Login with username
- [ ] Login with wrong password - see specific error message
- [ ] Login with non-existent account - see specific error message
- [ ] Failed login - form data preserved for retry

---

## Files Modified

| File                                                  | Changes                                       |
| ----------------------------------------------------- | --------------------------------------------- |
| `backend/app/Models/User.php`                         | Added `cart()` method                         |
| `backend/app/Http/Controllers/Api/AuthController.php` | Rewrote login() for flexible credential       |
| `frontend/src/stores/notifications.js`                | Fixed ID generation, increased error duration |
| `frontend/src/pages/auth/Login.vue`                   | Updated form structure and error handling     |

---

## Deployment Notes

1. **Backend:** Run migrations if needed (though model changes don't require DB changes)
2. **Frontend:** Clear browser cache to ensure new Vue files are loaded
3. **Testing:** Test all three fixes in order listed above
4. **Monitoring:** Watch for any new 500 errors in `storage/logs/laravel.log`
