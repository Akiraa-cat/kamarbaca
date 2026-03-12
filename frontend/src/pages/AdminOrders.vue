<template>
  <AdminLayout>
    <div class="admin-manage-orders">
      <!-- Header -->
      <div class="manage-header">
        <div>
          <h1 class="page-title">Kelola Pesanan</h1>
          <p class="page-subtitle">Lihat dan kelola pesanan dari pelanggan</p>
        </div>
        <div class="header-stats">
          <div class="stat-card">
            <span class="stat-label">Total Pesanan</span>
            <span class="stat-value">{{ orders.length }}</span>
          </div>
          <div class="stat-card">
            <span class="stat-label">Belum Dibayar</span>
            <span class="stat-value pending">{{ pendingCount }}</span>
          </div>
          <div class="stat-card">
            <span class="stat-label">Sudah Dibayar</span>
            <span class="stat-value paid">{{ paidCount }}</span>
          </div>
        </div>
      </div>

      <!-- Bulk Actions Toolbar -->
      <div v-if="selectedOrders.length > 0" class="bulk-actions-bar">
        <span class="selection-info">{{ selectedOrders.length }} pesanan dipilih</span>
        <div class="bulk-actions-buttons">
          <button class="btn-secondary" @click="clearSelection">Batalkan Pilihan</button>
          <select v-model="bulkStatusUpdate" class="bulk-status-select" @change="bulkUpdateStatus" :disabled="isSaving">
            <option value="">-- Ubah Status --</option>
            <option value="pending">Belum Dibayar</option>
            <option value="paid">Sudah Dibayar</option>
            <option value="shipped">Dikirim</option>
            <option value="completed">Selesai</option>
          </select>
        </div>
      </div>

      <!-- Filter -->
      <div class="filter-bar">
        <select v-model="filterStatus" class="filter-select" @change="fetchOrders">
          <option value="">Semua Status</option>
          <option value="pending">Belum Dibayar</option>
          <option value="paid">Sudah Dibayar</option>
          <option value="shipped">Dikirim</option>
          <option value="completed">Selesai</option>
        </select>
      </div>

      <!-- Orders Table -->
      <div class="table-container">
        <div v-if="loading" class="loading">Memuat pesanan...</div>

        <div v-else-if="filteredOrders.length === 0" class="empty-state">
          <p>Belum ada pesanan.</p>
        </div>

        <table v-else class="data-table">
          <thead>
            <tr>
              <th style="width: 40px;">
                <input
                  type="checkbox"
                  :checked="selectedOrders.length === filteredOrders.length && filteredOrders.length > 0"
                  @change="toggleSelectAll"
                  title="Pilih semua"
                />
              </th>
              <th>ID Pesanan</th>
              <th>Pelanggan</th>
              <th>Jumlah Buku</th>
              <th>Total</th>
              <th>Status</th>
              <th>Tanggal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="order in filteredOrders" :key="order.id" :class="['order-row', order.status, { selected: selectedOrders.includes(order.id) }]">
              <td style="width: 40px;">
                <input
                  type="checkbox"
                  :checked="selectedOrders.includes(order.id)"
                  @change="toggleSelectOrder(order.id)"
                />
              </td>
              <td><strong>#{{ order.id }}</strong></td>
              <td>{{ order.user?.name }}</td>
              <td>{{ order.order_items?.length || 0 }}</td>
              <td>{{ formatPrice(order.total_price) }}</td>
              <td>
                <select
                  :value="order.status"
                  class="status-select"
                  @change="(e) => updateOrderStatus(order.id, e.target.value)"
                >
                  <option value="pending">Belum Dibayar</option>
                  <option value="paid">Sudah Dibayar</option>
                  <option value="shipped">Dikirim</option>
                  <option value="completed">Selesai</option>
                </select>
              </td>
              <td>{{ formatDate(order.created_at) }}</td>
              <td>
                <button class="btn-small btn-view" @click="viewOrder(order)">Lihat Detail</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Order Detail Modal -->
      <div v-if="selectedOrder" class="modal-backdrop" @click.self="closeModal">
        <div class="modal-content">
          <div class="modal-header">
            <h2>Detail Pesanan #{{ selectedOrder.id }}</h2>
            <button class="btn-close" @click="closeModal">&times;</button>
          </div>

          <div class="order-detail">
            <!-- Customer Info -->
            <div class="detail-section">
              <h3>Informasi Pelanggan</h3>
              <div class="info-grid">
                <div class="info-item">
                  <span class="label">Nama:</span>
                  <span class="value">{{ selectedOrder.user?.name }}</span>
                </div>
                <div class="info-item">
                  <span class="label">Email:</span>
                  <span class="value">{{ selectedOrder.user?.email }}</span>
                </div>
                <div class="info-item">
                  <span class="label">Status Pesanan:</span>
                  <span :class="['status-badge', selectedOrder.status]">
                    {{ getStatusLabel(selectedOrder.status) }}
                  </span>
                </div>
                <div class="info-item">
                  <span class="label">Tanggal Pesanan:</span>
                  <span class="value">{{ formatDate(selectedOrder.created_at) }}</span>
                </div>
              </div>
            </div>

            <!-- Items -->
            <div class="detail-section">
              <h3>Buku yang Dipesan</h3>
              <table class="items-table">
                <thead>
                  <tr>
                    <th>Buku</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="item in selectedOrder.order_items" :key="item.id">
                    <td>{{ item.book?.title }}</td>
                    <td>{{ item.quantity }}</td>
                    <td>{{ formatPrice(item.price) }}</td>
                    <td><strong>{{ formatPrice(item.quantity * item.price) }}</strong></td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Summary -->
            <div class="detail-section">
              <div class="summary-box">
                <div class="summary-row">
                  <span>Subtotal:</span>
                  <span>{{ formatPrice(selectedOrder.total_price) }}</span>
                </div>
                <div class="summary-row total">
                  <span>Total:</span>
                  <span>{{ formatPrice(selectedOrder.total_price) }}</span>
                </div>
              </div>
            </div>

            <!-- Close Button -->
            <div class="modal-actions">
              <button class="btn-secondary" @click="closeModal">Tutup</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import AdminLayout from '@/layouts/AdminLayout.vue'
