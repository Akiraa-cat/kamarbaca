<template>
  <header
    class="navbar-wrapper"
    :class="{ 'navbar-scrolled': isScrolled }"
  >
    <div class="section-container">
      <nav class="navbar-inner">
        <!-- Logo -->
        <RouterLink to="/" class="navbar-logo">
          <span class="logo-text">Kamar Baca</span>
        </RouterLink>

        <!-- Desktop Nav Links -->
        <ul class="navbar-links">
          <li v-for="link in navLinks" :key="link.to">
            <RouterLink
              :to="link.to"
              class="nav-link"
              :class="{ active: $route.path === link.to || $route.path.startsWith(link.to + '/') && link.to !== '/' }"
            >
              {{ link.label }}
            </RouterLink>
          </li>
        </ul>

        <!-- Right Side -->
        <div class="navbar-right">
          <!-- Cart Icon -->
          <RouterLink
            v-if="auth.isLoggedIn"
            to="/keranjang"
            class="cart-btn"
            aria-label="Keranjang belanja"
          >
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
              <line x1="3" y1="6" x2="21" y2="6"/>
              <path d="M16 10a4 4 0 01-8 0"/>
            </svg>
            <span v-if="cart.totalItems > 0" class="cart-badge">{{ cart.totalItems }}</span>
          </RouterLink>

          <!-- Guest Cart (trigger login) -->
          <button
            v-else
            class="cart-btn"
            aria-label="Keranjang belanja"
            @click="$router.push('/login')"
          >
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
              <line x1="3" y1="6" x2="21" y2="6"/>
              <path d="M16 10a4 4 0 01-8 0"/>
            </svg>
          </button>

          <!-- User Avatar / Login Button -->
          <div v-if="auth.isLoggedIn" class="user-menu" ref="userMenuRef">
            <button class="avatar-btn" @click="toggleUserMenu">
              <img
                v-if="fullAvatarUrl"
                :src="fullAvatarUrl"
                :alt="auth.user?.name"
                class="avatar-img"
              />
              <span v-else class="avatar-initials">
                {{ initials }}
              </span>
            </button>

            <!-- Dropdown -->
            <Transition name="dropdown">
              <div v-if="userMenuOpen" class="user-dropdown">
                <div class="dropdown-header">
                  <p class="dropdown-name">{{ auth.user?.name }}</p>
                  <p class="dropdown-email">{{ auth.user?.email }}</p>
                </div>
                <div class="dropdown-divider" />
                <RouterLink to="/profil" class="dropdown-item" @click="userMenuOpen = false">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                  Profil Saya
                </RouterLink>
                <RouterLink to="/pesanan" class="dropdown-item" @click="userMenuOpen = false">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                  Pesanan Saya
                </RouterLink>
                <RouterLink v-if="auth.isAdmin" to="/admin" class="dropdown-item" @click="userMenuOpen = false">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                  Dashboard Admin
                </RouterLink>
                <div class="dropdown-divider" />
                <button class="dropdown-item text-red-600" @click="handleLogoutClick">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                  Keluar
                </button>
              </div>
            </Transition>
          </div>

          <RouterLink v-else to="/login" class="btn-outline" style="padding: 0.5rem 1.25rem; font-size: 0.85rem;">
            Masuk
          </RouterLink>

          <!-- Mobile Hamburger -->
          <button class="hamburger-btn" @click="mobileMenuOpen = !mobileMenuOpen" aria-label="Menu">
            <span :class="{ open: mobileMenuOpen }" class="hamburger-icon">
              <span /><span /><span />
            </span>
          </button>
        </div>
      </nav>

      <!-- Mobile Menu -->
      <Transition name="mobile-menu">
        <div v-if="mobileMenuOpen" class="mobile-menu">
          <ul>
            <li v-for="link in navLinks" :key="link.to">
              <RouterLink
                :to="link.to"
                class="mobile-nav-link"
                @click="mobileMenuOpen = false"
              >
                {{ link.label }}
              </RouterLink>
            </li>
          </ul>
          <div class="mobile-menu-footer">
            <template v-if="!auth.isLoggedIn">
              <RouterLink to="/login" class="btn-primary" style="width: 100%;" @click="mobileMenuOpen = false">
                Masuk
              </RouterLink>
              <RouterLink to="/register" class="btn-outline" style="width: 100%; margin-top: 0.5rem;" @click="mobileMenuOpen = false">
                Daftar
              </RouterLink>
            </template>
            <template v-else>
              <button class="btn-outline" style="width: 100%;" @click="handleLogoutClick">
                Keluar
              </button>
            </template>
          </div>
        </div>
      </Transition>
    </div>
  </header>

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
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useCartStore } from '@/stores/cart'

