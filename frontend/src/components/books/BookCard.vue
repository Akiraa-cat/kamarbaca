<template>
  <div>
    <div class="book-card" @click="$router.push(`/rak-buku/${book.id}`)">
      <!-- Cover Image -->
      <div class="book-cover">
        <img
          v-if="book.cover_image"
          :src="book.cover_image"
          :alt="book.title"
          class="cover-img"
          loading="lazy"
        />
        <div v-else class="cover-placeholder">
          <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" opacity="0.3">
            <path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
          </svg>
        </div>

        <!-- Category badge -->
        <span v-if="book.category" class="category-badge">
          {{ book.category.name }}
        </span>
      </div>

      <!-- Card Body -->
      <div class="book-body">
        <h3 class="book-title">{{ book.title }}</h3>
        <p class="book-author">{{ book.author }}</p>

        <!-- Quote (variant: popbook) -->
        <div v-if="variant === 'popbook' && book.description" class="book-quote">
          "{{ truncate(book.description, 72) }}"
        </div>

        <!-- Meta (variant: popbook) -->
        <div v-if="variant === 'popbook'" class="book-meta">
          <span class="meta-item">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            ~3 Jam Baca
          </span>
          <span class="meta-item">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
            320 Hal
          </span>
        </div>

        <!-- Price -->
        <p class="book-price">{{ formatPrice(book.price) }}</p>

        <!-- Add to Cart -->
        <button
          class="btn-add-cart"
          :class="{ loading: isLoading }"
          :disabled="isLoading || book.stock === 0"
          @click.stop="openQuantityPicker"
        >
          <span v-if="isLoading">
            <svg class="spinner" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/>
            </svg>
          </span>
          <template v-else>
            {{ book.stock === 0 ? 'Habis' : 'Tambah ke Keranjang' }}
            <svg v-if="book.stock > 0" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/>
            </svg>
          </template>
        </button>
      </div>
    </div>

    <!-- Quantity Picker Modal -->
    <div v-if="showQuantityModal" class="modal-backdrop" @click="closeQuantityPicker">
      <div class="modal-content" @click.stop>
        <h3 class="modal-title">Pilih Jumlah</h3>
        
        <div class="book-preview">
          <img v-if="book.cover_image" :src="book.cover_image" :alt="book.title" class="preview-img" />
          <div class="preview-info">
            <p class="preview-title">{{ book.title }}</p>
            <p class="preview-price">{{ formatPrice(book.price) }}</p>
          </div>
        </div>

        <div class="quantity-selector">
          <button class="qty-btn" @click="decreaseQty" :disabled="quantity <= 1">−</button>
          <input v-model.number="quantity" type="number" class="qty-input" min="1" />
          <button class="qty-btn" @click="increaseQty" :disabled="quantity >= (book.stock || 99)">+</button>
        </div>

        <p class="qty-note">Stok tersedia: {{ book.stock || 'N/A' }} buku</p>

        <div class="modal-actions">
          <button class="btn-secondary" @click="closeQuantityPicker">Batal</button>
          <button class="btn-primary" @click="addToCartWithQty" :disabled="isLoading">
            {{ isLoading ? 'Menambahkan...' : 'Tambah ke Keranjang' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useCartStore } from '@/stores/cart'
import { useNotificationStore } from '@/stores/notifications'

const props = defineProps({
  book:    { type: Object, required: true },
  variant: { type: String, default: 'default' }, // 'default' | 'popbook'
})

const router    = useRouter()
const auth      = useAuthStore()
const cart      = useCartStore()
const notify    = useNotificationStore()
const isLoading = ref(false)
const showQuantityModal = ref(false)
const quantity = ref(1)

function truncate(str, len) {
  return str.length > len ? str.slice(0, len) + '…' : str
}

function formatPrice(price) {
  return 'Rp' + Number(price).toLocaleString('id-ID')
}

function openQuantityPicker() {
  if (!auth.isLoggedIn) {
    router.push({ name: 'Login', query: { redirect: router.currentRoute.value.fullPath } })
    return
  }
  if (props.book.stock === 0) {
    notify.error('Buku sedang tidak tersedia.')
    return
  }
  quantity.value = 1
  showQuantityModal.value = true
}

function closeQuantityPicker() {
  showQuantityModal.value = false
  quantity.value = 1
}

function increaseQty() {
  if (quantity.value < (props.book.stock || 99)) {
    quantity.value++
  }
}

function decreaseQty() {
  if (quantity.value > 1) {
    quantity.value--
  }
}

async function addToCartWithQty() {
  isLoading.value = true
  try {
    // Add book multiple times based on quantity
    for (let i = 0; i < quantity.value; i++) {
      await cart.addToCart(props.book.id, 1)
    }
    notify.success(`"${props.book.title}" (${quantity.value}x) ditambahkan ke keranjang!`)
    closeQuantityPicker()
  } catch (e) {
    const status = e.response?.status
    const message = e.response?.data?.message
    
    if (status === 404) {
      notify.error('Buku tidak ditemukan.')
    } else if (status === 422) {
      notify.error(message || 'Data tidak valid.')
    } else if (status === 500) {
      notify.error('⚠️ Server sedang bermasalah. Coba lagi nanti.')
    } else {
      notify.error(message || 'Gagal menambahkan ke keranjang. Coba lagi.')
    }
    console.error('Add to cart error:', e)
  } finally {
    isLoading.value = false
  }
}
</script>

<style scoped>
.book-card {
  background: var(--color-bg-card);
  border-radius: var(--radius-lg);
  overflow: hidden;
  border: 1px solid var(--color-border);
  cursor: pointer;
  transition: transform 0.25s ease, box-shadow 0.25s ease;
  display: flex;
  flex-direction: column;
}
.book-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 32px rgba(61, 90, 71, 0.12);
}
.book-cover {
  position: relative;
  aspect-ratio: 3 / 4;
  background: #e8e3db;
  overflow: hidden;
  flex-shrink: 0;
}
.cover-img {
  width: 100%; height: 100%;
  object-fit: cover;
  transition: transform 0.35s ease;
}
.book-card:hover .cover-img { transform: scale(1.04); }
.cover-placeholder {
  width: 100%; height: 100%;
  display: flex; align-items: center; justify-content: center;
  background: linear-gradient(135deg, #e8e3db, #d5cfc6);
  color: #6b6560;
}
.category-badge {
  position: absolute;
  top: 0.6rem; left: 0.6rem;
  background: rgba(245, 242, 236, 0.92);
  color: var(--color-primary);
  font-size: 0.65rem;
  font-weight: 600;
  font-family: var(--font-display);
  padding: 0.2rem 0.6rem;
  border-radius: var(--radius-full);
  backdrop-filter: blur(4px);
}
.book-body {
  padding: 0.875rem;
  display: flex;
  flex-direction: column;
  flex: 1;
  gap: 0.3rem;
}
.book-title {
  font-family: var(--font-display);
  font-size: 0.95rem;
  font-weight: 600;
  color: var(--color-text-primary);
  margin: 0;
  line-height: 1.3;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
.book-author {
  font-size: 0.8rem;
  color: var(--color-text-muted);
  margin: 0;
}
.book-quote {
  font-size: 0.78rem;
  font-style: italic;
  color: var(--color-text-muted);
  background: var(--color-accent-light);
  padding: 0.4rem 0.6rem;
  border-radius: var(--radius-sm);
  border-left: 2px solid var(--color-accent-light-active);
  line-height: 1.5;
  margin: 0.2rem 0;
}
.book-meta {
  display: flex;
  gap: 0.75rem;
  margin: 0.15rem 0;
}
.meta-item {
  display: flex;
  align-items: center;
  gap: 0.3rem;
  font-size: 0.72rem;
  color: var(--color-text-muted);
}
.book-price {
  color: var(--color-text-price);
  font-family: var(--font-display);
  font-weight: 700;
  font-size: 0.95rem;
  margin: 0.25rem 0 0;
}
.btn-add-cart {
  margin-top: auto;
  padding: 0.6rem 1rem;
  background-color: var(--color-primary);
  color: white;
  font-family: var(--font-display);
  font-weight: 600;
  font-size: 0.8rem;
  border-radius: var(--radius-full);
  border: none;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.4rem;
  width: 100%;
  transition: background-color 0.15s, transform 0.15s;
}
.btn-add-cart:hover:not(:disabled) {
  background-color: var(--color-primary-hover);
  transform: translateY(-1px);
}
.btn-add-cart:disabled {
  background-color: var(--color-primary-light-active);
  color: var(--color-text-muted);
  cursor: not-allowed;
}
.spinner { animation: spin 0.8s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }

/* Quantity Picker Modal */
.modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: flex-end;
  justify-content: center;
  z-index: 1000;
  animation: fadeIn 0.2s ease;
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

.modal-content {
  background: white;
  border-radius: var(--radius-lg) var(--radius-lg) 0 0;
  padding: 1.5rem;
  width: 100%;
  max-width: 500px;
  max-height: 80vh;
  overflow-y: auto;
  animation: slideUp 0.3s ease;
}

@keyframes slideUp {
  from { transform: translateY(100%); }
  to { transform: translateY(0); }
}

.modal-title {
  font-family: var(--font-display);
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0 0 1.25rem;
  text-align: center;
}

.book-preview {
  display: flex;
  gap: 1rem;
  margin-bottom: 1.5rem;
  padding: 1rem;
  background: var(--color-bg-secondary);
  border-radius: var(--radius-md);
}

.preview-img {
  width: 60px;
  height: 85px;
  object-fit: cover;
  border-radius: var(--radius-sm);
  flex-shrink: 0;
}

.preview-info {
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.preview-title {
  font-family: var(--font-display);
  font-size: 0.9rem;
  font-weight: 600;
  color: var(--color-text-primary);
  margin: 0 0 0.4rem;
  line-height: 1.3;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.preview-price {
  font-family: var(--font-display);
  font-size: 0.95rem;
  font-weight: 700;
  color: var(--color-accent);
  margin: 0;
}

.quantity-selector {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.75rem;
  margin-bottom: 0.75rem;
}

.qty-btn {
  width: 40px;
  height: 40px;
  border: 1px solid var(--color-border);
  background: white;
  border-radius: var(--radius-md);
  font-size: 1.1rem;
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.2s, border-color 0.2s;
  display: flex;
  align-items: center;
  justify-content: center;
}

.qty-btn:hover:not(:disabled) {
  background: var(--color-bg-secondary);
  border-color: var(--color-primary);
}

.qty-btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.qty-input {
  width: 60px;
  height: 40px;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-md);
  text-align: center;
  font-family: var(--font-display);
  font-size: 1rem;
  font-weight: 600;
  color: var(--color-text-primary);
}

.qty-note {
  font-size: 0.75rem;
  color: var(--color-text-muted);
  text-align: center;
  margin: 0 0 1.5rem;
}

.modal-actions {
  display: flex;
  gap: 0.75rem;
}

.btn-secondary {
  flex: 1;
  padding: 0.75rem;
  border: 1px solid var(--color-border);
  background: white;
  color: var(--color-text-primary);
  border-radius: var(--radius-md);
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.2s;
}

.btn-secondary:hover {
  background: var(--color-bg-secondary);
}

.btn-primary {
  flex: 1;
  padding: 0.75rem;
  background: var(--color-primary);
  color: white;
  border: none;
  border-radius: var(--radius-md);
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.2s;
}

.btn-primary:hover:not(:disabled) {
  background: var(--color-primary-hover);
}

.btn-primary:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
</style>