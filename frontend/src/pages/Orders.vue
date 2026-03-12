<template>
  <div>
    <Navbar />
    <main class="page-content">
      <div class="section-container">

        <!-- Header -->
        <div class="page-header">
          <div>
            <h1 class="page-title">Pesanan Saya</h1>
            <p class="page-desc">Semua buku yang pernah kamu beli ada di sini.</p>
          </div>
        </div>

        <!-- Filter Tabs -->
        <div class="filter-tabs">
          <button
            v-for="tab in statusTabs"
            :key="tab.value"
            class="filter-tab"
            :class="{ active: activeStatus === tab.value }"
            @click="activeStatus = tab.value"
          >
            {{ tab.label }}
            <span v-if="tab.count > 0" class="tab-count">{{ tab.count }}</span>
          </button>
        </div>

        <!-- Loading -->
        <div v-if="loading" class="orders-list">
          <div v-for="n in 4" :key="n" class="order-skeleton" />
        </div>

        <!-- Empty -->
        <div v-else-if="filteredOrders.length === 0" class="empty-state">
          <div class="empty-icon">📦</div>
          <h3 class="empty-title">
            {{ activeStatus === 'all' ? 'Belum ada pesanan' : `Tidak ada pesanan ${statusLabel(activeStatus)}` }}
          </h3>
          <p class="empty-desc">
            {{ activeStatus === 'all'
              ? 'Yuk, mulai belanja buku favoritmu di Kamar Baca!'
              : 'Coba lihat status pesanan yang lain.' }}
          </p>
          <RouterLink v-if="activeStatus === 'all'" to="/rak-buku" class="btn-primary" style="margin-top:1.25rem;">
            Jelajahi Buku
          </RouterLink>
          <button v-else class="btn-outline" style="margin-top:1.25rem;" @click="activeStatus = 'all'">
            Lihat Semua Pesanan
          </button>
        </div>

        <!-- Orders List -->
        <div v-else class="orders-list">
          <RouterLink
            v-for="order in filteredOrders"
            :key="order.id"
            :to="`/pesanan/${order.id}`"
            class="order-card"
          >
            <!-- Card Header -->
            <div class="order-card-header">
              <div class="order-meta-left">
                <span class="order-id">Order #{{ String(order.id).padStart(5,'0') }}</span>
                <span class="order-dot">•</span>
                <span class="order-date">{{ formatDate(order.created_at) }}</span>
              </div>
              <span class="status-pill" :class="order.status">
                {{ statusLabel(order.status) }}
              </span>
            </div>

            <!-- Books Preview -->
            <div class="order-card-body">
              <div class="books-preview">
                <div
                  v-for="item in order.order_items?.slice(0, 4)"
                  :key="item.id"
                  class="book-thumb"
                >
                  <img
                    v-if="item.book?.cover_image"
                    :src="item.book.cover_image"
                    :alt="item.book?.title"
                  />
                  <div v-else class="thumb-ph" />
                </div>
                <div v-if="(order.order_items?.length || 0) > 4" class="book-thumb more">
                  +{{ order.order_items.length - 4 }}
                </div>
              </div>

              <div class="order-info-right">
                <div class="book-names">
                  <span
                    v-for="(item, i) in order.order_items?.slice(0, 2)"
                    :key="item.id"
                    class="book-name-text"
                  >
                    {{ item.book?.title }}{{ i === 0 && order.order_items?.length > 1 ? ',' : '' }}
                  </span>
                  <span v-if="order.order_items?.length > 2" class="book-name-more">
                    +{{ order.order_items.length - 2 }} buku lainnya
                  </span>
                </div>
                <div class="order-totals">
                  <span class="order-items-count">{{ order.order_items?.length || 0 }} buku</span>
                  <span class="order-price">{{ formatPrice(order.total_price) }}</span>
                </div>
              </div>
            </div>

            <!-- Card Footer -->
            <div class="order-card-footer">
              <div class="progress-stepper" v-if="order.status !== 'cancelled'">
                <div
                  v-for="(step, i) in orderSteps"
                  :key="step.key"
                  class="step-item"
                  :class="{
                    done:    isStepDone(order.status, i),
                    current: isStepCurrent(order.status, step.key),
                  }"
                >
                  <div class="step-dot" />
                  <span class="step-lbl">{{ step.label }}</span>
                  <div v-if="i < orderSteps.length - 1" class="step-line" :class="{ done: isStepDone(order.status, i) }" />
                </div>
              </div>
              <div v-else class="cancelled-note">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                Pesanan dibatalkan
              </div>
              <span class="view-detail">Lihat Detail →</span>
            </div>
          </RouterLink>
        </div>

      </div>
    </main>
    <Footer />
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import Navbar from '@/components/common/Navbar.vue'
import Footer from '@/components/common/Footer.vue'
import api from '@/services/api'