const auth          = useAuthStore()
const cart          = useCartStore()
const router        = useRouter()
const isScrolled    = ref(false)
const userMenuOpen  = ref(false)
const mobileMenuOpen= ref(false)
const userMenuRef   = ref(null)
const showLogoutConfirm = ref(false)

const navLinks = [
  { to: '/',            label: 'Lembar Awal' },
  { to: '/rak-buku',   label: 'Rak Buku'    },
  { to: '/tentang-kami', label: 'Tentang Kami' },
  { to: '/survei-bacaan', label: 'Survei Bacaan' },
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

function toggleUserMenu() { userMenuOpen.value = !userMenuOpen.value }

function handleLogoutClick() {
  showLogoutConfirm.value = true
  userMenuOpen.value = false
}

async function confirmLogout() {
  showLogoutConfirm.value = false
  mobileMenuOpen.value = false
  await auth.logout()
  router.push('/')
}

function cancelLogout() {
  showLogoutConfirm.value = false
}

function handleScroll()  { isScrolled.value = window.scrollY > 20 }

function handleClickOutside(e) {
  if (userMenuRef.value && !userMenuRef.value.contains(e.target)) {
    userMenuOpen.value = false
  }
}

onMounted(() => {
  window.addEventListener('scroll', handleScroll)
  document.addEventListener('click', handleClickOutside)
  // Fetch cart if logged in
  if (auth.isLoggedIn) {
    cart.fetchCart()
  }
})
onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll)
  document.removeEventListener('click', handleClickOutside)
})
</script>

