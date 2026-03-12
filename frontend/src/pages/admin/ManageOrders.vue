<template>
  <div>
    <Navbar />
    <main class="admin-page">
      <div class="section-container">

        <div class="admin-page-header">
          <div>
            <div class="breadcrumb-nav">
              <RouterLink to="/admin" class="breadcrumb-link">Dashboard</RouterLink>
              <span>/</span>
              <span>Kelola Pesanan</span>
            </div>
            <h1 class="admin-title">Kelola Pesanan</h1>
            <p class="admin-desc">{{ total }} total pesanan masuk</p>
          </div>
        </div>

        <!-- Stats bar -->
        <div class="stats-bar">
          <div v-for="s in statusStats" :key="s.key" class="stat-chip" :class="s.key">
            <span class="stat-chip-num">{{ s.count }}</span>
            <span class="stat-chip-lbl">{{ s.label }}</span>
          </div>
        </div>

        <!-- Filter + Search -->
        <div class="admin-toolbar">
          <div class="search-box">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="position:absolute;left:0.875rem;color:var(--color-text-muted);pointer-events:none;">
              <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input v-model="searchQuery" type="text" class="input-field" style="padding-left:2.5rem;"
              placeholder="Cari ID pesanan atau nama customer..." @input="debouncedFetch" />
          </div>
          <div class="filter-tabs">
            <button v-for="tab in statusTabs" :key="tab.value" class="filter-tab"
              :class="{ active: activeStatus === tab.value }" @click="setStatus(tab.value)">
              {{ tab.label }}
            </button>
          </div>
        </div>

        <!-- Table -->
        <div class="table-wrapper">
          <table class="data-table">
            <thead>
              <tr>
                <th>Order</th>
                <th>Customer</th>
                <th>Buku</th>
                <th style="text-align:right">Total</th>
                <th style="text-align:center">Status</th>
                <th style="text-align:center;width:160px">Update Status</th>
              </tr>
            </thead>
            <tbody>
              <tr v-if="loading">
                <td colspan="6">
                  <div style="display:flex;flex-direction:column;gap:0.5rem;padding:1rem;">
                    <div v-for="n in 5" :key="n" style="height:52px;border-radius:8px;background:linear-gradient(90deg,#e8e3db 25%,#f0ece4 50%,#e8e3db 75%);background-size:200% 100%;animation:shimmer 1.4s infinite;" />
                  </div>
                </td>
              </tr>
              <tr v-else-if="filteredOrders.length === 0">
                <td colspan="6" style="text-align:center;padding:3rem;">
                  <div style="display:flex;flex-direction:column;align-items:center;gap:0.5rem;color:var(--color-text-muted);">
                    <span style="font-size:2.5rem;">📭</span>
                    <p style="font-size:0.875rem;margin:0;">Tidak ada pesanan</p>
                  </div>
                </td>
              </tr>
              <tr v-for="order in filteredOrders" :key="order.id" v-else class="table-row">
                <td>
                  <p class="order-id-text">#{{ String(order.id).padStart(5,'0') }}</p>
                  <p class="order-date-text">{{ formatDate(order.created_at) }}</p>
                </td>
                <td>
                  <div class="customer-cell">
                    <div class="customer-avatar">{{ initials(order.user?.name) }}</div>
                    <div>
                      <p class="customer-name">{{ order.user?.name || 'Unknown' }}</p>
                      <p class="customer-email">{{ order.user?.email || '' }}</p>
                    </div>
                  </div>
                </td>
                <td>
                  <div class="books-thumb-row">
                    <div v-for="item in order.order_items?.slice(0,3)" :key="item.id" class="mini-thumb">
                      <img v-if="item.book?.cover_image" :src="item.book.cover_image" :alt="item.book?.title" />
                      <div v-else class="mini-ph" />
                    </div>
                    <span v-if="(order.order_items?.length||0) > 3" class="thumb-extra">+{{ order.order_items.length - 3 }}</span>
                  </div>
                  <p class="books-count-text">{{ order.order_items?.length || 0 }} buku</p>
                </td>
                <td style="text-align:right">
                  <span class="order-total-cell">{{ formatPrice(order.total_price) }}</span>
                </td>
                <td style="text-align:center">
                  <span class="status-pill" :class="order.status">{{ statusLabel(order.status) }}</span>
                </td>
                <td style="text-align:center">
                  <select
                    :value="order.status"
                    class="status-select"
                    :class="order.status"
                    @change="updateStatus(order, $event.target.value)"
                    :disabled="order.status === 'cancelled' || order.status === 'completed'"
                  >
                    <option v-for="s in statusOptions" :key="s.value" :value="s.value">{{ s.label }}</option>
                  </select>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="table-footer" v-if="lastPage > 1">
          <p class="table-info">Menampilkan {{ filteredOrders.length }} dari {{ total }} pesanan</p>
          <Pagination :current-page="currentPage" :last-page="lastPage" @change="fetchOrders" />
        </div>

      </div>
    </main>
    <Footer />
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import Navbar     from '@/components/common/Navbar.vue'
import Footer     from '@/components/common/Footer.vue'
import Pagination from '@/components/common/Pagination.vue'
import api from '@/services/api'