import api from '@/services/api'
import { useNotificationStore } from '@/stores/notifications'

const notify = useNotificationStore()

const orders = ref([])
const selectedOrder = ref(null)
const loading = ref(false)
const isSaving = ref(false)
const filterStatus = ref('')
const selectedOrders = ref([])
const bulkStatusUpdate = ref('')

const filteredOrders = computed(() => {
  if (!filterStatus.value) return orders.value
  return orders.value.filter((o) => o.status === filterStatus.value)
})

const pendingCount = computed(() => {
  return orders.value.filter((o) => o.status === 'pending').length
})

const paidCount = computed(() => {
  return orders.value.filter((o) => o.status === 'paid').length
})

function formatPrice(price) {
  return 'Rp' + Number(price || 0).toLocaleString('id-ID')
}

function formatDate(date) {
  if (!date) return '-'
  return new Intl.DateTimeFormat('id-ID', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  }).format(new Date(date))
}

function getStatusLabel(status) {
  const labels = {
    pending: 'Belum Dibayar',
    paid: 'Sudah Dibayar',
    shipped: 'Dikirim',
    completed: 'Selesai',
  }
  return labels[status] || status
}

async function fetchOrders() {
  loading.value = true
  try {
    console.log('Fetching orders...')
    const res = await api.get('/orders')
    console.log('Orders response:', res.data)
    orders.value = res.data?.data || res.data || []
    console.log('Orders loaded:', orders.value)
  } catch (e) {
    console.error('Error fetching orders:', e)
    notify.error('Gagal memuat pesanan: ' + (e.response?.data?.message || e.message))
  } finally {
    loading.value = false
  }
}

async function updateOrderStatus(orderId, newStatus) {
  try {
    await api.patch(`/orders/${orderId}/status`, { status: newStatus })
    notify.success('Status pesanan berhasil diperbarui!')

    // Update local order
    const order = orders.value.find((o) => o.id === orderId)
    if (order) {
      order.status = newStatus
    }
    if (selectedOrder.value?.id === orderId) {
      selectedOrder.value.status = newStatus
    }
  } catch (e) {
    notify.error('Gagal memperbarui status pesanan')
  }
}

