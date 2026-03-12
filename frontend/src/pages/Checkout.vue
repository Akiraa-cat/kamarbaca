<template>
  <div>
    <Navbar />
    <main class="page-content">
      <div class="section-container">
        <CheckoutStepper :steps="steps" current-step="payment" class="stepper-bar" />

        <div class="checkout-layout">
          <!-- Left Column -->
          <div class="checkout-left">

            <!-- Alamat Pengiriman -->
            <section class="checkout-card">
              <div class="card-header">
                <h3 class="card-title">Alamat Pengiriman</h3>
                <router-link to="/profile?tab=addresses" class="link-btn">Kelola Alamat</router-link>
              </div>

              <!-- Loading state -->
              <div v-if="isLoadingAddresses" class="loading-addresses">
                <p>Memuat alamat...</p>
              </div>

              <!-- No addresses state -->
              <div v-else-if="addresses.length === 0" class="no-addresses">
                <p>Belum ada alamat.</p>
                <router-link to="/profile?tab=addresses" class="btn-small">Tambah Alamat</router-link>
              </div>

              <!-- Address list -->
              <div v-else class="addresses-list">
                <div
                  v-for="addr in addresses"
                  :key="addr.id"
                  class="address-item"
                  :class="{ active: selectedAddressId === addr.id }"
                  @click="selectedAddressId = addr.id"
                  style="cursor: pointer;"
                >
                  <div class="address-dot" :class="{ secondary: selectedAddressId !== addr.id }">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                    </svg>
                  </div>
                  <div class="address-body">
                    <div class="address-name-row">
                      <span class="address-name">{{ addr.recipient_name }}</span>
                      <span v-if="addr.is_primary" class="badge badge-utama" style="font-size: 0.65rem; padding: 0.1rem 0.5rem;">Utama</span>
                    </div>
                    <p class="address-phone">{{ addr.phone_number }}</p>
                    <p class="address-detail">{{ addr.street_address }}, {{ addr.district }}, {{ addr.city }}, {{ addr.province }} {{ addr.postal_code }}</p>
                  </div>
                </div>
              </div>

              <!-- Selected address summary -->
              <div v-if="selectedAddress" class="address-summary">
                <p style="font-weight: 500; margin-bottom: 0.5rem;">Pengiriman ke:</p>
                <p style="margin: 0; color: var(--color-text-secondary); font-size: 0.9rem;">{{ selectedAddress.recipient_name }} • {{ selectedAddress.phone_number }}</p>
                <p style="margin: 0; color: var(--color-text-secondary); font-size: 0.9rem;">{{ selectedAddress.street_address }}, {{ selectedAddress.district }}, {{ selectedAddress.city }}</p>
              </div>
            </section>

          </div>

          <!-- Right: Summary -->
          <aside class="checkout-summary">
            <h3 class="summary-title">Nota Pesanan</h3>

            <div class="summary-items">
              <div v-for="item in selectedItems" :key="item.id" class="summary-item">
                <div class="sum-item-cover">
                  <img v-if="item.book?.cover_image" :src="item.book.cover_image" :alt="item.book.title" />
                  <div v-else class="sum-cover-ph" />
                </div>
                <div class="sum-item-info">
                  <p class="sum-item-title">{{ item.book?.title }}</p>
                  <p class="sum-item-meta">{{ item.quantity }}x</p>
                </div>
                <span class="sum-item-price">{{ formatPrice(item.book?.price * item.quantity) }}</span>
              </div>
            </div>

            <div class="summary-divider" />

            <div class="summary-rows">
              <div class="summary-row">
                <span>Subtotal ({{ selectedItems.length }} Buku)</span>
                <span>{{ formatPrice(selectedTotal) }}</span>
              </div>
              <div class="summary-row">
                <span>Diskon</span>
                <span class="discount-val">{{ checkout.discountAmount > 0 ? '- ' + formatPrice(checkout.discountAmount) : 'Rp0' }}</span>
              </div>
              <div class="summary-row">
                <span>Pengiriman</span>
                <span text-green-200>Gratis Ongkir</span>
              </div>
              <div class="summary-row">
                <span>Biaya</span>
                <span>Rp0</span>
              </div>
            </div>

            <div class="summary-divider" />

            <div class="summary-total">
              <span>Total</span>
              <!-- <span class="total-val">{{ formatPrice(selectedTotal - checkout.discountAmount + 7000) }}</span> -->
              <span class="total-val">{{ formatPrice(selectedTotal - checkout.discountAmount) }}</span>
            </div>

            <button class="btn-primary" style="width: 100%; margin-top: 1.25rem; justify-content: center;" @click="handleCheckout" :disabled="isProcessing">
              <span v-if="isProcessing">Memproses...</span>
              <span v-else>Bayar Sekarang</span>
            </button>
          </aside>
        </div>
      </div>
    </main>
    <Footer />
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import Navbar          from '@/components/common/Navbar.vue'
import Footer          from '@/components/common/Footer.vue'
import CheckoutStepper from '@/components/common/CheckoutStepper.vue'
import { useCartStore }     from '@/stores/cart'
import { useCheckoutStore } from '@/stores/checkout'
import { useNotificationStore } from '@/stores/notifications'
import api from '@/services/api'

