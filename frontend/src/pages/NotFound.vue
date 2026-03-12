<template>
  <div>
    <Navbar />
    <main class="notfound-page">
      <div class="notfound-inner">

        <!-- Big 404 -->
        <div class="big-404">
          <span class="num-4 left">4</span>
          <div class="book-icon">
            <svg viewBox="0 0 100 120" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect x="10" y="5" width="80" height="110" rx="6" fill="#f5f2ec" stroke="#e8e3db" stroke-width="2"/>
              <rect x="10" y="5" width="16" height="110" rx="4" fill="#3d5a47"/>
              <line x1="36" y1="30" x2="78" y2="30" stroke="#e8e3db" stroke-width="3" stroke-linecap="round"/>
              <line x1="36" y1="44" x2="78" y2="44" stroke="#e8e3db" stroke-width="3" stroke-linecap="round"/>
              <line x1="36" y1="58" x2="68" y2="58" stroke="#e8e3db" stroke-width="3" stroke-linecap="round"/>
              <line x1="36" y1="72" x2="72" y2="72" stroke="#e8e3db" stroke-width="3" stroke-linecap="round"/>
              <line x1="36" y1="86" x2="60" y2="86" stroke="#e8e3db" stroke-width="3" stroke-linecap="round"/>
              <circle cx="63" cy="87" r="20" fill="#c45b2a" opacity="0.15"/>
              <circle cx="63" cy="87" r="14" fill="#c45b2a" opacity="0.2"/>
              <path d="M56 87 L60 91 L70 81" stroke="#c45b2a" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <span class="num-4 right">4</span>
        </div>

        <!-- Text -->
        <h1 class="notfound-title">Halaman ini sudah habis dipinjam.</h1>
        <p class="notfound-desc">
          Sepertinya buku yang kamu cari sedang ada di tangan orang lain.<br>
          Tapi tenang, masih banyak cerita lain yang menunggumu!
        </p>

        <!-- Fun Quote -->
        <div class="notfound-quote">
          <span class="quote-mark">"</span>
          <span>Tersesat adalah cara lain untuk menemukan jalan baru.</span>
        </div>

        <!-- Actions -->
        <div class="notfound-actions">
          <RouterLink to="/" class="btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
              <polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
            Kembali ke Beranda
          </RouterLink>
          <RouterLink to="/rak-buku" class="btn-outline">
            Jelajahi Rak Buku
          </RouterLink>
        </div>

        <!-- Quick Links -->
        <div class="quick-links">
          <p class="quick-links-label">Atau coba halaman lain:</p>
          <div class="quick-links-row">
            <RouterLink to="/tentang-kami"   class="quick-link">Tentang Kami</RouterLink>
            <RouterLink to="/survei-bacaan"  class="quick-link">Survei Bacaan</RouterLink>
            <RouterLink to="/keranjang"      class="quick-link">Keranjang</RouterLink>
          </div>
        </div>

      </div>
    </main>
    <Footer />
  </div>
</template>

<script setup>
import Navbar from '@/components/common/Navbar.vue'
import Footer from '@/components/common/Footer.vue'
</script>

<style scoped>
.notfound-page {
  min-height: 70vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 4rem 1.5rem;
  background: var(--color-bg);
}
.notfound-inner {
  max-width: 560px;
  text-align: center;
}

/* Big 404 */
.big-404 {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 1rem;
  margin-bottom: 2rem;
  user-select: none;
}
.num-4 {
  font-family: var(--font-display);
  font-size: clamp(6rem, 15vw, 9rem);
  font-weight: 700;
  color: var(--color-primary);
  line-height: 1;
  letter-spacing: -0.04em;
  opacity: 0.85;
}
.book-icon {
  width: clamp(80px, 12vw, 110px);
  flex-shrink: 0;
  animation: float 3s ease-in-out infinite;
}
.book-icon svg { width: 100%; height: auto; }
@keyframes float {
  0%, 100% { transform: translateY(0); }
  50%       { transform: translateY(-12px); }
}

.notfound-title {
  font-family: var(--font-display);
  font-size: clamp(1.25rem, 3vw, 1.6rem);
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0 0 0.75rem;
  line-height: 1.3;
}
.notfound-desc {
  font-size: 0.9rem;
  color: var(--color-text-secondary);
  line-height: 1.75;
  margin: 0 0 1.75rem;
}

.notfound-quote {
  background: var(--color-accent-light);
  border-left: 3px solid var(--color-accent);
  padding: 0.875rem 1.25rem;
  border-radius: 0 var(--radius-md) var(--radius-md) 0;
  margin-bottom: 2rem;
  font-style: italic;
  font-size: 0.875rem;
  color: var(--color-accent);
  display: flex;
  gap: 0.5rem;
  align-items: flex-start;
  text-align: left;
}
.quote-mark {
  font-size: 2rem;
  line-height: 1;
  font-style: normal;
  opacity: 0.4;
  flex-shrink: 0;
  margin-top: -4px;
}

.notfound-actions {
  display: flex;
  gap: 0.75rem;
  justify-content: center;
  flex-wrap: wrap;
  margin-bottom: 2.5rem;
}

.quick-links-label {
  font-size: 0.78rem;
  color: var(--color-text-muted);
  margin: 0 0 0.75rem;
}
.quick-links-row {
  display: flex;
  gap: 0.5rem;
  justify-content: center;
  flex-wrap: wrap;
}
.quick-link {
  font-size: 0.8rem;
  color: var(--color-text-secondary);
  text-decoration: none;
  padding: 0.3rem 0.875rem;
  border: 1px solid var(--color-border);
  border-radius: 99px;
  background: white;
  transition: all 0.15s;
}
.quick-link:hover {
  border-color: var(--color-primary);
  color: var(--color-primary);
  background: var(--color-primary-light);
}
</style>