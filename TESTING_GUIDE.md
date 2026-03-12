# 🧪 Testing Guide - Kamarbaca Fixes

## Test Credentials

### Admin Account

- Email: `admin@kamarbaca.com`
- Password: `password123`
- Role: Admin
- Access: Admin Dashboard

### Customer Account

- Create via registration OR use any account with role = 'customer'
- Access: Shop, Cart, Orders, Profile

---

## Test Case 1: Admin Redirect ✅

### Steps

1. Open frontend (e.g., `http://localhost:3000/login`)
2. Enter credentials:
   - Email: `admin@kamarbaca.com`
   - Password: `password123`
3. Click "Masuk"

### Expected Result

- ✅ Redirects to `/admin/dashboard`
- ✅ Sees admin panel/navigation
- ✅ Toast notification: "Profil berhasil diperbarui!"

### If Failed

- Check browser console (F12) for errors
- Check Network tab for API responses
- Verify `auth.user.role === 'admin'` in localStorage

---

## Test Case 2: Add to Cart (Shopping Flow) ✅

### Prerequisites

- Logged in as customer (or create new account)
- At least one book exists in database

### Steps

1. Go to `/rak-buku` (Shop page)
2. Find a book card
3. Click "Tambah ke Keranjang" button
4. Check for success toast notification

### Expected Result

- ✅ Toast appears: "✅ '[Book Name]' ditambahkan ke keranjang!"
- ✅ Button changes to loading state briefly
- ✅ Can open cart and see item with quantity and price

### Test Quantity

1. Go to `/rak-buku/{book-id}` (Detail page)
2. Use +/- buttons to set quantity (e.g., 3)
3. Click "Tambah ke Keranjang"
4. Expected: Toast shows "(3x)" in the message

### If Failed

- Check console for JavaScript errors
- Network tab - POST /api/cart should return 200
- Response should have `data.items` array with book details
- Verify cart is persisting (check /api/cart GET)

---

## Test Case 3: Profile Update ✅

### Prerequisites

- Logged in as any user
- Avatar file ready (optional)

### Steps

#### Update Name/Email

1. Go to `/profile`
2. Click "Edit Profil" tab
3. Change "Nama Lengkap" field
4. Change "Email" field
5. Click "Simpan Perubahan"

#### Expected Result

- ✅ Toast appears: "✅ Profil berhasil diperbarui!"
- ✅ Fields update immediately
- ✅ Refresh page - changes persist
- ✅ Navbar shows updated name

### Update Avatar

1. In Profile page, click camera icon on avatar
2. Select image file (JPG/PNG/WEBP, < 2MB)
3. Preview appears below form
4. Click "Simpan Perubahan"

#### Expected Result

- ✅ Toast: "✅ Profil berhasil diperbarui!"
- ✅ Avatar image updates in sidebar
- ✅ Avatar displays correctly on refresh

### Change Password

1. Go to Profile "Edit Profil" section
2. Fill in:
   - Current Password: `password123` (or actual current)
   - Password Baru: `newpass123` (min 8 chars)
   - Konfirmasi: `newpass123`
3. Click "Ubah Password"

#### Expected Result

- ✅ Toast: "✅ Password berhasil diubah!"
- ✅ Fields clear after success
- ✅ Next login requires new password

### If Profile Update Failed

- Check "Informasi Akun" alert messages
- Network tab - POST /profile should have multipart form data
- Response should have `data.name`, `data.email`, `data.avatar`
- Verify localStorage `kamarbaca_user` updates

---

## Test Case 4: Error Handling

### Login Errors

1. Go to Login page
2. Leave email blank → "Email dan password harus diisi."
3. Leave password blank → Same message
4. Enter wrong email → "❌ Email atau password salah. Coba lagi."
5. Enter wrong password → Same message

### Cart Errors

1. Delete a book from database
2. Try adding that book to cart
3. Expected: "Buku tidak ditemukan."

### Profile Errors

