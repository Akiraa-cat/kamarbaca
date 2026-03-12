<template>
  <div class="auth-page">
    <div class="auth-left">
      <RouterLink to="/" class="auth-logo">Kamar Baca</RouterLink>
      <div class="auth-quote">
        <p class="quote-text">"Setiap buku yang<br>kamu beli adalah<br>percakapan baru<br>yang dimulai."</p>
        <p class="quote-credit">— Tim Kamar Baca</p>
      </div>
    </div>

    <div class="auth-right">
      <div class="auth-card">
        <div class="auth-header">
          <h1 class="auth-title">Buat Akunmu</h1>
          <p class="auth-subtitle">Bergabung dengan ribuan pembaca lainnya 📚</p>
        </div>

        <form class="auth-form" @submit.prevent="handleRegister">
          <div class="form-group">
            <label class="form-label">Nama Lengkap</label>
            <input v-model="form.name" type="text" class="input-field" placeholder="Nama kamu" required />
          </div>

          <div class="form-group">
            <label class="form-label">Email</label>
            <input v-model="form.email" type="email" class="input-field" placeholder="kamu@example.com" required autocomplete="email" />
          </div>

          <div class="form-group">
            <label class="form-label">Password</label>
            <div class="input-password-wrapper">
              <input
                v-model="form.password"
                :type="showPass ? 'text' : 'password'"
                class="input-field"
                placeholder="Min. 8 karakter"
                required
                minlength="8"
              />
              <button type="button" class="eye-btn" @click="showPass = !showPass">
                <svg v-if="showPass" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>
                </svg>
                <svg v-else width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                </svg>
              </button>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Konfirmasi Password</label>
            <input
              v-model="form.password_confirmation"
              :type="showPass ? 'text' : 'password'"
              class="input-field"
              placeholder="Ulangi password"
              required
            />
            <p v-if="form.password_confirmation && form.password !== form.password_confirmation" class="field-error">
              Password tidak cocok
            </p>
          </div>

          <p v-if="errorMsg" class="error-msg">{{ errorMsg }}</p>

          <button type="submit" class="btn-primary submit-btn" :disabled="isLoading || form.password !== form.password_confirmation">
            <svg v-if="isLoading" class="spinner" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/>
            </svg>
            {{ isLoading ? 'Mendaftar...' : 'Daftar Sekarang' }}
          </button>
        </form>

        <p class="auth-switch">
          Sudah punya akun?
          <RouterLink to="/login" class="auth-switch-link">Masuk di sini</RouterLink>
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useCartStore } from '@/stores/cart'

const auth   = useAuthStore()
const cart   = useCartStore()
const router = useRouter()

const form = reactive({
  name: '', email: '', password: '', password_confirmation: '',
})
const showPass  = ref(false)
const isLoading = ref(false)
const errorMsg  = ref('')

async function handleRegister() {
  if (form.password !== form.password_confirmation) return
  
  // Validate input
  if (!form.name || !form.email || !form.password) {
    errorMsg.value = 'Semua field harus diisi.'
    return
  }

  if (form.password.length < 8) {
    errorMsg.value = 'Password minimal 8 karakter.'
    return
  }

  isLoading.value = true
  errorMsg.value  = ''
  try {
    await auth.register(form)
    await cart.fetchCart()
    
    // Redirect based on user role
    if (auth.isAdmin) {
      router.push('/admin/dashboard')
    } else {
      router.push('/')
    }
  } catch (e) {
    const status = e.response?.status
    const errors = e.response?.data?.errors
    const message = e.response?.data?.message

    if (status === 422) {
      // Validation error from server
      if (errors) {
        errorMsg.value = Object.values(errors).flat().join(' ')
      } else {
        errorMsg.value = message || 'Data tidak valid. Periksa kembali.'
      }
    } else if (status === 409) {
      // Conflict - email already exists
      errorMsg.value = '❌ Email sudah terdaftar. Gunakan email lain atau login.'
    } else if (status === 500) {
      // Server error
      errorMsg.value = '⚠️ Server sedang bermasalah. Coba lagi nanti.'
    } else {
      // Unknown error
      errorMsg.value = message || '❌ Gagal mendaftar. Coba lagi nanti.'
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
.auth-left {
  background: linear-gradient(160deg, var(--color-primary-dark) 0%, var(--color-primary) 60%, var(--color-secondary) 100%);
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
.quote-text {
  font-family: var(--font-display);
  font-size: 1.5rem;
  font-weight: 700;
  color: white;
  line-height: 1.4;
  margin: 0 0 0.75rem;
}
.quote-credit { font-size: 0.85rem; color: rgba(255,255,255,0.6); margin: 0; }
.auth-right {
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 2rem;
  background: var(--color-bg);
  overflow-y: auto;
}
.auth-card { width: 100%; max-width: 420px; }
.auth-header { margin-bottom: 2rem; }
.auth-title { font-family: var(--font-display); font-size: 1.6rem; font-weight: 700; color: var(--color-text-primary); margin: 0 0 0.4rem; }
.auth-subtitle { font-size: 0.875rem; color: var(--color-text-muted); margin: 0; }
.auth-form { display: flex; flex-direction: column; gap: 1.1rem; }
.form-group { display: flex; flex-direction: column; gap: 0.4rem; }
.form-label { font-size: 0.82rem; font-weight: 600; color: var(--color-text-primary); font-family: var(--font-display); }
.input-password-wrapper { position: relative; }
.input-password-wrapper .input-field { padding-right: 2.75rem; }
.eye-btn {
  position: absolute; right: 0.875rem; top: 50%; transform: translateY(-50%);
  background: none; border: none; cursor: pointer; color: var(--color-text-muted);
  display: flex; transition: color 0.15s;
}
.eye-btn:hover { color: var(--color-text-primary); }
.field-error { font-size: 0.75rem; color: #dc2626; margin: 0.25rem 0 0; }
.error-msg { font-size: 0.8rem; color: #dc2626; background: #fee2e2; padding: 0.6rem 0.875rem; border-radius: var(--radius-md); margin: 0; }
.submit-btn { margin-top: 0.25rem; }
.auth-switch { text-align: center; font-size: 0.85rem; color: var(--color-text-muted); margin: 1.5rem 0 0; }
.auth-switch-link { color: var(--color-accent); font-weight: 600; text-decoration: none; }
.auth-switch-link:hover { opacity: 0.75; }
.spinner { animation: spin 0.8s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }
@media (max-width: 720px) {
  .auth-page { grid-template-columns: 1fr; }
  .auth-left { display: none; }
}
</style>