function viewOrder(order) {
  selectedOrder.value = order
}

function closeModal() {
  selectedOrder.value = null
}

// Bulk actions
function toggleSelectOrder(orderId) {
  const idx = selectedOrders.value.indexOf(orderId)
  if (idx > -1) {
    selectedOrders.value.splice(idx, 1)
  } else {
    selectedOrders.value.push(orderId)
  }
}

function toggleSelectAll() {
  if (selectedOrders.value.length === filteredOrders.value.length) {
    selectedOrders.value = []
  } else {
    selectedOrders.value = filteredOrders.value.map(o => o.id)
  }
}

function clearSelection() {
  selectedOrders.value = []
  bulkStatusUpdate.value = ''
}

async function bulkUpdateStatus() {
  if (selectedOrders.value.length === 0) {
    notify.error('Pilih minimal 1 pesanan')
    bulkStatusUpdate.value = ''
    return
  }

  if (!bulkStatusUpdate.value) {
    notify.error('Pilih status baru')
    return
  }

  isSaving.value = true
  try {
    for (const orderId of selectedOrders.value) {
      await api.patch(`/orders/${orderId}/status`, { status: bulkStatusUpdate.value })
      const order = orders.value.find(o => o.id === orderId)
      if (order) order.status = bulkStatusUpdate.value
    }
    notify.success(`Status ${selectedOrders.value.length} pesanan berhasil diperbarui!`)
    selectedOrders.value = []
    bulkStatusUpdate.value = ''
  } catch (e) {
    notify.error('Gagal memperbarui status beberapa pesanan')
  } finally {
    isSaving.value = false
  }
}

onMounted(() => {
  fetchOrders()
})
</script>

<style scoped>
.admin-manage-orders {
  display: flex;
  flex-direction: column;
  gap: 2rem;
}

.manage-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 2rem;
  flex-wrap: wrap;
}

.page-title {
  font-family: var(--font-display);
  font-size: 1.75rem;
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0 0 0.5rem;
}

.page-subtitle {
  font-size: 0.9rem;
  color: var(--color-text-muted);
  margin: 0;
}

.header-stats {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
  min-width: 400px;
}

.stat-card {
  flex: 1;
  min-width: 100px;
  background: white;
  padding: 1rem;
  border-radius: var(--radius-md);
  border: 1px solid var(--color-border);
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.stat-label {
  font-size: 0.85rem;
  color: var(--color-text-muted);
  font-weight: 500;
}

.stat-value {
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--color-text-primary);
}

.stat-value.pending {
  color: #dc2626;
}

.stat-value.paid {
  color: #16a34a;
}

.filter-bar {
  display: flex;
  gap: 1rem;
}

.filter-select {
  padding: 0.75rem;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-md);
  font-size: 0.9rem;
  min-width: 180px;
}

.table-container {
  background: white;
  border-radius: var(--radius-lg);
  border: 1px solid var(--color-border);
  overflow: hidden;
}

.loading,
.empty-state {
  padding: 3rem 2rem;
  text-align: center;
  color: var(--color-text-muted);
}

.data-table {
  width: 100%;
  border-collapse: collapse;
}

.data-table thead {
  background: var(--color-bg-secondary);
}

.data-table th {
  padding: 1rem;
  text-align: left;
  font-weight: 600;
  color: var(--color-text-primary);
  border-bottom: 2px solid var(--color-border);
}

.data-table td {
  padding: 1rem;
  border-bottom: 1px solid var(--color-border);
}

.data-table tbody tr:hover {
  background: var(--color-bg-secondary);
}

.status-select {
  padding: 0.4rem 0.6rem;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-sm);
  font-size: 0.85rem;
  cursor: pointer;
  background: white;
}

.btn-small {
  padding: 0.4rem 0.8rem;
  border: none;
  border-radius: var(--radius-sm);
  font-size: 0.85rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-view {
  background: #bfdbfe;
  color: #1e40af;
}

.btn-view:hover {
  background: #93c5fd;
}

/* Bulk Actions */
.bulk-actions-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 1.5rem;
  background: #fef3c7;
  border: 1px solid #fcd34d;
  border-radius: var(--radius-md);
  gap: 1rem;
  animation: slideDown 0.2s ease;
}