const cart            = useCartStore()
const checkout        = useCheckoutStore()
const notifications   = useNotificationStore()
const router          = useRouter()
const isProcessing    = ref(false)
const isLoadingAddresses = ref(false)
const addresses       = ref([])
const selectedAddressId = ref(null)

// Fetch user addresses
async function fetchAddresses() {
  try {
    isLoadingAddresses.value = true
    const res = await api.get('/addresses')
    addresses.value = res.data.data || []
    
    // Set first address as default, or primary address
    if (addresses.value.length > 0) {
      const primaryAddress = addresses.value.find(a => a.is_primary)
      selectedAddressId.value = primaryAddress?.id || addresses.value[0].id
    }
  } catch (error) {
    console.error('Failed to fetch addresses:', error)
    notifications.error('Gagal memuat alamat. Silahkan refresh halaman.')
  } finally {
    isLoadingAddresses.value = false
  }
}

// Get selected address
const selectedAddress = computed(() => {
  return addresses.value.find(a => a.id === selectedAddressId.value)
})

// Get selected items from cart
const selectedItems = computed(() => {
  if (checkout.selectedItemIds.length === 0) {
    return cart.items
  }
  return cart.items.filter(item => checkout.selectedItemIds.includes(item.id))
})

// Calculate totals based on selected items
const selectedTotal = computed(() => {
  return selectedItems.value.reduce((sum, item) => sum + (item.book?.price || 0) * item.quantity, 0)
})

const steps = [
  { key: 'cart',    label: 'Keranjang' },
  { key: 'payment', label: 'Pembayaran' },
  { key: 'done',    label: 'Selesai' },
]

onMounted(() => {
  fetchAddresses()
})

function formatPrice(p) {
  return 'Rp' + Number(p || 0).toLocaleString('id-ID')
}

async function handleCheckout() {
  if (selectedItems.value.length === 0) {
    notifications.error('Tidak ada item yang dipilih untuk checkout')
    return
  }
  
  isProcessing.value = true
  try {
    // 1. Create order with only selected items + discount info
    const orderPayload = {
      items: selectedItems.value.map(i => ({
        book_id: i.book_id,
        quantity: i.quantity
      })),
      discount_amount: checkout.discountAmount,
      promo_code: checkout.promoCode
    }
    
    const orderRes = await api.post('/orders', orderPayload)
    const orderId = orderRes.data.data.id

    // 2. Create Xendit invoice with discount info
    const payRes = await api.post('/payment/create', { order_id: orderId, discount_amount: checkout.discountAmount })

    // 3. Redirect to Xendit payment URL
    if (payRes.data.payment_url) {
      window.location.href = payRes.data.payment_url
    } else {
      router.push({ name: 'PaymentSuccess', query: { order: orderId } })
    }
  } catch (e) {
    console.error('Checkout error:', e)
    const errorData = e.response?.data
    let message = 'Gagal membuat pesanan. Coba lagi.'
    
    if (errorData?.message) {
      message = errorData.message
    } else if (errorData?.errors) {
      message = Object.values(errorData.errors).flat().join(', ')
    }
    
    notifications.error(message)
  } finally {
    isProcessing.value = false
  }
}
</script>

<style scoped>
.page-content { padding: 2.5rem 0 5rem; }
.stepper-bar  { margin-bottom: 2.5rem; }
.checkout-layout {
  display: grid;
  grid-template-columns: 1fr 340px;
  gap: 1.75rem;
  align-items: start;
}
.checkout-left  { display: flex; flex-direction: column; gap: 1.25rem; }
.checkout-card {
  background: white;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-lg);
  padding: 1.5rem;
}
.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.25rem;
}
.card-title {
  font-family: var(--font-display);
  font-size: 0.975rem;
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0;
}
.link-btn {
  font-size: 0.8rem;
  color: var(--color-accent);
  font-weight: 600;
  background: none;
  border: none;
  cursor: pointer;
  font-family: var(--font-display);
  transition: opacity 0.15s;
}
.link-btn:hover { opacity: 0.75; }

/* Address */
.loading-addresses, .no-addresses {
  padding: 1.5rem;
  text-align: center;
  color: var(--color-text-secondary);
}
.loading-addresses p, .no-addresses p {
  margin: 0 0 1rem;
  font-size: 0.9rem;
}
.btn-small {
  display: inline-block;
  padding: 0.5rem 1rem;
  background: var(--color-accent);
  color: white;
  border-radius: var(--radius-md);
  text-decoration: none;
  font-size: 0.85rem;
  font-weight: 500;
  transition: opacity 0.15s;
}
.btn-small:hover { opacity: 0.85; }

