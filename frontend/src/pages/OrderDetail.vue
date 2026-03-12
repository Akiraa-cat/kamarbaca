<template>
  <div>
    <Navbar />
    <main class="page-content">
      <div class="section-container">

        <!-- Back -->
        <RouterLink to="/pesanan" class="back-link">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <polyline points="15 18 9 12 15 6"/>
          </svg>
          Kembali ke Pesanan
        </RouterLink>

        <!-- Loading -->
        <div v-if="loading" class="skeleton-layout">
          <div class="skeleton-main" />
          <div class="skeleton-side" />
        </div>

        <!-- Not Found -->
        <div v-else-if="!order" class="not-found">
          <span>📭</span>
          <h3>Pesanan tidak ditemukan</h3>
          <RouterLink to="/pesanan" class="btn-primary" style="margin-top:1rem;">Lihat Semua Pesanan</RouterLink>
        </div>

        <!-- Order Detail -->
        <div v-else class="detail-layout">

          <!-- Left Column -->
          <div class="detail-left">

            <!-- Status Card -->
            <div class="status-card">
              <div class="status-card-top">
                <div>
                  <h2 class="order-id-title">Order #{{ String(order.id).padStart(5,'0') }}</h2>
                  <p class="order-date-text">Dipesan pada {{ formatDate(order.created_at) }}</p>
                </div>
                <span class="status-pill-lg" :class="order.status">
                  {{ statusLabel(order.status) }}
                </span>
              </div>

              <!-- Tracking Steps -->
              <div v-if="order.status !== 'cancelled'" class="tracking-steps">
                <div
                  v-for="(step, i) in trackingSteps"
                  :key="step.key"
                  class="tracking-item"
                  :class="{
                    done:    stepIndex[order.status] >= i,
                    current: order.status === step.key,
                  }"
                >
                  <div class="tracking-icon-col">
                    <div class="tracking-circle">
                      <svg v-if="stepIndex[order.status] > i" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <polyline points="20 6 9 17 4 12"/>
                      </svg>
                      <span v-else-if="order.status === step.key" class="step-pulse" />
                      <span v-else class="step-num">{{ i + 1 }}</span>
                    </div>
                    <div v-if="i < trackingSteps.length - 1" class="tracking-line" :class="{ done: stepIndex[order.status] > i }" />
                  </div>
                  <div class="tracking-text">
                    <p class="tracking-title">{{ step.label }}</p>
                    <p class="tracking-desc">{{ step.desc }}</p>
                    <p v-if="order.status === step.key" class="tracking-time">{{ formatDate(order.updated_at) }}</p>
                  </div>
                </div>
              </div>

              <!-- Cancelled Note -->
              <div v-else class="cancelled-banner">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                <span>Pesanan ini telah dibatalkan.</span>
              </div>
            </div>

            <!-- Items List -->
            <div class="items-card">
              <h3 class="card-section-title">Buku yang Dipesan</h3>
              <div class="items-list">
                <div v-for="item in order.order_items" :key="item.id" class="item-row">
                  <RouterLink :to="`/rak-buku/${item.book_id}`" class="item-cover-link">
                    <img
                      v-if="item.book?.cover_image"
                      :src="item.book.cover_image"
                      :alt="item.book?.title"
                      class="item-cover"
                    />
                    <div v-else class="item-cover-ph" />
                  </RouterLink>
                  <div class="item-info">
                    <RouterLink :to="`/rak-buku/${item.book_id}`" class="item-title">
                      {{ item.book?.title }}
                    </RouterLink>
                    <p class="item-author">{{ item.book?.author }}</p>
                    <p class="item-qty-price">
                      {{ item.quantity }} × {{ formatPrice(item.price) }}
                    </p>
                  </div>
                  <span class="item-subtotal">{{ formatPrice(item.price * item.quantity) }}</span>
                </div>
              </div>
            </div>

          </div>

          <!-- Right Column -->
          <aside class="detail-right">

            <!-- Payment Summary -->
            <div class="summary-card">
              <h3 class="card-section-title">Ringkasan Pembayaran</h3>
              <div class="summary-rows">
                <div class="summary-row">
                  <span>Subtotal ({{ order.order_items?.length }} buku)</span>
                  <span>{{ formatPrice(subtotal) }}</span>
                </div>
                <div class="summary-row">
                  <span>Ongkos Kirim</span>
                  <span>Rp7.000</span>
                </div>
                <div class="summary-row" v-if="discount > 0">
                  <span>Diskon</span>
                  <span class="text-accent">-{{ formatPrice(discount) }}</span>
                </div>
              </div>
              <div class="summary-divider" />
              <div class="summary-total-row">
                <span>Total Pembayaran</span>
                <span class="total-price">{{ formatPrice(order.total_price) }}</span>
              </div>
              <div class="summary-divider" />
              <div class="payment-method">
                <span class="pm-label">Metode Pembayaran</span>
                <span class="pm-value">
                  {{ order.xendit_invoice_id ? 'Xendit Invoice' : 'Transfer Manual' }}
                </span>
              </div>
              <div v-if="order.xendit_payment_url && order.status === 'pending'" class="pay-action">
                <a :href="order.xendit_payment_url" target="_blank" class="btn-accent" style="width:100%;justify-content:center;display:flex;margin-top:0.75rem;">
                  Bayar Sekarang →
                </a>
              </div>
            </div>

            <!-- Shipping Address -->
            <div class="summary-card">
              <h3 class="card-section-title">Alamat Pengiriman</h3>
              <div class="address-block">
                <p class="addr-name">Nama Penerima</p>
                <p class="addr-detail">+62 812-3456-7890</p>
                <p class="addr-detail">Jalan Contoh No. 1, RT 05/RW 11,<br>Yogyakarta 55281</p>
              </div>
            </div>

            <!-- Help -->
            <div class="help-card">
              <p class="help-text">Ada kendala dengan pesanan ini?</p>
              <button class="btn-outline" style="width:100%;font-size:0.82rem;">
                Hubungi Kami
              </button>
            </div>

          </aside>
        </div>

      </div>
    </main>
    <Footer />
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import Navbar from '@/components/common/Navbar.vue'
import Footer from '@/components/common/Footer.vue'
import api from '@/services/api'