@keyframes slideDown {
  from { opacity: 0; transform: translateY(-10px); }
  to { opacity: 1; transform: translateY(0); }
}

.selection-info {
  font-weight: 600;
  color: #78350f;
}

.bulk-actions-buttons {
  display: flex;
  gap: 0.5rem;
}

.bulk-status-select {
  padding: 0.5rem 1rem;
  border: 1px solid #fcd34d;
  border-radius: var(--radius-md);
  background: white;
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.2s;
  font-family: var(--font-display);
}

.bulk-status-select:hover:not(:disabled) {
  background: #fffbeb;
}

.bulk-status-select:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.data-table tbody tr.selected {
  background: #f0f9ff;
}

.data-table tbody tr.selected:hover {
  background: #e0f2fe;
}

.data-table input[type="checkbox"] {
  cursor: pointer;
  accent-color: var(--color-accent);
}

.modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.modal-content {
  background: white;
  border-radius: var(--radius-lg);
  max-width: 600px;
  width: 90%;
  max-height: 90vh;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1.5rem;
  border-bottom: 1px solid var(--color-border);
  position: sticky;
  top: 0;
  background: white;
}

.modal-header h2 {
  font-family: var(--font-display);
  font-size: 1.3rem;
  font-weight: 700;
  margin: 0;
  color: var(--color-text-primary);
}

.btn-close {
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
  color: var(--color-text-muted);
  padding: 0;
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: var(--radius-sm);
}

.btn-close:hover {
  background: var(--color-bg-secondary);
  color: var(--color-text-primary);
}

.order-detail {
  padding: 1.5rem;
  display: flex;
  flex-direction: column;
  gap: 2rem;
}

.detail-section {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.detail-section h3 {
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0;
  font-size: 1rem;
}

.info-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.5rem;
  padding: 1rem;
  background: var(--color-bg-secondary);
  border-radius: var(--radius-md);
}

.info-item {
  display: flex;
  flex-direction: column;
  gap: 0.3rem;
}

.info-item .label {
  font-weight: 600;
  font-size: 0.85rem;
  color: var(--color-text-muted);
}

.info-item .value {
  color: var(--color-text-primary);
}

.status-badge {
  display: inline-block;
  padding: 0.4rem 0.8rem;
  border-radius: var(--radius-md);
  font-size: 0.85rem;
  font-weight: 600;
  width: fit-content;
}

.status-badge.pending {
  background: #fee2e2;
  color: #991b1b;
}

.status-badge.paid {
  background: #dcfce7;
  color: #166534;
}

.status-badge.shipped {
  background: #dbeafe;
  color: #1e40af;
}

.status-badge.completed {
  background: #e0e7ff;
  color: #3730a3;
}

.items-table {
  width: 100%;
  border-collapse: collapse;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-md);
  overflow: hidden;
}

.items-table thead {
  background: var(--color-bg-secondary);
}

.items-table th {
  padding: 0.75rem;
  text-align: left;
  font-weight: 600;
  border-bottom: 1px solid var(--color-border);
  font-size: 0.9rem;
}

.items-table td {
  padding: 0.75rem;
  border-bottom: 1px solid var(--color-border);
}

.items-table tbody tr:last-child td {
  border-bottom: none;
}

.summary-box {
  padding: 1rem;
  background: var(--color-bg-secondary);
  border-radius: var(--radius-md);
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.summary-row {
  display: flex;
  justify-content: space-between;
  font-weight: 500;
}

.summary-row.total {
  font-size: 1.1rem;
  font-weight: 700;
  padding-top: 0.5rem;
  border-top: 1px solid var(--color-border);
  color: var(--color-primary);
}

.modal-actions {
  display: flex;
  gap: 1rem;
  padding: 1rem;
  border-top: 1px solid var(--color-border);
}

.btn-secondary {
  flex: 1;
  padding: 0.75rem;
  border: 1px solid var(--color-border);
  background: white;
  border-radius: var(--radius-md);
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.2s;
}

.btn-secondary:hover {
  background: var(--color-bg-secondary);
}
</style>
