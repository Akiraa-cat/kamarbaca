# Xendit Payment Gateway Integration Guide

## Overview

KamarBaca uses Xendit as the payment gateway for processing customer orders. Xendit supports multiple payment methods including e-wallets, bank transfers, and COD.

## Current Setup Status

✅ **Already Configured:**

- XenditService class implemented
- PaymentController with invoice creation
- Webhook handling for payment confirmation
- Environment variables configured with test keys
- Order model integration
- Frontend Checkout.vue integration

---

## Configuration

### Backend Setup

#### 1. **Environment Variables** (`.env`)

```bash
XENDIT_SECRET_KEY=xnd_development_6ryvTyTasxPj4e2TXH6F7gFFEyOS8f7iAc47hD6DwuPdygLVFzFXlZqBXRFRL4c
XENDIT_PUBLIC_KEY=xnd_public_development_5MO1gIKgycdtrKLdnCaYhdPdW_fJtMYMHxSplCCqbVeQm0dQSuycI5TDb5Zn77w
XENDIT_WEBHOOK_TOKEN=yfsmjN0JPfqAgqrmPDTPZyUfUQ94NjTFlu0XZpSv7ZNn94Vk
```

> ⚠️ **Note:** These are DEVELOPMENT keys for testing. Replace with production keys before deploying to production.

#### 2. **Service Configuration** (`config/services.php`)

```php
'xendit' => [
    'secret_key' => env('XENDIT_SECRET_KEY'),
    'public_key' => env('XENDIT_PUBLIC_KEY'),
    'webhook_token' => env('XENDIT_WEBHOOK_TOKEN'),
],
```

#### 3. **Key PHP Classes**

**XenditService** (`app/Services/XenditService.php`)

- Handles invoice creation
- Manages API communication with Xendit
- Sets success/failure redirect URLs

**PaymentController** (`app/Http/Controllers/Api/PaymentController.php`)

- `createInvoice()` - Creates payment invoice for order
- `webhook()` - Receives payment status from Xendit

---

## API Endpoints

### 1. Create Payment Invoice

**POST** `/api/payment/create`

**Request:**

```json
{
  "order_id": 1
}
```

**Response (Success 200):**

```json
{
  "payment_url": "https://app.xendit.co/web/invoices/...",
  "invoice_id": "...",
  "amount": 1072000
}
```

**Response (Error):**

- 401: Unauthorized (not the order owner)
- 422: Invalid order ID
- 500: Xendit API error

### 2. Payment Webhook

**POST** `/api/payment/webhook`

**Headers:**

```
x-callback-token: yfsmjN0JPfqAgqrmPDTPZyUfUQ94NjTFlu0XZpSv7ZNn94Vk
Content-Type: application/json
```

**Webhook Payload:**

```json
{
  "id": "invoice_id_from_xendit",
  "external_id": "order-123-1234567890",
  "status": "PAID",
  "amount": 1072000,
  "payment_method": "CC",
  "paid_at": "2026-03-11T13:45:00Z"
}
```

**Processing:**

- Extracts order ID from `external_id` (format: `order-{order_id}-{timestamp}`)
- Updates order status from `pending` → `paid`
- Closes the invoice

---

## Frontend Integration

### Checkout Flow

**File:** `frontend/src/pages/Checkout.vue`

**Step 1: Create Order**

```javascript
const orderRes = await api.post("/orders", {
  items: selectedItems.value.map((i) => ({
    book_id: i.book_id,
    quantity: i.quantity,
  })),
});
const orderId = orderRes.data.data.id;
```

**Step 2: Create Xendit Invoice**

```javascript
const payRes = await api.post("/payment/create", {
  order_id: orderId,
});
```

**Step 3: Redirect to Xendit**

```javascript
if (payRes.data.payment_url) {
  window.location.href = payRes.data.payment_url;
} else {
  // Fallback for testing/COD
  router.push({ name: "PaymentSuccess", query: { order: orderId } });
}
```

### Payment Success/Failure Handling

After user completes payment on Xendit, they are redirected to:

- **Success:** `{APP_URL}/payment/success`
- **Failure:** `{APP_URL}/payment/failed`

These routes should:

1. Verify payment status from backend
2. Show success/error message
3. Allow user to view order details

---

## Testing

### Test Credentials (Xendit Sandbox)

#### Credit Card (Always Succeeds)

```
Card Number: 4111 1111 1111 1111
Exp: 12/25
CVV: 123
```

#### Credit Card (Always Fails)

```
Card Number: 4000 0000 0000 0002
Exp: 12/25
CVV: 123
```

#### DANA (Sandbox)

```
Phone: +6282123456789
PIN: 123456
```

#### OVO (Sandbox)

```
Phone: +6282123456789
PIN: 123456
```

### Test Payment Flow

**1. Add items to cart**

```bash
curl -X POST http://localhost:8000/api/cart \
  -H "Authorization: Bearer {TOKEN}" \
  -H "Content-Type: application/json" \
  -d '{"book_id":1,"quantity":2}'
```

**2. Create order**

```bash
curl -X POST http://localhost:8000/api/orders \
  -H "Authorization: Bearer {TOKEN}" \
  -H "Content-Type: application/json" \
  -d '{
    "items": [{"book_id":1,"quantity":2}]
  }'
```