<style scoped>
.navbar-wrapper {
  position: sticky;
  top: 0;
  z-index: 50;
  background-color: var(--color-bg);
  border-bottom: 1px solid transparent;
  transition: border-color 0.2s, box-shadow 0.2s, background-color 0.2s;
}
.navbar-wrapper.navbar-scrolled {
  background-color: rgba(245, 242, 236, 0.95);
  backdrop-filter: blur(12px);
  border-bottom-color: var(--color-border);
  box-shadow: 0 2px 16px rgba(0,0,0,0.06);
}
.navbar-inner {
  display: flex;
  align-items: center;
  justify-content: space-between;
  height: 64px;
  gap: 2rem;
}
.navbar-logo { text-decoration: none; }
.logo-text {
  font-family: var(--font-display);
  font-size: 1.25rem;
  font-weight: 700;
  color: var(--color-text-primary);
  letter-spacing: -0.02em;
}
.navbar-links {
  display: flex;
  list-style: none;
  gap: 0.25rem;
  margin: 0;
  padding: 0;
}
.nav-link {
  font-family: var(--font-body);
  font-size: 0.9rem;
  font-weight: 500;
  color: var(--color-text-secondary);
  text-decoration: none;
  padding: 0.4rem 0.85rem;
  border-radius: var(--radius-full);
  transition: color 0.15s, background-color 0.15s;
}
.nav-link:hover, .nav-link.active {
  color: var(--color-text-primary);
  background-color: var(--color-primary-light);
}
.navbar-right {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}
.cart-btn {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: transparent;
  border: none;
  cursor: pointer;
  color: var(--color-text-secondary);
  text-decoration: none;
  transition: background-color 0.15s, color 0.15s;
}
.cart-btn:hover {
  background-color: var(--color-primary-light);
  color: var(--color-primary);
}
.cart-badge {
  position: absolute;
  top: 2px; right: 2px;
  min-width: 18px; height: 18px;
  background-color: var(--color-accent);
  color: white;
  font-size: 0.65rem;
  font-weight: 700;
  border-radius: 9999px;
  display: flex; align-items: center; justify-content: center;
  line-height: 1;
  padding: 0 4px;
}
.user-menu { position: relative; }
.avatar-btn {
  width: 36px; height: 36px;
  border-radius: 50%;
  border: 2px solid var(--color-border);
  cursor: pointer;
  overflow: hidden;
  background: transparent;
  padding: 0;
  transition: border-color 0.15s;
}
.avatar-btn:hover { border-color: var(--color-primary); }
.avatar-img { width: 100%; height: 100%; object-fit: cover; }
.avatar-initials {
  width: 100%; height: 100%;
  display: flex; align-items: center; justify-content: center;
  background-color: var(--color-primary);
  color: white;
  font-size: 0.75rem;
  font-weight: 700;
  font-family: var(--font-display);
}
.user-dropdown {
  position: absolute;
  top: calc(100% + 8px);
  right: 0;
  width: 220px;
  background: white;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-lg);
  box-shadow: 0 8px 32px rgba(0,0,0,0.12);
  overflow: hidden;
  z-index: 100;
}
.dropdown-header { padding: 0.875rem 1rem; }
.dropdown-name {
  font-family: var(--font-display);
  font-weight: 600;
  font-size: 0.9rem;
  color: var(--color-text-primary);
  margin: 0;
}
.dropdown-email {
  font-size: 0.75rem;
  color: var(--color-text-muted);
  margin: 0.15rem 0 0;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.dropdown-divider { height: 1px; background: var(--color-border); }
.dropdown-item {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  padding: 0.65rem 1rem;
  font-size: 0.875rem;
  color: var(--color-text-secondary);
  text-decoration: none;
  cursor: pointer;
  border: none;
  background: transparent;
  width: 100%;
  text-align: left;
  font-family: var(--font-body);
  transition: background-color 0.1s, color 0.1s;
}
.dropdown-item:hover {
  background-color: var(--color-primary-light);
  color: var(--color-primary);
}
/* Mobile */
.hamburger-btn { display: none; }
.hamburger-icon { display: flex; flex-direction: column; gap: 5px; cursor: pointer; }
.hamburger-icon span {
  display: block; width: 22px; height: 2px;
  background: var(--color-text-primary);
  transition: all 0.25s;
  border-radius: 2px;
}
.mobile-menu {
  padding: 1rem 0 1.5rem;
  border-top: 1px solid var(--color-border);
}
.mobile-nav-link {
  display: block;
  padding: 0.65rem 0;
  font-size: 1rem;
  font-weight: 500;
  color: var(--color-text-secondary);
  text-decoration: none;
  border-bottom: 1px solid var(--color-border);
  transition: color 0.15s;
}
.mobile-nav-link:hover { color: var(--color-primary); }
.mobile-menu-footer { margin-top: 1rem; display: flex; flex-direction: column; gap: 0.5rem; }

/* Transitions */
.dropdown-enter-active, .dropdown-leave-active {
  transition: opacity 0.15s ease, transform 0.15s ease;
}
.dropdown-enter-from, .dropdown-leave-to {
  opacity: 0;
  transform: translateY(-6px);
}
.mobile-menu-enter-active, .mobile-menu-leave-active {
  transition: opacity 0.2s ease, max-height 0.25s ease;
  overflow: hidden;
  max-height: 400px;
}
.mobile-menu-enter-from, .mobile-menu-leave-to {
  opacity: 0;
  max-height: 0;
}

/* Logout Confirmation Modal */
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

@media (max-width: 768px) {
  .navbar-links { display: none; }
  .hamburger-btn { display: flex; align-items: center; }
}
</style>