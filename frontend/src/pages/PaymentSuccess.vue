<template>
  <div>
    <Navbar />
    <main class="page-content">
      <div class="section-container">
        <CheckoutStepper :steps="steps" current-step="done" class="stepper-bar" />

        <div class="success-card">
          <!-- Check Icon -->
          <div class="check-circle">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3">
              <polyline points="20 6 9 17 4 12"/>
            </svg>
          </div>

          <h2 class="success-title">Yeay, Pembayaran Berhasil!!</h2>
          <p class="success-desc">
            Terima kasih sudah beli buku di sini. Semoga buku yang kamu pilih bisa jadi teman lama kamu hari ini.
          </p>

          <!-- Order Info -->
          <div class="order-info">
            <div class="order-row">
              <span class="order-key">Order ID</span>
              <span class="order-val">{{ orderId || 'KB-2077' }}</span>
            </div>
            <div class="order-row">
              <span class="order-key">Metode Pembayaran</span>
              <span class="order-val">Dana</span>
            </div>
            <div class="order-row">
              <span class="order-key">Total Bayar</span>
              <span class="order-val price">Rp85.000,00</span>
            </div>
          </div>

          <!-- Actions -->
          <div class="success-actions">
            <RouterLink to="/" class="btn-outline">Beranda Lagi</RouterLink>
            <RouterLink to="/pesanan" class="btn-primary">Lihat Pesanan</RouterLink>
          </div>
        </div>
      </div>
    </main>
    <Footer />
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import Navbar          from '@/components/common/Navbar.vue'
import Footer          from '@/components/common/Footer.vue'
import CheckoutStepper from '@/components/common/CheckoutStepper.vue'

const route   = useRoute()
const orderId = computed(() => route.query.order)

const steps = [
  { key: 'cart',    label: 'Keranjang' },
  { key: 'payment', label: 'Pembayaran' },
  { key: 'done',    label: 'Selesai' },
]
</script>

<style scoped>
.page-content { padding: 2.5rem 0 5rem; }
.stepper-bar  { margin-bottom: 2.5rem; }
.success-card {
  max-width: 520px;
  margin: 0 auto;
  background: white;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-xl);
  padding: 3rem 2.5rem;
  text-align: center;
}
.check-circle {
  width: 72px; height: 72px;
  background: #22c55e;
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  margin: 0 auto 1.5rem;
  box-shadow: 0 8px 24px rgba(34, 197, 94, 0.3);
}
.success-title {
  font-family: var(--font-display);
  font-size: 1.4rem;
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0 0 0.75rem;
}
.success-desc {
  font-size: 0.875rem;
  color: var(--color-text-secondary);
  line-height: 1.75;
  margin: 0 0 2rem;
}
.order-info {
  background: var(--color-bg);
  border-radius: var(--radius-md);
  padding: 1.25rem;
  display: flex;
  flex-direction: column;
  gap: 0.65rem;
  margin-bottom: 2rem;
  text-align: left;
}
.order-row { display: flex; justify-content: space-between; align-items: center; }
.order-key { font-size: 0.8rem; color: var(--color-text-muted); }
.order-val { font-size: 0.85rem; font-weight: 600; color: var(--color-text-primary); font-family: var(--font-display); }
.order-val.price { color: var(--color-accent); }
.success-actions { display: flex; gap: 0.75rem; justify-content: center; flex-wrap: wrap; }
</style>