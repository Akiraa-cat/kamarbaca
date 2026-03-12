<template>
  <div class="auth-page">
    <div class="auth-left">
      <RouterLink to="/" class="auth-logo">Kamar Baca</RouterLink>
      <div class="auth-quote">
        <p class="quote-text">"Lupa password<br>bukan akhir dari cerita.<br>Kita selalu bisa<br>mulai lagi."</p>
        <p class="quote-credit">— Tim Kamar Baca</p>
      </div>
    </div>

    <div class="auth-right">
      <div class="auth-card">
        <RouterLink to="/login" class="back-link">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <polyline points="15 18 9 12 15 6"/>
          </svg>
          Kembali ke halaman masuk
        </RouterLink>

        <template v-if="!sent">
          <div class="auth-header">
            <div class="icon-circle">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7l-8.97 5.7a1.94 1.94 0 01-2.06 0L2 7"/>
              </svg>
            </div>
            <h1 class="auth-title">Lupa Password?</h1>
            <p class="auth-subtitle">
              Tenang. Masukkan emailmu dan kami akan kirimkan link untuk reset password.
            </p>
          </div>

          <form class="auth-form" @submit.prevent="handleSubmit">
            <div class="form-group">
              <label class="form-label">Alamat Email</label>
              <input
                v-model="email"
                type="email"
                class="input-field"
                placeholder="kamu@example.com"
                required
                autocomplete="email"
              />
            </div>

            <p v-if="errorMsg" class="error-msg">{{ errorMsg }}</p>

            <button type="submit" class="btn-primary submit-btn" :disabled="isLoading">
              <svg v-if="isLoading" class="spinner" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/>
              </svg>
              {{ isLoading ? 'Mengirim...' : 'Kirim Link Reset' }}
            </button>
          </form>
        </template>

        <!-- Sent State -->
        <template v-else>
          <div class="sent-state">
            <div class="sent-icon">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5">
                <polyline points="20 6 9 17 4 12"/>
              </svg>
            </div>
            <h2 class="sent-title">Link Sudah Dikirim!</h2>
            <p class="sent-desc">
              Kami sudah kirim link reset password ke <strong>{{ email }}</strong>.
              Cek inbox kamu ya (termasuk folder spam).
            </p>
            <RouterLink to="/login" class="btn-primary" style="margin-top: 1.5rem; display: inline-flex;">
              Kembali ke Halaman Masuk
            </RouterLink>
          </div>
        </template>

        <p v-if="!sent" class="auth-switch">
          Sudah ingat passwordnya?
          <RouterLink to="/login" class="auth-switch-link">Masuk sekarang</RouterLink>
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import api from '@/services/api'

const email     = ref('')
const isLoading = ref(false)
const errorMsg  = ref('')
const sent      = ref(false)

async function handleSubmit() {
  isLoading.value = true
  errorMsg.value  = ''
  try {
    await api.post('/forgot-password', { email: email.value })
    sent.value = true
  } catch (e) {
    errorMsg.value = e.response?.data?.message || 'Terjadi kesalahan. Coba lagi.'
  } finally {
    isLoading.value = false
  }
}
</script>

<style scoped>
.auth-page { min-height: 100vh; display: grid; grid-template-columns: 1fr 1fr; }
.auth-left {
  background: linear-gradient(160deg, var(--color-primary-dark) 0%, var(--color-accent-dark) 100%);
  display: flex; flex-direction: column; justify-content: space-between; padding: 2.5rem;
}
.auth-logo { font-family: var(--font-display); font-size: 1.25rem; font-weight: 700; color: white; text-decoration: none; }
.quote-text { font-family: var(--font-display); font-size: 1.5rem; font-weight: 700; color: white; line-height: 1.4; margin: 0 0 0.75rem; }
.quote-credit { font-size: 0.85rem; color: rgba(255,255,255,0.6); margin: 0; }
.auth-right { display: flex; align-items: center; justify-content: center; padding: 2rem; background: var(--color-bg); }
.auth-card { width: 100%; max-width: 420px; }

.back-link {
  display: inline-flex; align-items: center; gap: 0.4rem;
  font-size: 0.82rem; color: var(--color-text-muted);
  text-decoration: none; margin-bottom: 2rem;
  transition: color 0.15s;
}
.back-link:hover { color: var(--color-primary); }

.icon-circle {
  width: 64px; height: 64px;
  background: var(--color-primary-light);
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  color: var(--color-primary);
  margin-bottom: 1.25rem;
}
.auth-header { margin-bottom: 2rem; }
.auth-title { font-family: var(--font-display); font-size: 1.5rem; font-weight: 700; color: var(--color-text-primary); margin: 0 0 0.5rem; }
.auth-subtitle { font-size: 0.875rem; color: var(--color-text-muted); line-height: 1.65; margin: 0; }
.auth-form { display: flex; flex-direction: column; gap: 1.25rem; }
.form-group { display: flex; flex-direction: column; gap: 0.4rem; }
.form-label { font-size: 0.82rem; font-weight: 600; color: var(--color-text-primary); font-family: var(--font-display); }
.error-msg { font-size: 0.8rem; color: #dc2626; background: #fee2e2; padding: 0.6rem 0.875rem; border-radius: var(--radius-md); margin: 0; }
.submit-btn { margin-top: 0.25rem; }

/* Sent state */
.sent-state { text-align: center; padding: 1rem 0; }
.sent-icon {
  width: 64px; height: 64px;
  background: #22c55e;
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  margin: 0 auto 1.25rem;
  box-shadow: 0 8px 24px rgba(34,197,94,0.25);
}
.sent-title { font-family: var(--font-display); font-size: 1.25rem; font-weight: 700; color: var(--color-text-primary); margin: 0 0 0.75rem; }
.sent-desc { font-size: 0.875rem; color: var(--color-text-secondary); line-height: 1.7; margin: 0; }

.auth-switch { text-align: center; font-size: 0.85rem; color: var(--color-text-muted); margin: 1.5rem 0 0; }
.auth-switch-link { color: var(--color-accent); font-weight: 600; text-decoration: none; }
.spinner { animation: spin 0.8s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }
@media (max-width: 720px) { .auth-page { grid-template-columns: 1fr; } .auth-left { display: none; } }
</style>