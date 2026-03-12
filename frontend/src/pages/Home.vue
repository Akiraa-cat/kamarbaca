<template>
  <div class="page-home">
    <Navbar />

    <!-- ── Hero Section ────────────────────────────────────────────────────── -->
    <section class="hero-section">
      <div class="section-container">
        <div class="hero-grid">
          <!-- Left: Copy -->
          <div class="hero-content">
            <span class="badge badge-accent hero-badge">
              🌟 Rekomendasi minggu ini
            </span>

            <h1 class="hero-title">
              Buku bukan<br>
              <span class="hero-underline">cuma bacaan,</span><br>
              tapi pelarian yang<br>
              ngerti kamu.
            </h1>

            <p class="hero-desc">
              Cari buku tapi males yang berat-berat?<br>
              Tenang, Kamar Baca punya banyak bacaan ringan, dalem, dan jujur.<br>
              Cocok buat kamu yang pengen baca tanpa drama.
            </p>

            <div class="hero-ctas">
              <RouterLink to="/rak-buku" class="btn-accent">
                Jelajahi Buku
              </RouterLink>
              <RouterLink to="/survei-bacaan" class="btn-outline">
                Isi Survey Bacaanmu
              </RouterLink>
            </div>

            <!-- Stats -->
            <div class="hero-stats">
              <div class="stat-item">
                <span class="stat-number">2,718</span>
                <span class="stat-label">pembaca puas</span>
              </div>
              <div class="stat-divider" />
              <div class="stat-item">
                <span class="stat-number">1200+</span>
                <span class="stat-label">buku pilihan</span>
              </div>
              <div class="stat-divider" />
              <div class="stat-item">
                <span class="stat-number">4.8 ★</span>
                <span class="stat-label">dari hati, bukan hype</span>
              </div>
            </div>
          </div>

          <!-- Right: Image + Fun Fact -->
          <div class="hero-visual">
            <div class="hero-image-wrapper">
              <img
                src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=600&q=80"
                alt="Koleksi buku KamarBaca"
                class="hero-img"
              />
            </div>
            <div class="fun-fact-card">
              <span class="fun-fact-emoji">☀️</span>
              <div>
                <p class="fun-fact-label">Fun Fact</p>
                <p class="fun-fact-text">4 dari 5 pembaca lebih suka baca malam, tapi 3 dari 4 ketiduran di halaman 12.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ── Trending Section ────────────────────────────────────────────────── -->
    <section class="trending-section">
      <div class="section-container">
        <h2 class="section-title">Lagi trending minggu ini</h2>

        <div v-if="books.loading" class="books-grid">
          <div v-for="n in 3" :key="n" class="book-skeleton" />
        </div>

        <div v-else class="books-grid books-grid-3">
          <BookCard
            v-for="book in trendingBooks"
            :key="book.id"
            :book="book"
            variant="popbook"
          />
        </div>
      </div>
    </section>

    <!-- ── Survey CTA ──────────────────────────────────────────────────────── -->
    <section class="survey-section">
      <div class="survey-inner">
        <h2 class="survey-title">Belum tahu mau baca apa?</h2>
        <p class="survey-desc">
          Ceritain dikit tentang selera bacamu biar kami tahu buku kayak apa yang bikin kamu betah baca berjam-jam.
        </p>
        <RouterLink to="/survei-bacaan" class="btn-outline survey-btn">
          Isi Survei Sekarang
        </RouterLink>
      </div>
    </section>

    <Footer />
  </div>
</template>

<script setup>
import { onMounted, computed } from 'vue'
import Navbar    from '@/components/common/Navbar.vue'
import Footer    from '@/components/common/Footer.vue'
import BookCard  from '@/components/books/BookCard.vue'
import { useBooksStore } from '@/stores/books'

const books = useBooksStore()

const trendingBooks = computed(() => books.books.slice(0, 3))

onMounted(() => books.fetchBooks({ per_page: 3 }))
</script>

