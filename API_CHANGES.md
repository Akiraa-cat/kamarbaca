# 🔌 API Documentation - Cart Endpoint

## CartController Changes

### Store (Add to Cart)

**Endpoint:** `POST /api/cart`  
**Authentication:** Required (Sanctum)  
**Content-Type:** `application/json`

#### Request Format (BOTH supported)

**Format 1: Single Item (from Frontend)**

```json
{
  "book_id": 1,
  "quantity": 2
}
```

**Format 2: Multiple Items (Batch)**

```json
{
  "items": [
    { "book_id": 1, "quantity": 2 },
    { "book_id": 3, "quantity": 1 }
  ]
}
```

#### Response

```json
{
  "data": {
    "id": 1,
    "user_id": 1,
    "items": [
      {
        "id": 5,
        "cart_id": 1,
        "quantity": 2,
        "book": {
          "id": 1,
          "title": "Book Title",
          "author": "Author Name",
          "price": 50000,
          "stock": 10,
          "cover_image": "path/to/image.jpg"
        }
      }
    ],
    "created_at": "2026-03-11T12:00:00Z"
  }
}
```

#### Error Responses

```json
// 404 - Book not found
{ "message": "Not Found" }

// 422 - Validation error
{ "message": "The given data was invalid." }

// 500 - Server error
{ "message": "Server error" }
```

---

## Profile Controller Changes

### Update Profile

**Endpoint:** `POST /api/profile`  
**Authentication:** Required (Sanctum)  
**Content-Type:** `multipart/form-data`

#### Request

```
name: string (required)
email: string (required, unique except current user)
avatar: file (optional, image/jpeg|png|webp, max 2MB)
```

#### Response

```json
{
  "message": "Profil berhasil diperbarui.",
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "customer",
    "avatar": "avatars/filename.jpg"
  }
}
```

### Change Password

**Endpoint:** `POST /api/profile/password`  
**Authentication:** Required (Sanctum)  
**Content-Type:** `application/json`

#### Request

```json
{
  "current_password": "oldpassword123",
  "password": "newpassword123",
  "password_confirmation": "newpassword123"
}
```

#### Response

```json
{
  "message": "Password berhasil diubah."
}
```

#### Error Response (Wrong current password)

```json
{
  "message": "Password lama tidak sesuai."
}
```

---

## Frontend Store Changes

### Cart Store (stores/cart.js)

#### addToCart(bookId, quantity = 1)

```javascript
// Single book
await cart.addToCart(1); // quantity: 1
await cart.addToCart(1, 3); // quantity: 3

// Returns: response data
// Throws: axios error
```

#### How it works:

1. Sends `{ book_id: bookId, quantity }` to backend
2. Backend creates CartItem with updateOrCreate (merges if exists)
3. Fetches updated cart to sync with frontend
4. Returns response

#### Error Handling:

```javascript
try {
  await cart.addToCart(bookId, quantity);
  notify.success("✅ Added to cart!");
} catch (e) {
  // e.response.status: 404, 422, 500, etc
  // e.response.data.message: "Book not found", etc
  notify.error(`❌ ${e.response.data.message}`);
}
```

---

## Database Schema

### cart_items table

```sql
CREATE TABLE cart_items (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  cart_id BIGINT NOT NULL,
  book_id BIGINT NOT NULL,
  quantity INT NOT NULL,
  FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE CASCADE,
  FOREIGN KEY (book_id) REFERENCES books(id)
);
```

### users table (avatar field)

```sql
ALTER TABLE users ADD COLUMN avatar VARCHAR(255) NULLABLE;
```

---

## Usage Examples

### JavaScript Frontend

**Add to Cart:**

```javascript
import { useCartStore } from "@/stores/cart";
import { useNotificationStore } from "@/stores/notifications";

const cart = useCartStore();
const notify = useNotificationStore();

async function addBook(bookId) {
  try {
    await cart.addToCart(bookId, 1);
    notify.success("✅ Added to cart!");
  } catch (error) {
    notify.error("Failed to add to cart");
  }
}
```

**Update Profile:**

```javascript
const formData = new FormData();
formData.append("name", "New Name");
formData.append("email", "new@email.com");
if (avatarFile) formData.append("avatar", avatarFile);

try {
  const response = await api.post("/profile", formData, {
    headers: { "Content-Type": "multipart/form-data" },
  });
  auth.user = response.data.data;
  notify.success("✅ Profile updated!");
} catch (error) {
  notify.error(error.response.data.message);
}
```

---

## PHP Backend

**Cart Model:**

```php
class Cart extends Model {
  public function addItems($items) {
    foreach ($items as $item) {
      CartItem::updateOrCreate(
        ['cart_id' => $this->id, 'book_id' => $item['book_id']],
        ['quantity' => $item['quantity']]
      );
    }
  }
}
```

**CartController:**

```php
public function store(Request $request) {
  $cart = auth()->user()->cart()->with('items.book')->firstOrCreate();

  // Support both formats
  $items = $request->input('items');
  if (!is_array($items) || !isset($items[0])) {
    $items = [[
      'book_id' => $request->input('book_id'),
      'quantity' => $request->input('quantity', 1)
    ]];
  }

  $cart->addItems($items);
  return new CartResource($cart);
}
```

---

## Troubleshooting

### Cart items not appearing after add

- Check browser console for errors
- Verify user is authenticated (token in localStorage)
- Check Network tab - POST /api/cart should return 200 with cart items

### Profile not saving

- Ensure all required fields (name, email) are provided
- Check if email is unique (not already taken)
- Avatar file must be image and < 2MB
- Check Network tab for error response

### Admin redirect not working

- Verify user.role === 'admin' in localStorage
- Check browser console for router errors
- Clear browser cache and try again