const orders       = ref([])
const loading      = ref(false)
const total        = ref(0)
const currentPage  = ref(1)
const lastPage     = ref(1)
const searchQuery  = ref('')
const activeStatus = ref('all')

const statusOptions = [
  { value: 'pending',   label: 'Menunggu'   },
  { value: 'paid',      label: 'Dibayar'    },
  { value: 'shipped',   label: 'Dikirim'    },
  { value: 'completed', label: 'Selesai'    },
  { value: 'cancelled', label: 'Dibatalkan' },
]

const statusTabs = [
  { value: 'all',       label: 'Semua'      },
  { value: 'pending',   label: 'Menunggu'   },
  { value: 'paid',      label: 'Dibayar'    },
  { value: 'shipped',   label: 'Dikirim'    },
  { value: 'completed', label: 'Selesai'    },
  { value: 'cancelled', label: 'Dibatalkan' },
]

const statusStats = computed(() => {
  const keys = ['pending','paid','shipped','completed','cancelled']
  const labels = { pending:'Menunggu', paid:'Dibayar', shipped:'Dikirim', completed:'Selesai', cancelled:'Dibatalkan' }
  return keys.map(k => ({ key: k, label: labels[k], count: orders.value.filter(o => o.status === k).length }))
})

const filteredOrders = computed(() => {
  let list = orders.value
  if (activeStatus.value !== 'all') list = list.filter(o => o.status === activeStatus.value)
  if (searchQuery.value) {
    const q = searchQuery.value.toLowerCase()
    list = list.filter(o =>
      String(o.id).includes(q) ||
      (o.user?.name?.toLowerCase().includes(q)) ||
      (o.user?.email?.toLowerCase().includes(q))
    )
  }
  return list
})

function setStatus(val) { activeStatus.value = val }

function statusLabel(s) {
  return { pending:'Menunggu', paid:'Dibayar', shipped:'Dikirim', completed:'Selesai', cancelled:'Dibatalkan' }[s] || s
}
function formatPrice(p) { return 'Rp' + Number(p||0).toLocaleString('id-ID') }
function formatDate(d) {
  if (!d) return ''
  return new Date(d).toLocaleDateString('id-ID', { day:'numeric', month:'short', year:'numeric' })
}
function initials(name) {
  if (!name) return '?'
  return name.split(' ').map(n => n[0]).join('').slice(0,2).toUpperCase()
}

let debounceTimer = null
function debouncedFetch() {
  clearTimeout(debounceTimer)
  debounceTimer = setTimeout(() => fetchOrders(1), 400)
}

async function fetchOrders(page = 1) {
  loading.value = true; currentPage.value = page
  try {
    const { data } = await api.get('/orders', { params: { page, per_page: 15 } })
    orders.value  = data.data
    total.value   = data.meta?.total    || data.data.length
    lastPage.value = data.meta?.last_page || 1
  } finally { loading.value = false }
}

async function updateStatus(order, newStatus) {
  if (order.status === newStatus) return
  try {
    await api.patch(`/orders/${order.id}/status`, { status: newStatus })
    order.status = newStatus
  } catch (e) {
    alert(e.response?.data?.message || 'Gagal update status.')
  }
}

onMounted(fetchOrders)
</script>

<style scoped>
.admin-page { padding: 2.5rem 0 5rem; min-height: 70vh; }
.admin-page-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem; }
.breadcrumb-nav { display: flex; align-items: center; gap: 0.5rem; font-size: 0.78rem; color: var(--color-text-muted); margin-bottom: 0.3rem; }
.breadcrumb-link { color: var(--color-text-muted); text-decoration: none; transition: color 0.15s; }
.breadcrumb-link:hover { color: var(--color-primary); }
.admin-title { font-family: var(--font-display); font-size: 1.6rem; font-weight: 700; color: var(--color-text-primary); margin: 0 0 0.2rem; }
.admin-desc  { font-size: 0.82rem; color: var(--color-text-muted); margin: 0; }