<style scoped>
/* Hero */
.hero-section {
  padding: 4rem 0 3rem;
  background-color: var(--color-bg);
}
.hero-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 4rem;
  align-items: center;
}
.hero-badge { margin-bottom: 1.25rem; display: inline-flex; }
.hero-title {
  font-family: var(--font-display);
  font-size: clamp(2.2rem, 4vw, 3rem);
  font-weight: 700;
  color: var(--color-text-primary);
  line-height: 1.15;
  margin: 0 0 1.25rem;
  letter-spacing: -0.02em;
}
.hero-underline {
  text-decoration: underline;
  text-decoration-color: var(--color-accent);
  text-underline-offset: 4px;
  text-decoration-thickness: 3px;
}
.hero-desc {
  font-size: 0.95rem;
  color: var(--color-text-secondary);
  line-height: 1.75;
  margin: 0 0 1.75rem;
}
.hero-ctas {
  display: flex;
  gap: 0.75rem;
  flex-wrap: wrap;
  margin-bottom: 2rem;
}
.hero-stats {
  display: flex;
  align-items: center;
  gap: 1.25rem;
  padding-top: 1.5rem;
  border-top: 1px solid var(--color-border);
}
.stat-item { display: flex; flex-direction: column; gap: 0.2rem; }
.stat-number {
  font-family: var(--font-display);
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--color-text-primary);
}
.stat-label { font-size: 0.75rem; color: var(--color-text-muted); }
.stat-divider { width: 1px; height: 32px; background: var(--color-border); }

/* Hero Visual */
.hero-visual { position: relative; }
.hero-image-wrapper {
  border-radius: var(--radius-xl);
  overflow: hidden;
  box-shadow: 0 24px 64px rgba(0,0,0,0.12);
}
.hero-img {
  width: 100%;
  height: 340px;
  object-fit: cover;
  display: block;
}
.fun-fact-card {
  position: absolute;
  bottom: -1.5rem;
  right: -1rem;
  display: flex;
  align-items: flex-start;
  gap: 0.6rem;
  background: white;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-lg);
  padding: 0.75rem 1rem;
  max-width: 240px;
  box-shadow: 0 8px 24px rgba(0,0,0,0.1);
}
.fun-fact-emoji { font-size: 1.3rem; flex-shrink: 0; margin-top: 2px; }
.fun-fact-label {
  font-family: var(--font-display);
  font-size: 0.7rem;
  font-weight: 700;
  color: var(--color-accent);
  margin: 0 0 0.25rem;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}
.fun-fact-text {
  font-size: 0.78rem;
  color: var(--color-text-secondary);
  margin: 0;
  line-height: 1.5;
}

/* Trending */
.trending-section { padding: 4rem 0; }
.section-title {
  font-family: var(--font-display);
  font-size: 1.6rem;
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0 0 2rem;
  letter-spacing: -0.02em;
}
.books-grid {
  display: grid;
  gap: 1.5rem;
}
.books-grid-3 { grid-template-columns: repeat(3, 1fr); }
.book-skeleton {
  height: 450px;
  border-radius: var(--radius-lg);
  background: linear-gradient(90deg, #e8e3db 25%, #f0ece4 50%, #e8e3db 75%);
  background-size: 200% 100%;
  animation: shimmer 1.4s infinite;
}
@keyframes shimmer { to { background-position: -200% 0; } }

/* Survey CTA */
.survey-section {
  background: linear-gradient(135deg, var(--color-primary-dark) 0%, var(--color-accent-dark) 100%);
  padding: 4rem 2rem;
  margin: 0;
}
.survey-inner {
  max-width: 600px;
  margin: 0 auto;
  text-align: center;
}
.survey-title {
  font-family: var(--font-display);
  font-size: 1.8rem;
  font-weight: 700;
  color: white;
  margin: 0 0 0.75rem;
}
.survey-desc {
  font-size: 0.9rem;
  color: rgba(255,255,255,0.75);
  margin: 0 0 1.75rem;
  line-height: 1.7;
}
.survey-btn {
  background: white !important;
  color: var(--color-primary) !important;
  border-color: white !important;
}
.survey-btn:hover {
  background: rgba(255,255,255,0.9) !important;
}

@media (max-width: 900px) {
  .hero-grid { grid-template-columns: 1fr; }
  .hero-visual { display: none; }
  .books-grid-3 { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 600px) {
  .books-grid-3 { grid-template-columns: 1fr; }
}
</style>