1. Try using someone else's email (if multiple users exist)
2. Expected: Error message from server displayed
3. Try uploading >2MB image
4. Expected: Validation error message

---

## API Testing (with cURL)

### Test Add to Cart

```bash
curl -X POST http://localhost:8000/api/cart \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"book_id": 1, "quantity": 2}'
```

### Test Fetch Cart

```bash
curl -X GET http://localhost:8000/api/cart \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Test Profile Update

```bash
curl -X POST http://localhost:8000/api/profile \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -F "name=New Name" \
  -F "email=new@example.com" \
  -F "avatar=@/path/to/image.jpg"
```

### Get Auth Token

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@kamarbaca.com","password":"password123"}'
```

---

## Browser Console Checks

### Check Authentication State

```javascript
// In browser console
JSON.parse(localStorage.getItem("kamarbaca_user"));
// Should show: { id, name, email, role, avatar }

localStorage.getItem("kamarbaca_token");
// Should show a long token string
```

### Test Cart Store

```javascript
// In browser console
const { useCartStore } = await import("/src/stores/cart.js");
const cart = useCartStore();
console.log(cart.items); // Should show cart items
console.log(cart.totalItems); // Should show item count
console.log(cart.totalPrice); // Should show total
```

### Test Notifications

```javascript
// In browser console
const { useNotificationStore } = await import("/src/stores/notifications.js");
const notify = useNotificationStore();
notify.success("Test success!");
notify.error("Test error!");
notify.warning("Test warning!");
notify.info("Test info!");
// Should see 4 toasts appear
```

---

## Common Issues & Solutions

### Issue: "Admin redirect not working"

**Solution:**

1. Verify `auth.user.role === 'admin'` in console
2. Check database: `SELECT role FROM users WHERE id = ?`
3. Verify Login.vue has the redirect code
4. Try clearing localStorage: `localStorage.clear()` then login again

### Issue: "Cart items not showing"

**Solution:**

1. Check Network tab - GET /api/cart returns items?
2. Verify relationship: `Cart->items->book` are loaded
3. Check browser console: `cart.items` should be non-empty array
4. Try adding item again with fresh page load

### Issue: "Profile changes revert on refresh"

**Solution:**

1. Check Network tab - POST /profile response includes updated data?
2. Verify localStorage is updating: `JSON.parse(localStorage.getItem('kamarbaca_user'))`
3. Check if avatar path is correct: starts with `/storage/` or `http://`?
4. Try API directly with cURL to test backend

### Issue: "Toast notifications not appearing"

**Solution:**

1. Verify Toast.vue is imported in App.vue
2. Check console for import errors
3. Verify notification store is accessible: `useNotificationStore()`
4. Check CSS - toast might be hidden off-screen

---

## Performance Testing

### Cart Load Time

```javascript
console.time("addToCart");
await cart.addToCart(1);
console.timeEnd("addToCart");
// Should complete in < 500ms
```

### Profile Save Time

```javascript
console.time("saveProfile");
await api.post("/profile", formData);
console.timeEnd("saveProfile");
// Should complete in < 500ms
```

---

## Final Validation Checklist

- [ ] Admin login redirects to dashboard
- [ ] Customer login redirects to shop
- [ ] Can add books to cart from card view
- [ ] Can add books to cart from detail view
- [ ] Cart shows correct items and totals
- [ ] Can update profile name/email
- [ ] Can update profile avatar
- [ ] Can change password
- [ ] Error messages display for failed operations
- [ ] Toast notifications appear for all actions
- [ ] Changes persist on page refresh
- [ ] All error messages are user-friendly

---

## Notes for Team

1. **Notifications System**: Now integrated globally. Use `useNotificationStore()` in any component.
2. **Cart**: Both single and batch add formats supported at API level.
3. **Profile**: Changes immediately reflected in UI and localStorage.
4. **Error Messages**: All responses now include helpful, actionable messages.

---

**Last Updated:** March 11, 2026  
**Status:** All 3 issues resolved ✅
