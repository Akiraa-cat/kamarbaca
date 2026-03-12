<template>
  <div>
    <Navbar />

    <main>
      <!-- Hero -->
      <section class="about-hero">
        <div class="section-container">
          <span class="badge badge-accent hero-badge">🌿 Cerita Kami</span>
          <h1 class="about-title">
            Setiap Buku Punya Cerita,<br>Begitu Juga Kamu
          </h1>
          <p class="about-subtitle">
            Kamar Baca ada buat bantu kamu nemuin bacaan yang<br>
            nyambung sama suasana dan pikiranmu hari ini.
          </p>
        </div>

        <!-- Book Covers Display -->
        <div class="books-display">
          <div class="books-fan">
            <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=200&q=80" alt="book 1" class="fan-book fan-left" />
            <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?w=200&q=80" alt="book 2" class="fan-book fan-center" />
            <img src="https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=200&q=80" alt="book 3" class="fan-book fan-right" />
          </div>
        </div>
      </section>

      <!-- Why Section -->
      <section class="why-section">
        <div class="section-container why-grid">
          <div class="why-text">
            <p class="quote-mark">"</p>
            <h2 class="why-title">Kenapa Kamar Baca ada?</h2>
            <p class="why-body">
              Kami capek lihat orang beli buku karena tren, bukan karena pengen baca. Capek lihat rekomendasi yang cuma copas satu sama lain.
            </p>
            <p class="why-body">
              Jadi kami bikin toko kecil ini sebagai tempat kamu bisa nemuin bacaan yang jujur dan pelan-pelan.
            </p>
            <p class="why-italic">
              Bukan buat jadi best seller, tapi buat jadi teman yang tepat di waktu yang tepat
            </p>
          </div>
          <div class="why-image">
            <img
              src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=500&q=80"
              alt="Koleksi buku"
              class="why-img"
            />
          </div>
        </div>
      </section>

      <!-- Quote Banner -->
      <section class="quote-banner">
        <div class="section-container">
          <blockquote class="big-quote">
            "Aksara adalah prana.<br>napas dari pengetahuan"
          </blockquote>
          <p class="quote-caption">
            Kami hanya jadi penjaga kecil dari napas itu, menyalurkannya ke tangan yang tepat.
          </p>
        </div>
      </section>

      <!-- Mission Statement -->
      <section class="mission-section">
        <div class="section-container mission-inner">
          <div class="accent-line" />
          <h2 class="mission-title">
            Kami bukan loka terbesar, tapi<br>
            aksara di sini hidup lebih lama.
          </h2>
          <p class="mission-body">
            Setiap aksara yang kami simpan pernah hidup di tangan kami.<br>
            Kami percaya, kata yang dipilih dengan hati akan menemukan<br>
            pembacanya sendiri.
          </p>

          <!-- Stats -->
          <div class="mission-stats">
            <div class="stat-block">
              <span class="stat-num">2,718</span>
              <span class="stat-lbl">pembaca puas</span>
            </div>
            <div class="stat-block">
              <span class="stat-num">1200+</span>
              <span class="stat-lbl">buku pilihan</span>
            </div>
            <div class="stat-block">
              <span class="stat-num">4.8 ★</span>
              <span class="stat-lbl">dari hati, bukan hype</span>
            </div>
          </div>
        </div>
      </section>
    </main>

    <Footer />
  </div>
</template>

<script setup>
import Navbar from '@/components/common/Navbar.vue'
import Footer from '@/components/common/Footer.vue'
</script>

<style scoped>
/* Hero */
.about-hero {
  padding: 4rem 0 0;
  text-align: center;
  background-color: var(--color-bg);
}
.hero-badge { margin-bottom: 1.5rem; display: inline-flex; }
.about-title {
  font-family: var(--font-display);
  font-size: clamp(1.8rem, 3.5vw, 2.8rem);
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0 0 1rem;
  line-height: 1.2;
  letter-spacing: -0.025em;
}
.about-subtitle {
  font-size: 0.95rem;
  color: var(--color-text-secondary);
  line-height: 1.75;
  margin: 0 auto;
  max-width: 520px;
}
.books-display {
  display: flex;
  justify-content: center;
  margin-top: 3rem;
  overflow: hidden;
}
.books-fan {
  display: flex;
  align-items: flex-end;
  justify-content: center;
  gap: -2rem;
  position: relative;
  height: 340px;
}
.fan-book {
  width: 200px;
  height: 300px;
  object-fit: cover;
  border-radius: var(--radius-md);
  box-shadow: 0 16px 48px rgba(0,0,0,0.18);
}
.fan-left {
  transform: rotate(-8deg) translateX(30px) translateY(10px);
  z-index: 1;
}
.fan-center {
  transform: translateY(0);
  z-index: 3;
}
.fan-right {
  transform: rotate(8deg) translateX(-30px) translateY(10px);
  z-index: 2;
}

/* Why */
.why-section { padding: 5rem 0; background: var(--color-bg); }
.why-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 4rem;
  align-items: center;
}
.quote-mark {
  font-family: var(--font-display);
  font-size: 5rem;
  color: var(--color-accent-light-active);
  line-height: 1;
  margin: 0 0 -1.5rem;
}
.why-title {
  font-family: var(--font-display);
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0 0 1rem;
}
.why-body {
  font-size: 0.9rem;
  color: var(--color-text-secondary);
  line-height: 1.75;
  margin: 0 0 0.75rem;
}
.why-italic {
  font-size: 0.875rem;
  color: var(--color-text-muted);
  font-style: italic;
  margin: 0.5rem 0 0;
  line-height: 1.6;
}
.why-img {
  width: 100%;
  border-radius: var(--radius-xl);
  box-shadow: 0 16px 48px rgba(0,0,0,0.12);
}

/* Quote Banner */
.quote-banner {
  background: white;
  padding: 5rem 2rem;
  text-align: center;
}
.big-quote {
  font-family: var(--font-display);
  font-size: clamp(1.6rem, 3vw, 2.4rem);
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0 0 1rem;
  font-style: normal;
  letter-spacing: -0.02em;
  line-height: 1.3;
}
.quote-caption {
  font-size: 0.9rem;
  color: var(--color-text-secondary);
  margin: 0 auto;
  max-width: 400px;
}

/* Mission */
.mission-section { padding: 5rem 0 6rem; background: var(--color-bg); }
.mission-inner { text-align: center; max-width: 680px; margin: 0 auto; }
.accent-line {
  width: 48px; height: 3px;
  background: var(--color-accent);
  margin: 0 auto 2rem;
  border-radius: 2px;
}
.mission-title {
  font-family: var(--font-display);
  font-size: clamp(1.4rem, 2.5vw, 2rem);
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0 0 1rem;
  line-height: 1.3;
}
.mission-body {
  font-size: 0.9rem;
  color: var(--color-text-secondary);
  line-height: 1.8;
  margin: 0 0 2.5rem;
}
.mission-stats {
  display: flex;
  justify-content: center;
  gap: 3rem;
}
.stat-block { display: flex; flex-direction: column; align-items: center; gap: 0.3rem; }
.stat-num {
  font-family: var(--font-display);
  font-size: 1.4rem;
  font-weight: 700;
  color: var(--color-accent);
}
.stat-lbl {
  font-size: 0.78rem;
  color: var(--color-text-muted);
}

@media (max-width: 768px) {
  .why-grid { grid-template-columns: 1fr; }
  .why-image { order: -1; }
  .books-fan { transform: scale(0.75); transform-origin: center bottom; }
  .mission-stats { gap: 1.5rem; }
}
</style>