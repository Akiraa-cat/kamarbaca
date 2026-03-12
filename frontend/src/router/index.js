// src/router/index.js
import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const routes = [
  // ── Public ──────────────────────────────────────────────────────────────
  {
    path: '/',
    name: 'Home',
    component: () => import('@/pages/Home.vue'),
    meta: { title: 'Lembar Awal — KamarBaca' },
  },
  {
    path: '/rak-buku',
    name: 'BookList',
    component: () => import('@/pages/BookList.vue'),
    meta: { title: 'Rak Buku — KamarBaca' },
  },
  {
    path: '/rak-buku/:id',
    name: 'BookDetail',
    component: () => import('@/pages/BookDetail.vue'),
    meta: { title: 'Detail Buku — KamarBaca' },
  },
  {
    path: '/tentang-kami',
    name: 'About',
    component: () => import('@/pages/About.vue'),
    meta: { title: 'Tentang Kami — KamarBaca' },
  },
  {
    path: '/survei-bacaan',
    name: 'Survey',
    component: () => import('@/pages/Survey.vue'),
    meta: { title: 'Survei Bacaan — KamarBaca' },
  },

  // ── Auth (Guest only) ────────────────────────────────────────────────────
  {
    path: '/login',
    name: 'Login',
    component: () => import('@/pages/auth/Login.vue'),
    meta: { title: 'Masuk — KamarBaca', guestOnly: true },
  },
  {
    path: '/register',
    name: 'Register',
    component: () => import('@/pages/auth/Register.vue'),
    meta: { title: 'Daftar — KamarBaca', guestOnly: true },
  },
  {
    path: '/lupa-password',
    name: 'ForgotPassword',
    component: () => import('@/pages/auth/ForgotPassword.vue'),
    meta: { title: 'Lupa Password — KamarBaca', guestOnly: true },
  },

  // ── Protected (Customer + Admin) ─────────────────────────────────────────
  {
    path: '/keranjang',
    name: 'Cart',
    component: () => import('@/pages/Cart.vue'),
    meta: { title: 'Keranjang — KamarBaca', requiresAuth: true },
  },
  {
    path: '/pembayaran',
    name: 'Checkout',
    component: () => import('@/pages/Checkout.vue'),
    meta: { title: 'Pembayaran — KamarBaca', requiresAuth: true },
  },
  {
    path: '/pembayaran/selesai',
    name: 'PaymentSuccess',
    component: () => import('@/pages/PaymentSuccess.vue'),
    meta: { title: 'Pembayaran Berhasil — KamarBaca', requiresAuth: true },
  },
  {
    path: '/pesanan',
    name: 'Orders',
    component: () => import('@/pages/Orders.vue'),
    meta: { title: 'Pesanan Saya — KamarBaca', requiresAuth: true },
  },
  {
    path: '/pesanan/:id',
    name: 'OrderDetail',
    component: () => import('@/pages/OrderDetail.vue'),
    meta: { title: 'Detail Pesanan — KamarBaca', requiresAuth: true },
  },
  {
    path: '/profil',
    name: 'Profile',
    component: () => import('@/pages/Profile.vue'),
    meta: { title: 'Profil — KamarBaca', requiresAuth: true },
  },

  // ── Admin ─────────────────────────────────────────────────────────────────
  {
    path: '/admin',
    name: 'AdminDashboard',
    component: () => import('@/pages/AdminDashboard.vue'),
    meta: { title: 'Dashboard Admin — KamarBaca', requiresAuth: true, adminOnly: true },
  },
  {
    path: '/admin/buku',
    name: 'AdminBooks',
    component: () => import('@/pages/AdminBooks.vue'),
    meta: { title: 'Kelola Buku — KamarBaca', requiresAuth: true, adminOnly: true },
  },
  {
    path: '/admin/kategori',
    name: 'AdminCategories',
    component: () => import('@/pages/AdminCategories.vue'),
    meta: { title: 'Kelola Kategori — KamarBaca', requiresAuth: true, adminOnly: true },
  },
  {
    path: '/admin/pesanan',
    name: 'AdminOrders',
    component: () => import('@/pages/AdminOrders.vue'),
    meta: { title: 'Kelola Pesanan — KamarBaca', requiresAuth: true, adminOnly: true },
  },

  // ── 404 ───────────────────────────────────────────────────────────────────
  {
    path: '/:pathMatch(.*)*',
    name: 'NotFound',
    component: () => import('@/pages/NotFound.vue'),
    meta: { title: '404 — KamarBaca' },
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(to, from, savedPosition) {
    if (savedPosition) return savedPosition
    return { top: 0, behavior: 'smooth' }
  },
})

// ── Navigation Guards ──────────────────────────────────────────────────────
router.beforeEach((to, from, next) => {
  const auth = useAuthStore()

  // Update page title
  document.title = to.meta.title || 'KamarBaca'

  // Guest only routes
  if (to.meta.guestOnly && auth.isLoggedIn) {
    return next({ name: 'Home' })
  }

  // Auth required
  if (to.meta.requiresAuth && !auth.isLoggedIn) {
    return next({ name: 'Login', query: { redirect: to.fullPath } })
  }

  // Admin only
  if (to.meta.adminOnly && !auth.isAdmin) {
    return next({ name: 'Home' })
  }

  next()
})

export default router