const route   = useRoute()
const loading = ref(false)
const order   = ref(null)

const trackingSteps = [
  { key: 'pending',   label: 'Menunggu Pembayaran', desc: 'Pesanan telah dibuat, menunggu konfirmasi pembayaran.' },
  { key: 'paid',      label: 'Pembayaran Dikonfirmasi', desc: 'Pembayaran berhasil, pesanan sedang diproses.' },
  { key: 'shipped',   label: 'Sedang Dikirim', desc: 'Paket dalam perjalanan menuju alamatmu.' },
  { key: 'completed', label: 'Pesanan Selesai', desc: 'Paket telah diterima. Selamat membaca! 📚' },
]

const stepIndex = { pending: 0, paid: 1, shipped: 2, completed: 3 }

const subtotal = computed(() =>
  (order.value?.order_items || []).reduce((s, i) => s + (i.price * i.quantity), 0)
)
const discount = computed(() =>
  subtotal.value + 7000 - Number(order.value?.total_price || 0)
)

function statusLabel(s) {
  const m = { pending:'Menunggu', paid:'Dibayar', shipped:'Dikirim', completed:'Selesai', cancelled:'Dibatalkan' }
  return m[s] || s
}
function formatPrice(p) { return 'Rp' + Number(p||0).toLocaleString('id-ID') }
function formatDate(d) {
  if (!d) return ''
  return new Date(d).toLocaleDateString('id-ID', { day:'numeric', month:'long', year:'numeric', hour:'2-digit', minute:'2-digit' })
}

onMounted(async () => {
  loading.value = true
  try {
    const { data } = await api.get(`/orders/${route.params.id}`)
    order.value = data.data
  } catch (_) {
    order.value = null
  } finally {
    loading.value = false
  }
})
</script>

<style scoped>
.page-content { padding: 2.5rem 0 5rem; min-height: 70vh; }

.back-link {
  display: inline-flex; align-items: center; gap: 0.4rem;
  font-size: 0.82rem; color: var(--color-text-muted); text-decoration: none;
  margin-bottom: 1.75rem; transition: color 0.15s;
}
.back-link:hover { color: var(--color-primary); }

