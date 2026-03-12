<template>
  <div>
    <Navbar />
    <main class="page-content">
      <div class="section-container">
        <!-- Stepper -->
        <CheckoutStepper :steps="checkoutSteps" current-step="cart" class="stepper-bar" />

        <h1 class="page-title">Keranjang Belanja</h1>

        <div v-if="cart.loading" class="loading-state">
          <div v-for="n in 2" :key="n" class="item-skeleton" />
        </div>

        <div v-else-if="cart.items.length === 0" class="empty-cart">
          <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" opacity="0.25">
            <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
            <line x1="3" y1="6" x2="21" y2="6"/>
            <path d="M16 10a4 4 0 01-8 0"/>
          </svg>
          <h3>Keranjangmu masih kosong</h3>
          <p>Yuk, mulai temukan buku yang pas buat kamu</p>
          <RouterLink to="/rak-buku" class="btn-primary" style="margin-top: 1.25rem;">
            Jelajahi Buku
          </RouterLink>
        </div>

        <div v-else class="cart-layout">
          <!-- Items -->
          <div class="cart-items-col">
            <!-- Select All / Deselect All -->
            <div class="select-all-row">
              <label class="select-all-checkbox">
                <input 
                  type="checkbox" 
                  :checked="selectedItems.length === cart.items.length && cart.items.length > 0"
                  @change="toggleSelectAll"
                />
                <span>{{ selectedItems.length === cart.items.length && cart.items.length > 0 ? 'Hapus semua pilihan' : 'Pilih semua' }}</span>
              </label>
            </div>

            <CartItem
              v-for="item in cart.items"
              :key="item.id"
              :item="item"
              :selected="selectedItems.includes(item.id)"
              :loading="loadingItem === item.id"
              @update="handleUpdate"
              @remove="handleRemove"
              @select="handleSelectItem"
            />
          </div>

          <!-- Summary Panel -->
          <aside class="cart-summary">
            <h3 class="summary-title">Nota Pesanan</h3>

            <div class="summary-rows">
              <div class="summary-row">
                <span>Subtotal ({{ selectedItems.length }} item dipilih)</span>
                <span>{{ formatPrice(calculateSelectedTotal()) }}</span>
              </div>
              <div class="summary-row">
                <span>Ongkos Kirim</span>
                <span class="text-muted">Dihitung saat checkout</span>
              </div>
              <div class="summary-row">
                <span>Diskon</span>
                <span class="discount-val">{{ discount > 0 ? '- ' + formatPrice(discount) : 'Rp0' }}</span>
              </div>
            </div>

            <div class="summary-divider" />

            <div class="summary-total">
              <span>Total</span>
              <span class="total-val">{{ formatPrice(calculateSelectedTotal() - discount) }}</span>
            </div>

            <button
              class="btn-primary"
              style="width: 100%; margin-top: 1.25rem; justify-content: center;"
              @click="() => { if (proceedToCheckout()) router.push('/pembayaran') }"
            >
              Lanjut ke Pembayaran
            </button>

            <!-- Promo Code -->
            <div class="promo-section">
              <h4 class="promo-title">Kode Promo</h4>
              <div class="promo-input-row">
                <input
                  v-model="promoCode"
                  type="text"
                  class="input-field"
                  placeholder="Masukkan kode promo"
                  style="border-radius: var(--radius-md) 0 0 var(--radius-md);"
                />
                <button class="promo-btn" @click="applyPromo">Pakai</button>
              </div>
              <p v-if="promoMsg" :class="['promo-msg', promoMsg.type]">{{ promoMsg.text }}</p>
            </div>
          </aside>
        </div>
      </div>
    </main>
    <Footer />
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import Navbar          from '@/components/common/Navbar.vue'
import Footer          from '@/components/common/Footer.vue'
import CartItem        from '@/components/cart/CartItem.vue'
import CheckoutStepper from '@/components/common/CheckoutStepper.vue'
import { useCartStore }     from '@/stores/cart'
import { useCheckoutStore } from '@/stores/checkout'
import { useNotificationStore } from '@/stores/notifications'

const cart              = useCartStore()
const checkout          = useCheckoutStore()
const notifications     = useNotificationStore()
const router            = useRouter()
const loadingItem       = ref(null)
const promoCode         = ref('')
const promoMsg          = ref(null)
const discount          = ref(0)
const selectedItems     = ref([])  // Track selected item IDs

const checkoutSteps = [
  { key: 'cart',     label: 'Keranjang' },
  { key: 'payment',  label: 'Pembayaran' },
  { key: 'done',     label: 'Selesai' },
]

function formatPrice(price) {
  return 'Rp' + Number(price || 0).toLocaleString('id-ID')
}

function calculateSelectedTotal() {
  if (selectedItems.value.length === 0) {
    return 0
  }
  return cart.items
    .filter(item => selectedItems.value.includes(item.id))
    .reduce((sum, item) => sum + (item.book?.price || 0) * item.quantity, 0)
}

function handleSelectItem(itemId) {
  const index = selectedItems.value.indexOf(itemId)
  if (index > -1) {
    selectedItems.value.splice(index, 1)
  } else {
    selectedItems.value.push(itemId)
  }
}

