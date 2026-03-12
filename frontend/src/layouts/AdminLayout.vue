<template>
  <div class="admin-container">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
      <!-- Logo -->
      <div class="sidebar-header">
        <h2 class="sidebar-logo">Kamar Baca</h2>
        <p class="sidebar-subtitle">Admin Panel</p>
      </div>

      <!-- Nav Menu -->
      <nav class="sidebar-nav">
        <RouterLink
          v-for="item in menuItems"
          :key="item.to"
          :to="item.to"
          class="nav-item"
          :class="{ active: isActive(item.to) }"
        >
          <span class="nav-icon">{{ item.icon }}</span>
          <span class="nav-label">{{ item.label }}</span>
          <span v-if="item.badge" class="nav-badge">{{ item.badge }}</span>
        </RouterLink>
      </nav>

      <!-- User Info -->
      <div class="sidebar-footer">
        <div class="user-card">
          <div class="user-avatar">
            <img
              v-if="fullAvatarUrl"
              :src="fullAvatarUrl"
              :alt="auth.user?.name"
            />
            <span v-else class="avatar-initials">{{ initials }}</span>
          </div>
          <div class="user-info">
            <p class="user-name">{{ auth.user?.name }}</p>
            <p class="user-role">⚡ Admin</p>
          </div>
        </div>

        <button class="logout-btn" @click="handleLogoutClick">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
            <polyline points="16 17 21 12 16 7"/>
            <line x1="21" y1="12" x2="9" y2="12"/>
          </svg>
          Keluar
        </button>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="admin-content">
      <slot />
    </main>
  </div>

  <!-- Logout Confirmation Modal -->
  <div v-if="showLogoutConfirm" class="logout-modal-backdrop" @click="cancelLogout">
    <div class="logout-modal" @click.stop>
      <h3 class="logout-modal-title">Anda yakin ingin keluar?</h3>
      <p class="logout-modal-message">Anda akan kembali ke halaman awal setelah keluar dari akun.</p>

      <div class="logout-modal-actions">
        <button class="btn-secondary" @click="cancelLogout">Batal</button>
        <button class="btn-danger" @click="confirmLogout">Ya, Keluar</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const router = useRouter()
const route = useRoute()
const showLogoutConfirm = ref(false)

const menuItems = [
  { to: '/admin',          icon: '📊', label: 'Dashboard' },
  { to: '/admin/buku',     icon: '📚', label: 'Kelola Buku' },
  { to: '/admin/kategori', icon: '🏷️', label: 'Kelola Kategori' },
  { to: '/admin/pesanan',  icon: '📦', label: 'Kelola Pesanan' },
]

const initials = computed(() => {
  if (!auth.user?.name) return '?'
  return auth.user.name.split(' ').map(n => n[0]).join('').slice(0, 2).toUpperCase()
})

const fullAvatarUrl = computed(() => {
  if (!auth.user?.avatar) return null
  if (auth.user.avatar.startsWith('http')) return auth.user.avatar
  return `http://localhost:8000/storage/${auth.user.avatar}`
})

function isActive(path) {
  if (path === '/admin') {
    return route.path === '/admin'
  }
  return route.path === path || route.path.startsWith(path + '/')
}

function handleLogoutClick() {
  showLogoutConfirm.value = true
}

async function confirmLogout() {
  showLogoutConfirm.value = false
  await auth.logout()
  router.push('/')
}

function cancelLogout() {
  showLogoutConfirm.value = false
}
</script>

<style scoped>
.admin-container {
  display: flex;
  min-height: 100vh;
  background: var(--color-bg-primary);
}

/* Sidebar */
.admin-sidebar {
  background: var(--color-primary);
  color: white;
  display: flex;
  flex-direction: column;
  padding: 1.5rem 0;
  position: fixed;
  left: 0;
  top: 0;
  width: 260px;
  height: 100vh;
  overflow-y: auto;
  box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1);
  z-index: 100;
}