.addresses-list { display: flex; flex-direction: column; gap: 0.6rem; }
.address-item {
  display: flex;
  gap: 0.75rem;
  padding: 0.875rem 1rem;
  border: 1.5px solid var(--color-border);
  border-radius: var(--radius-md);
  cursor: pointer;
  transition: border-color 0.15s, background-color 0.15s;
}
.address-item.active {
  border-color: var(--color-accent);
  background-color: var(--color-accent-light);
}
.address-summary {
  padding: 1rem;
  background: var(--color-bg-secondary);
  border-radius: var(--radius-md);
  margin-top: 1rem;
  border-left: 3px solid var(--color-accent);
}
.address-dot {
  width: 28px; height: 28px;
  background: var(--color-accent);
  color: white;
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  flex-shrink: 0;
  margin-top: 2px;
}
.address-dot.secondary { background: var(--color-primary); }
.address-name-row { display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.2rem; }
.address-name {
  font-family: var(--font-display);
  font-size: 0.875rem;
  font-weight: 600;
  color: var(--color-text-primary);
}
.address-phone  { font-size: 0.78rem; color: var(--color-text-muted); margin: 0 0 0.2rem; }
.address-detail { font-size: 0.78rem; color: var(--color-text-secondary); margin: 0; }
.address-add-row { display: flex; gap: 0.5rem; margin-top: 0.75rem; }
.address-add-hint { font-size: 0.72rem; color: var(--color-text-muted); margin: 0.4rem 0 0; }

/* Payments */
.payment-group-label {
  font-size: 0.7rem;
  font-weight: 700;
  color: var(--color-text-muted);
  letter-spacing: 0.06em;
  margin: 0.75rem 0 0.5rem;
}
.payment-methods-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 0.5rem;
}
.payment-option {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.3rem;
  padding: 0.6rem;
  border: 1.5px solid var(--color-border);
  border-radius: var(--radius-md);
  cursor: pointer;
  transition: border-color 0.15s, background-color 0.15s;
}
.payment-option input { display: none; }
.payment-option:has(input:checked) {
  border-color: var(--color-accent);
  background: var(--color-accent-light);
}
.payment-logo-box {
  width: 100%; height: 36px;
  display: flex; align-items: center; justify-content: center;
  background: var(--color-bg);
  border-radius: var(--radius-sm);
}
.payment-logo { max-height: 28px; max-width: 80px; object-fit: contain; }
.payment-name-text { font-size: 0.8rem; font-weight: 700; color: var(--color-text-secondary); }
.payment-label { font-size: 0.7rem; text-align: center; color: var(--color-text-muted); }
.payment-option-full {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  padding: 0.75rem 1rem;
  border: 1.5px solid var(--color-border);
  border-radius: var(--radius-md);
  cursor: pointer;
  font-size: 0.85rem;
  color: var(--color-text-secondary);
}
.payment-option-full input { accent-color: var(--color-accent); }

/* Summary */
.checkout-summary {
  background: white;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-lg);
  padding: 1.5rem;
  position: sticky;
  top: 80px;
}
.summary-title {
  font-family: var(--font-display);
  font-size: 1rem;
  font-weight: 700;
  margin: 0 0 1rem;
}
.summary-items { display: flex; flex-direction: column; gap: 0.6rem; }
.summary-item { display: flex; align-items: center; gap: 0.6rem; }
.sum-item-cover {
  width: 40px; height: 50px;
  border-radius: 4px;
  overflow: hidden;
  flex-shrink: 0;
  background: var(--color-bg);
}
.sum-item-cover img { width: 100%; height: 100%; object-fit: cover; }
.sum-cover-ph { width: 100%; height: 100%; background: #e8e3db; }
.sum-item-info { flex: 1; min-width: 0; }
.sum-item-title { font-size: 0.78rem; font-weight: 600; color: var(--color-text-primary); margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.sum-item-meta  { font-size: 0.7rem; color: var(--color-text-muted); margin: 0; }
.sum-item-price { font-size: 0.8rem; font-weight: 700; color: var(--color-accent); white-space: nowrap; }
.summary-divider { height: 1px; background: var(--color-border); margin: 1rem 0; }
.summary-rows { display: flex; flex-direction: column; gap: 0.6rem; }
.summary-row { display: flex; justify-content: space-between; font-size: 0.82rem; color: var(--color-text-secondary); }
.discount-val { color: var(--color-accent); }
.summary-total { display: flex; justify-content: space-between; align-items: center; }
.summary-total span:first-child { font-family: var(--font-display); font-weight: 600; }
.total-val { font-family: var(--font-display); font-size: 1.1rem; font-weight: 700; color: var(--color-accent); }

@media (max-width: 900px) {
  .checkout-layout { grid-template-columns: 1fr; }
  .checkout-summary { position: static; }
}
</style>