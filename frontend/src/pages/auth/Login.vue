<template>
  <div class="auth-page">
    <div class="auth-left">
      <RouterLink to="/" class="auth-logo">Kamar Baca</RouterLink>
      <div class="auth-quote">
        <p class="quote-text">"Setiap buku adalah<br>pintu yang menunggu<br>untuk dibuka."</p>
        <p class="quote-credit">— Tim Kamar Baca</p>
      </div>
    </div>

    <div class="auth-right">
      <div class="auth-card">
        <div class="auth-header">
          <h1 class="auth-title">Masuk ke Akunmu</h1>
          <p class="auth-subtitle">Selamat datang kembali, pembaca setia 👋</p>
        </div>

        <form class="auth-form" @submit.prevent="handleLogin">
          <div class="form-group">
            <label class="form-label">Email atau Nama Pengguna</label>
            <input
              v-model="form.credential"
              type="text"
              class="input-field"
              placeholder="Email atau nama kamu"
              required
              autocomplete="off"
            />
          </div>

          <div class="form-group">
            <div class="label-row">
              <label class="form-label">Kata Sandi</label>
            </div>
            <div class="input-password-wrapper">
              <input
              v-model="form.password"
                :type="showPassword ? 'text' : 'password'"
                class="input-field"
                placeholder="••••••••"
                required
                autocomplete="current-password"
              />
              <button type="button" class="eye-btn" @click="showPassword = !showPassword">
                <svg v-if="showPassword" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>
                </svg>
                <svg v-else width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                </svg>
              </button>
            </div>
            <RouterLink to="/lupa-password" class="forgot-link">Lupa password?</RouterLink>
          </div>

          <p v-if="errorMsg" class="error-msg">{{ errorMsg }}</p>

          <button type="submit" class="btn-primary submit-btn" :disabled="isLoading">
            <svg v-if="isLoading" class="spinner" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/>
            </svg>
            {{ isLoading ? 'Sedang masuk...' : 'Masuk' }}
          </button>
        </form>

        <p class="auth-switch">
          Belum punya akun?
          <RouterLink to="/register" class="auth-switch-link">Daftar sekarang</RouterLink>
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useCartStore } from '@/stores/cart'

const auth    = useAuthStore()
const cart    = useCartStore()
const router  = useRouter()
const route   = useRoute()

const form = reactive({ credential: '', password: '' })
const showPassword = ref(false)
const isLoading    = ref(false)
const errorMsg     = ref('')

async function handleLogin() {
  isLoading.value = true
  errorMsg.value  = ''
  
  // Validate input
  if (!form.credential || !form.password) {
    errorMsg.value = 'Email/nama dan password harus diisi.'
    isLoading.value = false
    return
  }

  try {
    await auth.login(form)
    await cart.fetchCart()
    
    // Clear error message on successful login
    errorMsg.value = ''
    
    // Redirect based on user role
    if (auth.isAdmin) {
      router.push('/admin')
    } else {
      const redirect = route.query.redirect || '/'
      router.push(redirect)
    }
  } catch (e) {
    const status = e.response?.status
    const message = e.response?.data?.message
    
    if (status === 422) {
      // Validation error
      errorMsg.value = message || 'Email/nama atau password tidak valid.'
    } else if (status === 401) {
      // Unauthorized - show specific message from backend
      errorMsg.value = message || '❌ Email/nama atau password salah.'
    } else if (status === 429) {
      // Too many attempts
      errorMsg.value = '⏱️ Terlalu banyak percobaan. Coba lagi nanti.'
    } else if (status === 500) {
      // Server error
      errorMsg.value = '⚠️ Server sedang bermasalah. Coba lagi nanti.'
    } else {
      // Network error or unknown
      errorMsg.value = message || '❌ Gagal login. Pastikan koneksi internet stabil.'
    }
  } finally {
    isLoading.value = false
  }
}
</script>

<style scoped>
.auth-page {
  min-height: 100vh;
  display: grid;
  grid-template-columns: 1fr 1fr;
}

/* Left decorative panel */
.auth-left {
  background: linear-gradient(160deg, var(--color-primary-dark) 0%, var(--color-primary) 60%, var(--color-accent-dark) 100%);
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  padding: 2.5rem;
}
.auth-logo {
  font-family: var(--font-display);
  font-size: 1.25rem;
  font-weight: 700;
  color: white;
  text-decoration: none;
}
.auth-quote { padding-bottom: 2rem; }
.quote-text {
  font-family: var(--font-display);
  font-size: 1.6rem;
  font-weight: 700;
  color: white;
  line-height: 1.4;
  margin: 0 0 0.75rem;
}
.quote-credit {
  font-size: 0.85rem;
  color: rgba(255,255,255,0.6);
  margin: 0;
}

/* Right form panel */
.auth-right {
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 2rem;
  background: var(--color-bg);
}
.auth-card {
  width: 100%;
  max-width: 420px;
}
.auth-header { margin-bottom: 2rem; }
.auth-title {
  font-family: var(--font-display);
  font-size: 1.6rem;
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0 0 0.4rem;
}
.auth-subtitle {
  font-size: 0.875rem;
  color: var(--color-text-muted);
  margin: 0;
}
.auth-form  { display: flex; flex-direction: column; gap: 1.25rem; }
.form-group { display: flex; flex-direction: column; gap: 0.4rem; }
.form-label { font-size: 0.82rem; font-weight: 600; color: var(--color-text-primary); font-family: var(--font-display); }
.label-row  { display: flex; justify-content: space-between; align-items: center; }
.forgot-link {
  font-size: 0.78rem;
  color: var(--color-accent);
  text-decoration: none;
  font-weight: 500;
  transition: opacity 0.15s;
  text-align: right;
}
.forgot-link:hover { opacity: 0.75; }
.input-password-wrapper { position: relative; }
.input-password-wrapper .input-field { padding-right: 2.75rem; }
.eye-btn {
  position: absolute;
  right: 0.875rem;
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  cursor: pointer;
  color: var(--color-text-muted);
  display: flex;
  transition: color 0.15s;
}
.eye-btn:hover { color: var(--color-text-primary); }
.error-msg {
  font-size: 0.8rem;
  color: #dc2626;
  background: #fee2e2;
  padding: 0.6rem 0.875rem;
  border-radius: var(--radius-md);
  margin: 0;
}
.submit-btn { margin-top: 0.5rem; }
.auth-switch {
  text-align: center;
  font-size: 0.85rem;
  color: var(--color-text-muted);
  margin: 1.5rem 0 0;
}
.auth-switch-link {
  color: var(--color-accent);
  font-weight: 600;
  text-decoration: none;
  transition: opacity 0.15s;
}
.auth-switch-link:hover { opacity: 0.75; }
.spinner { animation: spin 0.8s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }

@media (max-width: 720px) {
  .auth-page { grid-template-columns: 1fr; }
  .auth-left { display: none; }
}
</style>