.sidebar-header {
  padding: 0 1.5rem 2rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.sidebar-logo {
  font-family: var(--font-display);
  font-size: 1.3rem;
  font-weight: 700;
  margin: 0;
  letter-spacing: -0.025em;
}

.sidebar-subtitle {
  font-size: 0.75rem;
  color: rgba(255, 255, 255, 0.7);
  margin: 0.25rem 0 0;
}

.sidebar-nav {
  flex: 1;
  display: flex;
  flex-direction: column;
  padding: 1rem 0;
  gap: 0.25rem;
}

.nav-item {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.75rem 1.5rem;
  color: rgba(255, 255, 255, 0.8);
  text-decoration: none;
  transition: all 0.2s;
  font-size: 0.9rem;
  font-weight: 500;
  position: relative;
}

.nav-item:hover {
  background: rgba(255, 255, 255, 0.1);
  color: white;
}

.nav-item.active {
  background: rgba(255, 255, 255, 0.15);
  color: white;
  border-right: 3px solid white;
  padding-right: calc(1.5rem - 3px);
}

.nav-icon {
  font-size: 1.2rem;
  min-width: 24px;
}

.nav-label {
  flex: 1;
}

.nav-badge {
  background: #dc2626;
  color: white;
  font-size: 0.7rem;
  padding: 0.2rem 0.4rem;
  border-radius: 999px;
  font-weight: 600;
}

.sidebar-footer {
  border-top: 1px solid rgba(255, 255, 255, 0.1);
  padding: 1rem 1.5rem;
}

.user-card {
  display: flex;
  gap: 0.75rem;
  align-items: center;
  margin-bottom: 0.75rem;
}

.user-avatar {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  flex-shrink: 0;
}

.user-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.avatar-initials {
  font-size: 0.8rem;
  font-weight: 600;
}

.user-info {
  min-width: 0;
}

.user-name {
  font-size: 0.85rem;
  font-weight: 600;
  margin: 0;
  color: white;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.user-role {
  font-size: 0.7rem;
  color: rgba(255, 255, 255, 0.7);
  margin: 0;
}

.logout-btn {
  width: 100%;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.6rem 0.75rem;
  background: rgba(255, 255, 255, 0.1);
  color: white;
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: var(--radius-md);
  font-size: 0.85rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
}

.logout-btn:hover {
  background: rgba(255, 255, 255, 0.15);
  border-color: rgba(255, 255, 255, 0.3);
}

/* Main Content */
.admin-content {
  flex: 1;
  margin-left: 260px;
  padding: 2rem;
  min-height: 100vh;
  overflow-y: auto;
}

/* Logout Modal */
.logout-modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1001;
  animation: fadeIn 0.2s ease;
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

.logout-modal {
  background: white;
  border-radius: var(--radius-lg);
  padding: 2rem;
  max-width: 360px;
  width: 90%;
  box-shadow: 0 20px 48px rgba(0, 0, 0, 0.15);
  animation: slideIn 0.3s ease;
}

@keyframes slideIn {
  from {
    opacity: 0;
    transform: scale(0.95);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

.logout-modal-title {
  font-family: var(--font-display);
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0 0 0.75rem;
  text-align: center;
}

.logout-modal-message {
  font-size: 0.875rem;
  color: var(--color-text-secondary);
  margin: 0 0 1.5rem;
  text-align: center;
  line-height: 1.5;
}

.logout-modal-actions {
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

.btn-danger {
  flex: 1;
  padding: 0.75rem;
  background: #dc2626;
  color: white;
  border: none;
  border-radius: var(--radius-md);
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.2s;
}

.btn-danger:hover {
  background: #b91c1c;
}

/* Mobile */
@media (max-width: 1024px) {
  .admin-container {
    grid-template-columns: 200px 1fr;
  }

  .admin-sidebar {
    width: 200px;
  }

  .admin-content {
    margin-left: 200px;
    padding: 1.5rem;
  }

  .nav-label {
    display: none;
  }

  .nav-item {
    justify-content: center;
    padding: 0.75rem;
  }

  .nav-badge {
    position: absolute;
    top: 0;
    right: 0;
  }
}
</style>