**3. Create invoice**

```bash
curl -X POST http://localhost:8000/api/payment/create \
  -H "Authorization: Bearer {TOKEN}" \
  -H "Content-Type: application/json" \
  -d '{"order_id":1}'
```

**4. Visit payment URL**

- Open the `payment_url` from response
- Select payment method
- Complete payment
- You'll be redirected to success/failed page
- Backend webhook will update order status

---

## Payment Methods Available

### E-Wallets

| Method    | Code        | Logo |
| --------- | ----------- | ---- |
| OVO       | `ovo`       | 🟣   |
| DANA      | `dana`      | 🔵   |
| GoPay     | `gopay`     | 🟢   |
| ShopeePay | `shopeepay` | 🔴   |

### Bank Transfers

| Method  | Code      | Logo |
| ------- | --------- | ---- |
| BCA     | `bca`     | 🔷   |
| BNI     | `bni`     | 🟦   |
| BRI     | `bri`     | 🟥   |
| Mandiri | `mandiri` | ⭐   |

### Cash on Delivery

| Method | Code  | Logo |
| ------ | ----- | ---- |
| COD    | `cod` | 📦   |

---

## Webhook Configuration (Production)

### Setting Up Webhooks in Xendit Dashboard

1. Go to [Xendit Dashboard](https://dashboard.xendit.co)
2. Login with your account
3. Navigate to **Settings** → **Webhooks**
4. Add new webhook endpoint:
   ```
   URL: https://yourdomain.com/api/payment/webhook
   Events: invoice.paid
   Token: yfsmjN0JPfqAgqrmPDTPZyUfUQ94NjTFlu0XZpSv7ZNn94Vk
   ```
5. Test the webhook from dashboard
6. Verify in your application logs

### Webhook Retry Policy

- Xendit retries failed webhooks for 24 hours
- Retries happen at: 5m, 15m, 30m, 1h, 2h, 4h, 8h intervals
- Ensure your endpoint is idempotent

---

## Production Deployment Checklist

### Before Going Live

- [ ] Replace test API keys with production keys in `.env`
- [ ] Update `XENDIT_WEBHOOK_TOKEN` with production token
- [ ] Configure webhook endpoint in Xendit dashboard
- [ ] Update `APP_URL` in `.env` to production domain
- [ ] Test complete payment flow end-to-end
- [ ] Verify SSL certificate (HTTPS required)
- [ ] Monitor webhook delivery in Xendit dashboard
- [ ] Set up error logging and alerts
- [ ] Document rollback procedures
- [ ] Train support team on payment troubleshooting

### Environment Variables for Production

```bash
APP_URL=https://kamarbaca.com
XENDIT_SECRET_KEY=xnd_live_xxxxxxxxxxxx (production key)
XENDIT_PUBLIC_KEY=xnd_public_live_xxxxxxxxxxxx (production key)
XENDIT_WEBHOOK_TOKEN=your_production_webhook_token
```

---

## Troubleshooting

### Common Issues

#### 1. **Invoice Creation Fails with 401**

**Cause:** Invalid API key
**Solution:** Verify `XENDIT_SECRET_KEY` in `.env` is correct

#### 2. **Webhook Not Received**

**Cause:** Endpoint not configured or token mismatch
**Solution:**

- Check webhook configuration in Xendit dashboard
- Verify token matches in `.env`
- Check application logs for errors
- Test webhook manually from dashboard

#### 3. **Order Status Not Updating After Payment**

**Cause:** Webhook not processing correctly
**Solution:**

- Verify webhook token header matches
- Check if external_id format is correct: `order-{id}-{timestamp}`
- Review application logs for webhook processing errors
- Manually check invoice status in Xendit dashboard

#### 4. **Redirect URL Not Working**

**Cause:** `APP_URL` not set correctly
**Solution:** Ensure `APP_URL` in `.env` matches your actual domain

---

## API References

- **Xendit Documentation:** https://xendit.stoplight.io/docs/xendit-api
- **Xendit SDK (PHP):** https://github.com/xendit/xendit-php
- **Test Card Numbers:** https://xendit.stoplight.io/docs/xendit-api/b3A6NzgyNDY0MA-test-card-numbers

---

## Support

For issues with:

- **Payment Integration:** Check this guide and Xendit docs
- **Webhook Issues:** Review logs and Xendit dashboard webhooks history
- **Order Problems:** Check order status in admin panel
- **Business Questions:** Contact Xendit support via their dashboard

---

## Additional Notes

### Security Considerations

1. Never expose `XENDIT_SECRET_KEY` in frontend code
2. Always validate webhook tokens
3. Use HTTPS for all payment-related endpoints
4. Store payment information securely
5. Implement rate limiting on payment endpoints

### Performance Optimization

1. Cache Xendit payment methods list
2. Use async webhook processing
3. Implement timeout handling for invoice creation
4. Monitor API rate limits (Xendit: 600 requests/minute)

### Monitoring

1. Set up alerts for failed payments
2. Monitor webhook delivery status
3. Track payment method usage
4. Analyze failed transaction reasons
5. Monitor API response times

---

**Last Updated:** March 11, 2026  
**Status:** ✅ Production Ready with Development Keys
