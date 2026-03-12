<template>
  <footer class="footer">
    <div class="section-container">
      <div class="footer-grid">
        <!-- Brand -->
        <div class="footer-brand">
          <h3 class="footer-logo">Kamar Baca</h3>
          <p class="footer-tagline">Menjual buku, menyulam makna.<br>Setiap aksara punya jalan pulang.</p>
        </div>

        <!-- Navigasi Cepat -->
        <div class="footer-col">
          <h4 class="footer-col-title">Navigasi Cepat</h4>
          <ul class="footer-links">
            <li><RouterLink to="/rak-buku" class="footer-link">Jelajahi Buku</RouterLink></li>
            <li><RouterLink to="/rak-buku?sort=newest" class="footer-link">Koleksi Baru</RouterLink></li>
            <li><RouterLink to="/tentang-kami" class="footer-link">Tentang Kami</RouterLink></li>
            <li><RouterLink to="/survei-bacaan" class="footer-link">Isi Survei Bacaan</RouterLink></li>
          </ul>
        </div>

        <!-- Rak Rahasia -->
        <div class="footer-col">
          <h4 class="footer-col-title">Rak Rahasia</h4>
          <ul class="footer-links">
            <li><RouterLink to="/rak-buku?tag=jarang-dibicarakan" class="footer-link">Buku yang Jarang Dibicarakan</RouterLink></li>
            <li><RouterLink to="/rak-buku?tag=favorit-tim" class="footer-link">Favorit Tim Kamar Baca</RouterLink></li>
            <li><RouterLink to="/rak-buku?tag=edisi-terbatas" class="footer-link">Edisi Terbatas</RouterLink></li>
            <li><RouterLink to="/rak-buku?tag=tengah-malam" class="footer-link">Koleksi Tengah Malam</RouterLink></li>
          </ul>
        </div>

        <!-- Tetap Terhubung -->
        <div class="footer-col">
          <h4 class="footer-col-title">Tetap Terhubung</h4>
          <p class="footer-social-desc">Tempat kami berbagi kata, cerita, dan secuil keresahan pembaca.</p>
          <div class="social-icons">
            <a href="#" class="social-icon" aria-label="Email">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                <polyline points="22,6 12,13 2,6"/>
              </svg>
            </a>
            <a href="#" class="social-icon" aria-label="Instagram">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/>
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
              </svg>
            </a>
            <a href="#" class="social-icon" aria-label="TikTok">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                <path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.29 6.29 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.19 8.19 0 004.79 1.54V6.79a4.85 4.85 0 01-1.02-.1z"/>
              </svg>
            </a>
            <a href="#" class="social-icon" aria-label="Twitter / X">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
              </svg>
            </a>
          </div>
        </div>
      </div>

      <div class="footer-bottom">
        <p>© 2025 Kamar Baca — aksara gugur, tapi makna lahir kembali dalam sunyi.</p>
      </div>
    </div>
  </footer>
</template>

<style scoped>
.footer {
  background-color: var(--color-bg-footer);
  color: rgba(255,255,255,0.75);
  padding: 3.5rem 0 1.5rem;
  margin-top: auto;
}
.footer-grid {
  display: grid;
  grid-template-columns: 1.4fr 1fr 1.2fr 1.2fr;
  gap: 2.5rem;
}
.footer-logo {
  font-family: var(--font-display);
  font-size: 1.2rem;
  font-weight: 700;
  color: white;
  margin: 0 0 0.6rem;
}
.footer-tagline {
  font-size: 0.825rem;
  line-height: 1.7;
  color: rgba(255,255,255,0.6);
  margin: 0;
}
.footer-col-title {
  font-family: var(--font-display);
  font-size: 0.875rem;
  font-weight: 600;
  color: white;
  margin: 0 0 0.875rem;
}
.footer-links {
  list-style: none;
  padding: 0;
  margin: 0;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}
.footer-link {
  font-size: 0.825rem;
  color: rgba(255,255,255,0.6);
  text-decoration: none;
  transition: color 0.15s;
}
.footer-link:hover { color: white; }
.footer-social-desc {
  font-size: 0.8rem;
  color: rgba(255,255,255,0.6);
  margin: 0 0 1rem;
  line-height: 1.6;
}
.social-icons {
  display: flex;
  gap: 0.6rem;
}
.social-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 36px; height: 36px;
  background: rgba(255,255,255,0.1);
  border-radius: 50%;
  color: rgba(255,255,255,0.7);
  text-decoration: none;
  transition: background-color 0.15s, color 0.15s;
}
.social-icon:hover {
  background-color: rgba(255,255,255,0.2);
  color: white;
}
.footer-bottom {
  margin-top: 2.5rem;
  padding-top: 1.25rem;
  border-top: 1px solid rgba(255,255,255,0.1);
  text-align: center;
}
.footer-bottom p {
  font-size: 0.775rem;
  color: rgba(255,255,255,0.4);
  margin: 0;
}
@media (max-width: 900px) {
  .footer-grid { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 560px) {
  .footer-grid { grid-template-columns: 1fr; }
}
</style>