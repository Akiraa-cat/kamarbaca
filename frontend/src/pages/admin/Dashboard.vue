<template>
  <div><Navbar /><main style="padding:3rem 0;min-height:70vh;"><div class="section-container"><h1 style="font-family:var(--font-display);font-size:1.6rem;font-weight:700;margin:0 0 0.5rem;">Dashboard Admin</h1><p style="color:var(--color-text-muted);margin:0 0 2rem;">Kelola toko KamarBaca-mu.</p><div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;"><div v-for="item in stats" :key="item.label" style="background:white;border:1px solid var(--color-border);border-radius:var(--radius-lg);padding:1.5rem;"><p style="font-size:0.8rem;color:var(--color-text-muted);margin:0 0 0.5rem;">{{item.label}}</p><p style="font-family:var(--font-display);font-size:1.8rem;font-weight:700;color:var(--color-primary);margin:0;">{{item.value}}</p></div></div><div style="display:flex;gap:0.75rem;margin-top:1.5rem;"><RouterLink to="/admin/buku" class="btn-primary">Kelola Buku</RouterLink><RouterLink to="/admin/kategori" class="btn-outline">Kelola Kategori</RouterLink><RouterLink to="/admin/pesanan" class="btn-outline">Kelola Pesanan</RouterLink></div></div></main><Footer /></div>
</template>
<script setup>
import Navbar from '@/components/common/Navbar.vue'
import Footer from '@/components/common/Footer.vue'
const stats = [
  { label: 'Total Buku',    value: '—' },
  { label: 'Total Pesanan', value: '—' },
  { label: 'Pendapatan',    value: '—' },
]
</script>