/* Stats bar */
.stats-bar { display: flex; gap: 0.75rem; margin-bottom: 1.5rem; flex-wrap: wrap; }
.stat-chip { display: flex; flex-direction: column; align-items: center; gap: 0.1rem; padding: 0.6rem 1.25rem; border-radius: var(--radius-lg); border: 1px solid var(--color-border); background: white; }
.stat-chip-num { font-family: var(--font-display); font-size: 1.2rem; font-weight: 700; }
.stat-chip-lbl { font-size: 0.7rem; color: var(--color-text-muted); white-space: nowrap; }
.stat-chip.pending   .stat-chip-num { color: #854d0e; }
.stat-chip.paid      .stat-chip-num { color: #15803d; }
.stat-chip.shipped   .stat-chip-num { color: #1d4ed8; }
.stat-chip.completed .stat-chip-num { color: var(--color-primary); }
.stat-chip.cancelled .stat-chip-num { color: #dc2626; }

/* Toolbar */
.admin-toolbar { display: flex; gap: 0.75rem; margin-bottom: 1.25rem; flex-wrap: wrap; align-items: center; }
.search-box    { flex: 1; min-width: 220px; position: relative; }
.filter-tabs   { display: flex; gap: 0.25rem; flex-wrap: wrap; }
.filter-tab    { padding: 0.5rem 0.875rem; font-family: var(--font-display); font-size: 0.78rem; font-weight: 500; color: var(--color-text-muted); background: white; border: 1px solid var(--color-border); border-radius: 99px; cursor: pointer; transition: all 0.15s; }
.filter-tab:hover  { border-color: var(--color-primary); color: var(--color-primary); }
.filter-tab.active { background: var(--color-primary); border-color: var(--color-primary); color: white; font-weight: 700; }

/* Table */
.table-wrapper { background: white; border: 1px solid var(--color-border); border-radius: var(--radius-lg); overflow: hidden; overflow-x: auto; }
.data-table    { width: 100%; border-collapse: collapse; min-width: 700px; }
.data-table th { padding: 0.875rem 1rem; text-align: left; font-family: var(--font-display); font-size: 0.75rem; font-weight: 700; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.05em; background: var(--color-bg); border-bottom: 1px solid var(--color-border); }
.table-row td  { padding: 0.875rem 1rem; border-bottom: 1px solid var(--color-border); vertical-align: middle; }
.table-row:last-child td { border-bottom: none; }
.table-row:hover td { background: var(--color-bg); }
@keyframes shimmer { to { background-position: -200% 0; } }

.order-id-text   { font-family: var(--font-display); font-size: 0.875rem; font-weight: 700; color: var(--color-text-primary); margin: 0 0 0.15rem; }
.order-date-text { font-size: 0.72rem; color: var(--color-text-muted); margin: 0; }

.customer-cell   { display: flex; align-items: center; gap: 0.625rem; }
.customer-avatar { width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, var(--color-primary), var(--color-accent)); display: flex; align-items: center; justify-content: center; font-family: var(--font-display); font-size: 0.65rem; font-weight: 700; color: white; flex-shrink: 0; }
.customer-name   { font-family: var(--font-display); font-size: 0.82rem; font-weight: 600; color: var(--color-text-primary); margin: 0 0 0.1rem; }
.customer-email  { font-size: 0.72rem; color: var(--color-text-muted); margin: 0; }

.books-thumb-row  { display: flex; align-items: center; gap: 0.25rem; margin-bottom: 0.2rem; }
.mini-thumb { width: 28px; height: 36px; border-radius: 3px; overflow: hidden; border: 1px solid var(--color-border); flex-shrink: 0; }
.mini-thumb img { width: 100%; height: 100%; object-fit: cover; }
.mini-ph    { width: 100%; height: 100%; background: #e8e3db; }
.thumb-extra { font-size: 0.65rem; font-weight: 700; color: var(--color-text-muted); }
.books-count-text { font-size: 0.72rem; color: var(--color-text-muted); margin: 0; }

.order-total-cell { font-family: var(--font-display); font-size: 0.9rem; font-weight: 700; color: var(--color-accent); }

.status-pill { font-size: 0.7rem; font-weight: 700; padding: 0.25rem 0.65rem; border-radius: 99px; font-family: var(--font-display); white-space: nowrap; }
.status-pill.pending   { background: #fef9c3; color: #854d0e; }
.status-pill.paid      { background: #dcfce7; color: #15803d; }
.status-pill.shipped   { background: #dbeafe; color: #1d4ed8; }
.status-pill.completed { background: var(--color-primary-light); color: var(--color-primary); }
.status-pill.cancelled { background: #fee2e2; color: #dc2626; }

.status-select {
  padding: 0.35rem 1.75rem 0.35rem 0.6rem; border-radius: 99px;
  font-family: var(--font-display); font-size: 0.72rem; font-weight: 700;
  border: 1.5px solid; cursor: pointer; outline: none;
  background: white url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") no-repeat right 0.5rem center;
  appearance: none; transition: all 0.15s;
}
.status-select:disabled { opacity: 0.5; cursor: not-allowed; }
.status-select.pending   { border-color: #fbbf24; color: #854d0e; background-color: #fef9c3; }
.status-select.paid      { border-color: #4ade80; color: #15803d; background-color: #dcfce7; }
.status-select.shipped   { border-color: #60a5fa; color: #1d4ed8; background-color: #dbeafe; }
.status-select.completed { border-color: var(--color-primary); color: var(--color-primary); background-color: var(--color-primary-light); }
.status-select.cancelled { border-color: #f87171; color: #dc2626; background-color: #fee2e2; }

.table-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 1.25rem; flex-wrap: wrap; gap: 0.75rem; }
.table-info   { font-size: 0.8rem; color: var(--color-text-muted); }
</style>