const loading      = ref(false)
const orders       = ref([])
const activeStatus = ref('all')

const orderSteps = [
  { key: 'pending',   label: 'Menunggu' },
  { key: 'paid',      label: 'Dibayar'  },
  { key: 'shipped',   label: 'Dikirim'  },
  { key: 'completed', label: 'Selesai'  },
]
const stepIndex = { pending: 0, paid: 1, shipped: 2, completed: 3 }

function isStepDone(status, i) {
  return (stepIndex[status] ?? 0) > i
}
function isStepCurrent(status, key) {
  return status === key
}

const countByStatus = computed(() => {
  const c = { all: orders.value.length }
  orders.value.forEach(o => { c[o.status] = (c[o.status] || 0) + 1 })
  return c
})

const statusTabs = computed(() => [
  { value: 'all',       label: 'Semua',     count: countByStatus.value.all || 0 },
  { value: 'pending',   label: 'Menunggu',  count: countByStatus.value.pending   || 0 },
  { value: 'paid',      label: 'Dibayar',   count: countByStatus.value.paid      || 0 },
  { value: 'shipped',   label: 'Dikirim',   count: countByStatus.value.shipped   || 0 },
  { value: 'completed', label: 'Selesai',   count: countByStatus.value.completed || 0 },
  { value: 'cancelled', label: 'Dibatalkan',count: countByStatus.value.cancelled || 0 },
])

const filteredOrders = computed(() => {
  if (activeStatus.value === 'all') return orders.value
  return orders.value.filter(o => o.status === activeStatus.value)
})

function statusLabel(s) {
  const m = { pending:'Menunggu', paid:'Dibayar', shipped:'Dikirim', completed:'Selesai', cancelled:'Dibatalkan' }
  return m[s] || s
}
function formatPrice(p) { return 'Rp' + Number(p||0).toLocaleString('id-ID') }
function formatDate(d) {
  if (!d) return ''
  return new Date(d).toLocaleDateString('id-ID', { day:'numeric', month:'long', year:'numeric' })
}

onMounted(async () => {
  loading.value = true
  try {
    const { data } = await api.get('/orders')
    orders.value = data.data || []
  } catch (_) {}
  finally { loading.value = false }
})
</script>

<style scoped>
.page-content { padding: 3rem 0 5rem; min-height: 70vh; }

.page-header  { margin-bottom: 1.75rem; }
.page-title   { font-family: var(--font-display); font-size: 1.75rem; font-weight: 700; color: var(--color-text-primary); margin: 0 0 0.3rem; letter-spacing: -0.025em; }
.page-desc    { font-size: 0.875rem; color: var(--color-text-muted); margin: 0; }

/* Filter tabs */
.filter-tabs {
  display: flex;
  gap: 0.25rem;
  border-bottom: 2px solid var(--color-border);
  margin-bottom: 1.75rem;
  overflow-x: auto;
  scrollbar-width: none;
}
.filter-tabs::-webkit-scrollbar { display: none; }
.filter-tab {
  display: flex; align-items: center; gap: 0.4rem;
  padding: 0.65rem 1rem;
  font-family: var(--font-display); font-size: 0.82rem; font-weight: 500;
  color: var(--color-text-muted);
  background: transparent; border: none;
  border-bottom: 2px solid transparent; margin-bottom: -2px;
  cursor: pointer; white-space: nowrap;
  transition: color 0.15s, border-color 0.15s;
}
.filter-tab:hover { color: var(--color-text-primary); }
.filter-tab.active { color: var(--color-accent); border-bottom-color: var(--color-accent); font-weight: 700; }
.tab-count {
  background: var(--color-accent); color: white;
  font-size: 0.65rem; font-weight: 700;
  padding: 0.1rem 0.45rem; border-radius: 99px; min-width: 18px; text-align: center;
}
.filter-tab.active .tab-count { background: var(--color-accent); }
.filter-tab:not(.active) .tab-count { background: var(--color-border); color: var(--color-text-muted); }