function toggleSelectAll() {
  if (selectedItems.value.length === cart.items.length && cart.items.length > 0) {
    // Deselect all
    selectedItems.value = []
  } else {
    // Select all
    selectedItems.value = cart.items.map(item => item.id)
  }
}

async function handleUpdate(id, qty) {
  loadingItem.value = id
  try { await cart.updateQuantity(id, qty) }
  finally { loadingItem.value = null }
}

async function handleRemove(id) {
  loadingItem.value = id
  try { 
    await cart.removeItem(id)
    // Also remove from selected items
    const index = selectedItems.value.indexOf(id)
    if (index > -1) {
      selectedItems.value.splice(index, 1)
    }
  }
  finally { loadingItem.value = null }
}

function applyPromo() {
  if (selectedItems.value.length === 0) {
    notifications.error('Pilih minimal 1 item untuk menggunakan promo')
    discount.value = 0
    promoMsg.value = null
    return
  }

  const selectedTotal = calculateSelectedTotal()
  
  if (promoCode.value.toUpperCase() === 'KAMARBACA10') {
    discount.value = Math.round(selectedTotal * 0.1)
    promoMsg.value = { type: 'success', text: 'Promo berhasil digunakan! Diskon 10%' }
  } else {
    discount.value = 0
    promoMsg.value = { type: 'error', text: 'Kode promo tidak valid.' }
  }
}

function proceedToCheckout() {
  if (selectedItems.value.length === 0) {
    notifications.error('Pilih minimal 1 item untuk checkout')
    return false
  }
  // Store selected items and discount for checkout
  checkout.setSelectedItems(selectedItems.value)
  checkout.setDiscount(discount.value, promoCode.value)
  return true
}
</script>

<style scoped>
.page-content { padding: 2.5rem 0 5rem; min-height: 70vh; }
.stepper-bar  { margin-bottom: 2.5rem; }
.page-title {
  font-family: var(--font-display);
  font-size: 1.6rem;
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0 0 1.75rem;
}
.loading-state { display: flex; flex-direction: column; gap: 1rem; }
.item-skeleton {
  height: 100px;
  border-radius: var(--radius-md);
  background: linear-gradient(90deg, #e8e3db 25%, #f0ece4 50%, #e8e3db 75%);
  background-size: 200% 100%;
  animation: shimmer 1.4s infinite;
}
@keyframes shimmer { to { background-position: -200% 0; } }

.empty-cart {
  text-align: center;
  padding: 5rem 1rem;
  color: var(--color-text-muted);
}
.empty-cart svg { margin: 0 auto 1.25rem; display: block; }
.empty-cart h3 {
  font-family: var(--font-display);
  font-size: 1.1rem;
  color: var(--color-text-primary);
  margin: 0 0 0.5rem;
}
.empty-cart p { font-size: 0.875rem; margin: 0; }

.cart-layout {
  display: grid;
  grid-template-columns: 1fr 360px;
  gap: 1.75rem;
  align-items: start;
}
.cart-items-col { display: flex; flex-direction: column; gap: 0.75rem; }

/* Select All Row */
.select-all-row {
  background: var(--color-bg-secondary);
  padding: 0.875rem 1rem;
  border-radius: var(--radius-md);
  margin-bottom: 0.5rem;
}
.select-all-checkbox {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.85rem;
  font-weight: 500;
  color: var(--color-text-secondary);
  cursor: pointer;
}
.select-all-checkbox input[type="checkbox"] {
  cursor: pointer;
  accent-color: var(--color-accent);
}

/* Summary */
.cart-summary {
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
  color: var(--color-text-primary);
  margin: 0 0 1.25rem;
}
.summary-rows { display: flex; flex-direction: column; gap: 0.65rem; }
.summary-row {
  display: flex;
  justify-content: space-between;
  font-size: 0.85rem;
  color: var(--color-text-secondary);
}
.text-muted { color: var(--color-text-muted); font-size: 0.8rem; }
.discount-val { color: var(--color-accent); font-weight: 600; }
.summary-divider {
  height: 1px;
  background: var(--color-border);
  margin: 1rem 0;
}
.summary-total {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.summary-total span:first-child {
  font-family: var(--font-display);
  font-size: 0.9rem;
  font-weight: 600;
}
.total-val {
  font-family: var(--font-display);
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--color-accent);
}

.promo-section { margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid var(--color-border); }
.promo-title {
  font-family: var(--font-display);
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--color-text-primary);
  margin: 0 0 0.6rem;
}
.promo-input-row { display: flex; }
.promo-btn {
  padding: 0.75rem 1rem;
  background: var(--color-accent);
  color: white;
  border: none;
  border-radius: 0 var(--radius-md) var(--radius-md) 0;
  font-family: var(--font-display);
  font-size: 0.85rem;
  font-weight: 600;
  cursor: pointer;
  white-space: nowrap;
  transition: background-color 0.15s;
}
.promo-btn:hover { background: var(--color-accent-hover); }
.promo-msg { font-size: 0.78rem; margin: 0.4rem 0 0; }
.promo-msg.success { color: #16a34a; }
.promo-msg.error   { color: #dc2626; }

@media (max-width: 768px) {
  .cart-layout { grid-template-columns: 1fr; }
  .cart-summary { position: static; }
}
</style>