/* Skeleton */
.skeleton-layout { display: grid; grid-template-columns: 1fr 340px; gap: 1.5rem; }
.skeleton-main   { height: 500px; border-radius: var(--radius-lg); background: linear-gradient(90deg,#e8e3db 25%,#f0ece4 50%,#e8e3db 75%); background-size: 200% 100%; animation: shimmer 1.4s infinite; }
.skeleton-side   { height: 280px; border-radius: var(--radius-lg); background: linear-gradient(90deg,#e8e3db 25%,#f0ece4 50%,#e8e3db 75%); background-size: 200% 100%; animation: shimmer 1.4s infinite; }
@keyframes shimmer { to { background-position: -200% 0; } }

.not-found { text-align: center; padding: 5rem 1rem; color: var(--color-text-muted); }
.not-found span { font-size: 3.5rem; display: block; margin-bottom: 1rem; }
.not-found h3   { font-family: var(--font-display); font-size: 1.1rem; font-weight: 700; color: var(--color-text-primary); margin: 0; }

/* Layout */
.detail-layout {
  display: grid;
  grid-template-columns: 1fr 340px;
  gap: 1.5rem;
  align-items: start;
}
.detail-left  { display: flex; flex-direction: column; gap: 1.25rem; }
.detail-right { display: flex; flex-direction: column; gap: 1rem; position: sticky; top: 80px; }

/* Status Card */
.status-card {
  background: white; border: 1px solid var(--color-border);
  border-radius: var(--radius-lg); padding: 1.5rem;
}
.status-card-top {
  display: flex; justify-content: space-between; align-items: flex-start;
  margin-bottom: 1.5rem;
}
.order-id-title  { font-family: var(--font-display); font-size: 1.1rem; font-weight: 700; color: var(--color-text-primary); margin: 0 0 0.2rem; }
.order-date-text { font-size: 0.78rem; color: var(--color-text-muted); margin: 0; }

.status-pill-lg {
  font-size: 0.75rem; font-weight: 700; padding: 0.3rem 0.875rem;
  border-radius: 99px; font-family: var(--font-display); white-space: nowrap;
}
.status-pill-lg.pending   { background: #fef9c3; color: #854d0e; }
.status-pill-lg.paid      { background: #dcfce7; color: #15803d; }
.status-pill-lg.shipped   { background: #dbeafe; color: #1d4ed8; }
.status-pill-lg.completed { background: var(--color-primary-light); color: var(--color-primary); }
.status-pill-lg.cancelled { background: #fee2e2; color: #dc2626; }

/* Tracking */
.tracking-steps  { display: flex; flex-direction: column; gap: 0; }
.tracking-item   { display: flex; gap: 1rem; }
.tracking-icon-col { display: flex; flex-direction: column; align-items: center; }
.tracking-circle {
  width: 32px; height: 32px; border-radius: 50%;
  border: 2px solid var(--color-border); background: white;
  display: flex; align-items: center; justify-content: center;
  color: var(--color-text-muted); font-size: 0.75rem; font-weight: 700;
  flex-shrink: 0; transition: all 0.2s;
}
.tracking-item.done .tracking-circle {
  background: var(--color-primary); border-color: var(--color-primary); color: white;
}
.tracking-item.current .tracking-circle {
  background: var(--color-accent); border-color: var(--color-accent); color: white;
}
.tracking-line {
  width: 2px; flex: 1; min-height: 24px; background: var(--color-border);
  margin: 4px 0;
}
.tracking-line.done { background: var(--color-primary); }
.step-pulse {
  width: 10px; height: 10px; border-radius: 50%; background: white;
  animation: pulse 1.5s infinite;
}
@keyframes pulse { 0%,100%{box-shadow:0 0 0 0 rgba(196,91,42,0.4)} 50%{box-shadow:0 0 0 6px rgba(196,91,42,0)} }
.step-num { font-size: 0.7rem; font-weight: 700; }

.tracking-text   { flex: 1; padding: 0.3rem 0 1.25rem; }
.tracking-title  { font-family: var(--font-display); font-size: 0.875rem; font-weight: 700; color: var(--color-text-primary); margin: 0 0 0.15rem; }
.tracking-item.done .tracking-title    { color: var(--color-primary); }
.tracking-item.current .tracking-title { color: var(--color-accent); }
.tracking-desc   { font-size: 0.78rem; color: var(--color-text-muted); margin: 0 0 0.25rem; line-height: 1.5; }
.tracking-time   { font-size: 0.72rem; color: var(--color-accent); font-weight: 600; margin: 0; }
.tracking-item:not(.done):not(.current) .tracking-title { color: var(--color-text-muted); }

.cancelled-banner {
  display: flex; align-items: center; gap: 0.5rem;
  padding: 0.875rem 1rem; background: #fee2e2; border-radius: var(--radius-md);
  font-size: 0.875rem; color: #dc2626; font-weight: 500;
}

/* Items Card */
.items-card {
  background: white; border: 1px solid var(--color-border);
  border-radius: var(--radius-lg); padding: 1.5rem;
}
.card-section-title {
  font-family: var(--font-display); font-size: 0.975rem; font-weight: 700;
  color: var(--color-text-primary); margin: 0 0 1.25rem;
}
.items-list  { display: flex; flex-direction: column; gap: 1rem; }
.item-row    { display: flex; gap: 1rem; align-items: flex-start; }
.item-cover-link { flex-shrink: 0; }
.item-cover  { width: 56px; height: 72px; border-radius: var(--radius-sm); object-fit: cover; border: 1px solid var(--color-border); display: block; }
.item-cover-ph { width: 56px; height: 72px; border-radius: var(--radius-sm); background: #e8e3db; border: 1px solid var(--color-border); }
.item-info   { flex: 1; min-width: 0; }
.item-title  {
  display: block; font-family: var(--font-display); font-size: 0.875rem; font-weight: 600;
  color: var(--color-text-primary); text-decoration: none; margin-bottom: 0.2rem;
  transition: color 0.15s;
}
.item-title:hover { color: var(--color-accent); }
.item-author      { font-size: 0.75rem; color: var(--color-text-muted); margin: 0 0 0.4rem; }
.item-qty-price   { font-size: 0.78rem; color: var(--color-text-secondary); margin: 0; }
.item-subtotal    { font-family: var(--font-display); font-size: 0.9rem; font-weight: 700; color: var(--color-accent); white-space: nowrap; flex-shrink: 0; }

/* Summary Card */
.summary-card {
  background: white; border: 1px solid var(--color-border);
  border-radius: var(--radius-lg); padding: 1.25rem;
}
.summary-rows  { display: flex; flex-direction: column; gap: 0.6rem; }
.summary-row   { display: flex; justify-content: space-between; font-size: 0.82rem; color: var(--color-text-secondary); }
.text-accent   { color: var(--color-accent); font-weight: 600; }
.summary-divider { height: 1px; background: var(--color-border); margin: 0.875rem 0; }
.summary-total-row {
  display: flex; justify-content: space-between; align-items: center;
  font-family: var(--font-display); font-size: 0.9rem; font-weight: 600;
}
.total-price  { font-size: 1.1rem; font-weight: 700; color: var(--color-accent); }
.payment-method { display: flex; justify-content: space-between; align-items: center; }
.pm-label  { font-size: 0.78rem; color: var(--color-text-muted); }
.pm-value  { font-size: 0.82rem; font-weight: 600; color: var(--color-text-primary); font-family: var(--font-display); }

/* Address Block */
.address-block { background: var(--color-bg); padding: 0.875rem; border-radius: var(--radius-md); }
.addr-name   { font-family: var(--font-display); font-size: 0.875rem; font-weight: 700; color: var(--color-text-primary); margin: 0 0 0.2rem; }
.addr-detail { font-size: 0.78rem; color: var(--color-text-secondary); margin: 0 0 0.15rem; line-height: 1.5; }

/* Help */
.help-card {
  background: var(--color-primary-light); border: 1px solid var(--color-border);
  border-radius: var(--radius-lg); padding: 1.25rem; text-align: center;
}
.help-text { font-size: 0.82rem; color: var(--color-text-secondary); margin: 0 0 0.875rem; }

@media (max-width: 900px) {
  .detail-layout     { grid-template-columns: 1fr; }
  .detail-right      { position: static; }
  .skeleton-layout   { grid-template-columns: 1fr; }
}
</style>