/* Skeleton */
.orders-list  { display: flex; flex-direction: column; gap: 1rem; }
.order-skeleton { height: 160px; border-radius: var(--radius-lg); background: linear-gradient(90deg,#e8e3db 25%,#f0ece4 50%,#e8e3db 75%); background-size: 200% 100%; animation: shimmer 1.4s infinite; }
@keyframes shimmer { to { background-position: -200% 0; } }

/* Empty */
.empty-state  { text-align: center; padding: 5rem 1rem; }
.empty-icon   { font-size: 4rem; margin-bottom: 1rem; }
.empty-title  { font-family: var(--font-display); font-size: 1.1rem; font-weight: 700; color: var(--color-text-primary); margin: 0 0 0.5rem; }
.empty-desc   { font-size: 0.875rem; color: var(--color-text-muted); margin: 0; }

/* Order card */
.order-card {
  display: block;
  background: white;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-lg);
  overflow: hidden;
  text-decoration: none;
  transition: border-color 0.2s, box-shadow 0.2s, transform 0.2s;
}
.order-card:hover {
  border-color: var(--color-primary);
  box-shadow: 0 8px 24px rgba(61,90,71,0.1);
  transform: translateY(-2px);
}

.order-card-header {
  display: flex; justify-content: space-between; align-items: center;
  padding: 1rem 1.25rem 0.75rem;
  border-bottom: 1px solid var(--color-border);
}
.order-meta-left { display: flex; align-items: center; gap: 0.5rem; }
.order-id   { font-family: var(--font-display); font-size: 0.875rem; font-weight: 700; color: var(--color-text-primary); }
.order-dot  { color: var(--color-border); }
.order-date { font-size: 0.78rem; color: var(--color-text-muted); }

.status-pill {
  font-size: 0.7rem; font-weight: 700; padding: 0.25rem 0.75rem;
  border-radius: 99px; font-family: var(--font-display);
}
.status-pill.pending   { background: #fef9c3; color: #854d0e; }
.status-pill.paid      { background: #dcfce7; color: #15803d; }
.status-pill.shipped   { background: #dbeafe; color: #1d4ed8; }
.status-pill.completed { background: var(--color-primary-light); color: var(--color-primary); }
.status-pill.cancelled { background: #fee2e2; color: #dc2626; }

.order-card-body {
  display: flex; gap: 1rem; align-items: center;
  padding: 1rem 1.25rem;
}
.books-preview { display: flex; gap: 0.35rem; flex-shrink: 0; }
.book-thumb {
  width: 44px; height: 56px; border-radius: 4px; overflow: hidden;
  border: 1px solid var(--color-border); flex-shrink: 0;
}
.book-thumb img  { width: 100%; height: 100%; object-fit: cover; }
.thumb-ph        { width: 100%; height: 100%; background: #e8e3db; }
.book-thumb.more {
  display: flex; align-items: center; justify-content: center;
  background: var(--color-primary-light);
  font-size: 0.7rem; font-weight: 700; color: var(--color-primary);
  font-family: var(--font-display);
}

.order-info-right { flex: 1; min-width: 0; }
.book-names       { margin-bottom: 0.5rem; }
.book-name-text   { display: block; font-size: 0.82rem; font-weight: 500; color: var(--color-text-primary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.book-name-more   { font-size: 0.75rem; color: var(--color-text-muted); }
.order-totals     { display: flex; justify-content: space-between; align-items: center; }
.order-items-count{ font-size: 0.75rem; color: var(--color-text-muted); }
.order-price      { font-family: var(--font-display); font-size: 0.95rem; font-weight: 700; color: var(--color-accent); }

/* Footer */
.order-card-footer {
  display: flex; justify-content: space-between; align-items: center;
  padding: 0.75rem 1.25rem;
  background: var(--color-bg);
  border-top: 1px solid var(--color-border);
}
.progress-stepper {
  display: flex; align-items: center; gap: 0; flex: 1;
}
.step-item {
  display: flex; align-items: center; gap: 0.35rem;
  color: var(--color-text-muted); font-size: 0.7rem; font-family: var(--font-display);
}
.step-item.done    { color: var(--color-primary); }
.step-item.current { color: var(--color-accent); font-weight: 700; }
.step-dot {
  width: 8px; height: 8px; border-radius: 50%;
  background: currentColor; flex-shrink: 0;
}
.step-lbl { white-space: nowrap; }
.step-line {
  flex: 1; min-width: 20px; height: 1.5px;
  background: var(--color-border); margin: 0 0.3rem;
}
.step-line.done { background: var(--color-primary); }
.cancelled-note {
  display: flex; align-items: center; gap: 0.4rem;
  font-size: 0.75rem; color: #dc2626;
}
.view-detail {
  font-size: 0.78rem; font-weight: 600; color: var(--color-accent);
  font-family: var(--font-display); white-space: nowrap; margin-left: 1rem;
}

@media (max-width: 640px) {
  .step-lbl { display: none; }
}
</style>