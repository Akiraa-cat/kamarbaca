<template>
  <AdminLayout>
    <div class="admin-dashboard">
      <!-- Header -->
      <div class="dashboard-header">
        <h1 class="page-title">Dashboard Admin</h1>
        <p class="page-subtitle">Selamat datang kembali! Berikut ringkasan toko Anda.</p>
      </div>

      <!-- Stats Grid -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon">📚</div>
          <div class="stat-content">
            <p class="stat-label">Total Buku</p>
            <p class="stat-value">{{ stats.totalBooks }}</p>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon">📦</div>
          <div class="stat-content">
            <p class="stat-label">Pesanan (Bulan Ini)</p>
            <p class="stat-value">{{ stats.ordersThisMonth }}</p>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon">💰</div>
          <div class="stat-content">
            <p class="stat-label">Pendapatan (Bulan Ini)</p>
            <p class="stat-value">{{ formatPrice(stats.revenueThisMonth) }}</p>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon">👥</div>
          <div class="stat-content">
            <p class="stat-label">Total Pembeli</p>
            <p class="stat-value">{{ stats.totalCustomers }}</p>
          </div>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="quick-actions">
        <h3>Aksi Cepat</h3>
        <div class="actions-grid">
          <RouterLink to="/admin/buku" class="action-btn">
            <span>➕</span>
            <span>Tambah Buku</span>
          </RouterLink>
          <RouterLink to="/admin/pesanan" class="action-btn">
            <span>📋</span>
            <span>Lihat Pesanan</span>
          </RouterLink>
          <RouterLink to="/admin/kategori" class="action-btn">
            <span>🏷️</span>
            <span>Kelola Kategori</span>
          </RouterLink>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import AdminLayout from '@/layouts/AdminLayout.vue'
import api from '@/services/api'

const stats = ref({
  totalBooks: 0,
  ordersThisMonth: 0,
  revenueThisMonth: 0,
  totalCustomers: 0,
})

function formatPrice(price) {
  return 'Rp' + Number(price || 0).toLocaleString('id-ID')
}

onMounted(async () => {
  try {
    const res = await api.get('/admin/stats')
    if (res.data?.data) {
      stats.value = res.data.data
    }
  } catch (e) {
    console.error('Failed to load stats:', e)
  }
})
</script>

<style scoped>
.admin-dashboard {
  display: flex;
  flex-direction: column;
  gap: 2rem;
}

.dashboard-header {
  margin-bottom: 1rem;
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

/* Stats Grid */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  gap: 1.5rem;
}

.stat-card {
  background: white;
  border-radius: var(--radius-lg);
  padding: 1.5rem;
  border: 1px solid var(--color-border);
  display: flex;
  gap: 1rem;
  align-items: center;
  transition: box-shadow 0.2s;
}

.stat-card:hover {
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
}

.stat-icon {
  font-size: 2rem;
  min-width: 50px;
  text-align: center;
}

.stat-content {
  flex: 1;
}

.stat-label {
  font-size: 0.85rem;
  color: var(--color-text-muted);
  margin: 0 0 0.4rem;
  font-weight: 500;
}

.stat-value {
  font-family: var(--font-display);
  font-size: 1.8rem;
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0;
}

/* Quick Actions */
.quick-actions {
  background: white;
  border-radius: var(--radius-lg);
  padding: 1.5rem;
  border: 1px solid var(--color-border);
}

.quick-actions h3 {
  font-family: var(--font-display);
  font-size: 1rem;
  font-weight: 600;
  color: var(--color-text-primary);
  margin: 0 0 1rem;
}

.actions-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  gap: 1rem;
}

.action-btn {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.5rem;
  padding: 1.25rem;
  background: var(--color-bg-secondary);
  border-radius: var(--radius-md);
  border: 1px solid var(--color-border);
  text-decoration: none;
  color: var(--color-text-primary);
  font-weight: 500;
  transition: all 0.2s;
}

.action-btn:hover {
  background: white;
  border-color: var(--color-primary);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.action-btn span:first-child {
  font-size: 1.8rem;
}

.action-btn span:last-child {
  font-size: 0.85rem;
}
</style>
