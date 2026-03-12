<template>
  <div>
    <Navbar />

    <main class="survey-page">
      <div class="section-container">

        <!-- Header -->
        <div class="survey-header">
          <span class="badge badge-accent">📖 Survei Bacaan</span>
          <h1 class="survey-title">Ceritain selera bacaanmu</h1>
          <p class="survey-desc">
            Biar kami bisa nemuin buku yang beneran cocok buat kamu — bukan sekadar best seller.
          </p>
        </div>

        <!-- Progress Bar -->
        <div class="progress-wrapper" v-if="!submitted">
          <div class="progress-info">
            <span class="progress-label">Pertanyaan {{ currentStep }} dari {{ totalSteps }}</span>
            <span class="progress-pct">{{ Math.round((currentStep / totalSteps) * 100) }}%</span>
          </div>
          <div class="progress-track">
            <div class="progress-fill" :style="{ width: (currentStep / totalSteps * 100) + '%' }" />
          </div>
        </div>

        <!-- Survey Card -->
        <div class="survey-card" v-if="!submitted">
          <Transition name="slide" mode="out-in">
            <div :key="currentStep" class="question-block">

              <!-- Step 1: Genre -->
              <div v-if="currentStep === 1">
                <p class="q-number">01 / {{ totalSteps }}</p>
                <h2 class="q-title">Genre apa yang paling kamu suka?</h2>
                <p class="q-hint">Pilih semua yang cocok</p>
                <div class="options-grid">
                  <button
                    v-for="g in genres"
                    :key="g.value"
                    class="option-chip"
                    :class="{ selected: form.genres.includes(g.value) }"
                    @click="toggleArray(form.genres, g.value)"
                  >
                    <span class="chip-emoji">{{ g.emoji }}</span>
                    {{ g.label }}
                  </button>
                </div>
              </div>

              <!-- Step 2: Reading Mood -->
              <div v-if="currentStep === 2">
                <p class="q-number">02 / {{ totalSteps }}</p>
                <h2 class="q-title">Kapan kamu biasanya baca buku?</h2>
                <p class="q-hint">Pilih satu</p>
                <div class="options-list">
                  <button
                    v-for="t in readingTimes"
                    :key="t.value"
                    class="option-card"
                    :class="{ selected: form.readingTime === t.value }"
                    @click="form.readingTime = t.value"
                  >
                    <span class="option-icon">{{ t.emoji }}</span>
                    <div>
                      <p class="option-label">{{ t.label }}</p>
                      <p class="option-sub">{{ t.sub }}</p>
                    </div>
                    <div class="option-check" v-if="form.readingTime === t.value">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                  </button>
                </div>
              </div>

              <!-- Step 3: Mood saat ini -->
              <div v-if="currentStep === 3">
                <p class="q-number">03 / {{ totalSteps }}</p>
                <h2 class="q-title">Mood kamu hari ini gimana?</h2>
                <p class="q-hint">Kami cariin buku yang nyambung sama perasaanmu</p>
                <div class="mood-grid">
                  <button
                    v-for="m in moods"
                    :key="m.value"
                    class="mood-btn"
                    :class="{ selected: form.mood === m.value }"
                    @click="form.mood = m.value"
                  >
                    <span class="mood-emoji">{{ m.emoji }}</span>
                    <span class="mood-label">{{ m.label }}</span>
                  </button>
                </div>
              </div>

              <!-- Step 4: Tebal buku -->
              <div v-if="currentStep === 4">
                <p class="q-number">04 / {{ totalSteps }}</p>
                <h2 class="q-title">Seberapa tebel buku yang kamu mau?</h2>
                <p class="q-hint">Jujur aja, nggak ada yang ngehakimin 😄</p>
                <div class="options-list">
                  <button
                    v-for="t in thickness"
                    :key="t.value"
                    class="option-card"
                    :class="{ selected: form.thickness === t.value }"
                    @click="form.thickness = t.value"
                  >
                    <span class="option-icon">{{ t.emoji }}</span>
                    <div>
                      <p class="option-label">{{ t.label }}</p>
                      <p class="option-sub">{{ t.sub }}</p>
                    </div>
                    <div class="option-check" v-if="form.thickness === t.value">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                  </button>
                </div>
              </div>

              <!-- Step 5: Free text -->
              <div v-if="currentStep === 5">
                <p class="q-number">05 / {{ totalSteps }}</p>
                <h2 class="q-title">Buku terakhir yang kamu suka apa?</h2>
                <p class="q-hint">Kalau ingat, tuliskan — kami cari yang mirip-mirip</p>
                <textarea
                  v-model="form.lastBook"
                  class="survey-textarea"
                  placeholder="Contoh: Laskar Pelangi, atau cerita tentang persahabatan di kampung..."
                  rows="4"
                />
                <p class="q-hint" style="margin-top:1rem;">Ada hal lain yang mau kamu ceritain?</p>
                <textarea
                  v-model="form.notes"
                  class="survey-textarea"
                  placeholder="Bebas tulis apapun — genre yang lagi dihindari, penulis favorit, dll."
                  rows="3"
                />
              </div>

            </div>
          </Transition>

          <!-- Navigation -->
          <div class="survey-nav">
            <button
              class="btn-outline nav-btn"
              :disabled="currentStep === 1"
              @click="currentStep--"
            >
              ← Sebelumnya
            </button>
            <button
              v-if="currentStep < totalSteps"
              class="btn-primary nav-btn"
              @click="nextStep"
            >
              Selanjutnya →
            </button>
            <button
              v-else
              class="btn-accent nav-btn"
              :disabled="isSubmitting"
              @click="submitSurvey"
            >
              <span v-if="isSubmitting">Mengirim...</span>
              <span v-else">Kirim Survei 🎉</span>
            </button>
          </div>
        </div>

        <!-- Success State -->
        <div v-if="submitted" class="success-card">
          <div class="success-icon">🎉</div>
          <h2 class="success-title">Makasih udah ngisi survei!</h2>
          <p class="success-desc">
            Kami bakal cariin rekomendasi buku yang pas buat kamu. Sambil nunggu, yuk lihat koleksi kami dulu.
          </p>
          <div class="success-actions">
            <RouterLink to="/rak-buku" class="btn-primary">Jelajahi Rak Buku</RouterLink>
            <RouterLink to="/" class="btn-outline">Kembali ke Beranda</RouterLink>
          </div>
        </div>

      </div>
    </main>

    <Footer />
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import Navbar from '@/components/common/Navbar.vue'
import Footer from '@/components/common/Footer.vue'

const currentStep  = ref(1)
const totalSteps   = 5
const isSubmitting = ref(false)
const submitted    = ref(false)

const form = reactive({
  genres:      [],
  readingTime: '',
  mood:        '',
  thickness:   '',
  lastBook:    '',
  notes:       '',
})

const genres = [
  { value: 'fiksi',       label: 'Fiksi Sastra',    emoji: '📚' },
  { value: 'nonfiksi',    label: 'Non-fiksi',        emoji: '🔍' },
  { value: 'romansa',     label: 'Romansa',          emoji: '💕' },
  { value: 'thriller',    label: 'Thriller/Misteri', emoji: '🔦' },
  { value: 'sejarah',     label: 'Sejarah',          emoji: '🏛️' },
  { value: 'self-help',   label: 'Self-Help',        emoji: '🌱' },
  { value: 'sci-fi',      label: 'Sci-Fi',           emoji: '🚀' },
  { value: 'budaya',      label: 'Budaya & Sosial',  emoji: '🌏' },
  { value: 'humor',       label: 'Humor / Santai',   emoji: '😄' },
  { value: 'spiritual',   label: 'Spiritual',        emoji: '🕊️' },
]

const readingTimes = [
  { value: 'pagi',   label: 'Pagi sambil ngopi',      sub: 'Sebelum aktivitas dimulai',       emoji: '☕' },
  { value: 'siang',  label: 'Siang di waktu istirahat', sub: 'Sejenak melarikan diri dari kerjaan', emoji: '🌤️' },
  { value: 'malam',  label: 'Malam sebelum tidur',    sub: 'Ritual wajib sebelum merem',      emoji: '🌙' },
  { value: 'random', label: 'Kapanpun ada waktu',     sub: 'Nggak terpatok waktu tertentu',   emoji: '⏰' },
]

const moods = [
  { value: 'happy',    label: 'Bahagia',   emoji: '😄' },
  { value: 'calm',     label: 'Tenang',    emoji: '😌' },
  { value: 'curious',  label: 'Penasaran', emoji: '🤔' },
  { value: 'sad',      label: 'Galau',     emoji: '😢' },
  { value: 'bored',    label: 'Bosan',     emoji: '😒' },
  { value: 'inspired', label: 'Termotivasi', emoji: '🔥' },
]

const thickness = [
  { value: 'tipis',   label: 'Tipis banget',     sub: 'Di bawah 200 halaman',        emoji: '📄' },
  { value: 'sedang',  label: 'Sedang-sedang aja', sub: '200–400 halaman',             emoji: '📖' },
  { value: 'tebal',   label: 'Makin tebal makin seneng', sub: '400+ halaman',         emoji: '📚' },
  { value: 'bebas',   label: 'Bebas, yang penting isinya', sub: 'Tebal tipis nggak masalah', emoji: '🎲' },
]

function toggleArray(arr, val) {
  const idx = arr.indexOf(val)
  if (idx === -1) arr.push(val)
  else arr.splice(idx, 1)
}

function nextStep() {
  if (currentStep.value < totalSteps) currentStep.value++
}

async function submitSurvey() {
  isSubmitting.value = true
  await new Promise(r => setTimeout(r, 1000))
  submitted.value    = true
  isSubmitting.value = false
}
</script>

<style scoped>
.survey-page { padding: 3rem 0 5rem; min-height: 70vh; }

.survey-header {
  text-align: center;
  margin-bottom: 2.5rem;
}
.survey-title {
  font-family: var(--font-display);
  font-size: clamp(1.8rem, 3vw, 2.4rem);
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0.75rem 0 0.5rem;
  letter-spacing: -0.025em;
}
.survey-desc {
  font-size: 0.95rem;
  color: var(--color-text-secondary);
  margin: 0 auto;
  max-width: 480px;
  line-height: 1.7;
}

/* Progress */
.progress-wrapper { max-width: 640px; margin: 0 auto 2rem; }
.progress-info {
  display: flex;
  justify-content: space-between;
  font-size: 0.8rem;
  font-family: var(--font-display);
  font-weight: 600;
  color: var(--color-text-muted);
  margin-bottom: 0.5rem;
}
.progress-pct { color: var(--color-accent); }
.progress-track {
  height: 6px;
  background: var(--color-primary-light);
  border-radius: 99px;
  overflow: hidden;
}
.progress-fill {
  height: 100%;
  background: linear-gradient(90deg, var(--color-primary), var(--color-accent));
  border-radius: 99px;
  transition: width 0.4s ease;
}

/* Card */
.survey-card {
  max-width: 640px;
  margin: 0 auto;
  background: white;
  border: 1px solid var(--color-border);
  border-radius: 1.25rem;
  padding: 2.5rem;
  box-shadow: 0 4px 32px rgba(0,0,0,0.06);
}
.q-number {
  font-family: var(--font-display);
  font-size: 0.75rem;
  font-weight: 700;
  color: var(--color-accent);
  letter-spacing: 0.08em;
  margin: 0 0 0.5rem;
  text-transform: uppercase;
}
.q-title {
  font-family: var(--font-display);
  font-size: 1.3rem;
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0 0 0.4rem;
  line-height: 1.3;
}
.q-hint {
  font-size: 0.82rem;
  color: var(--color-text-muted);
  margin: 0 0 1.25rem;
}

/* Genre chips */
.options-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 0.6rem;
}
.option-chip {
  display: flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.5rem 1rem;
  border: 1.5px solid var(--color-border);
  border-radius: 99px;
  background: white;
  font-family: var(--font-body);
  font-size: 0.85rem;
  color: var(--color-text-secondary);
  cursor: pointer;
  transition: all 0.15s;
}
.option-chip:hover { border-color: var(--color-primary); color: var(--color-primary); }
.option-chip.selected {
  border-color: var(--color-accent);
  background: var(--color-accent-light);
  color: var(--color-accent);
  font-weight: 600;
}
.chip-emoji { font-size: 1rem; }

/* Option cards (list) */
.options-list { display: flex; flex-direction: column; gap: 0.6rem; }
.option-card {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 0.875rem 1.1rem;
  border: 1.5px solid var(--color-border);
  border-radius: var(--radius-md);
  background: white;
  cursor: pointer;
  text-align: left;
  transition: all 0.15s;
  position: relative;
}
.option-card:hover { border-color: var(--color-primary); background: var(--color-primary-light); }
.option-card.selected { border-color: var(--color-accent); background: var(--color-accent-light); }
.option-icon { font-size: 1.5rem; flex-shrink: 0; }
.option-label { font-family: var(--font-display); font-size: 0.9rem; font-weight: 600; color: var(--color-text-primary); margin: 0 0 0.15rem; }
.option-sub   { font-size: 0.78rem; color: var(--color-text-muted); margin: 0; }
.option-check {
  position: absolute;
  right: 1rem;
  width: 24px; height: 24px;
  background: var(--color-accent);
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  color: white;
}

/* Mood grid */
.mood-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 0.75rem;
}
.mood-btn {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.4rem;
  padding: 1.25rem 0.5rem;
  border: 1.5px solid var(--color-border);
  border-radius: var(--radius-md);
  background: white;
  cursor: pointer;
  transition: all 0.15s;
}
.mood-btn:hover { border-color: var(--color-primary); background: var(--color-primary-light); }
.mood-btn.selected { border-color: var(--color-accent); background: var(--color-accent-light); }
.mood-emoji { font-size: 2rem; }
.mood-label { font-family: var(--font-display); font-size: 0.8rem; font-weight: 600; color: var(--color-text-primary); }

/* Textarea */
.survey-textarea {
  width: 100%;
  padding: 0.875rem 1rem;
  border: 1.5px solid var(--color-border);
  border-radius: var(--radius-md);
  font-family: var(--font-body);
  font-size: 0.9rem;
  color: var(--color-text-primary);
  background: white;
  resize: vertical;
  outline: none;
  transition: border-color 0.2s;
  box-sizing: border-box;
}
.survey-textarea:focus { border-color: var(--color-border-focus); box-shadow: 0 0 0 3px rgba(61,90,71,0.08); }
.survey-textarea::placeholder { color: var(--color-text-muted); }

/* Nav */
.survey-nav {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 2rem;
  padding-top: 1.5rem;
  border-top: 1px solid var(--color-border);
}
.nav-btn { min-width: 140px; }

/* Success */
.success-card {
  max-width: 520px;
  margin: 0 auto;
  text-align: center;
  background: white;
  border: 1px solid var(--color-border);
  border-radius: 1.25rem;
  padding: 3.5rem 2rem;
}
.success-icon { font-size: 4rem; margin-bottom: 1rem; }
.success-title { font-family: var(--font-display); font-size: 1.5rem; font-weight: 700; color: var(--color-text-primary); margin: 0 0 0.75rem; }
.success-desc  { font-size: 0.9rem; color: var(--color-text-secondary); line-height: 1.7; margin: 0 0 2rem; }
.success-actions { display: flex; gap: 0.75rem; justify-content: center; flex-wrap: wrap; }

/* Transition */
.slide-enter-active, .slide-leave-active { transition: all 0.25s ease; }
.slide-enter-from { opacity: 0; transform: translateX(20px); }
.slide-leave-to   { opacity: 0; transform: translateX(-20px); }

@media (max-width: 640px) {
  .survey-card { padding: 1.75rem 1.25rem; }
  .mood-grid   { grid-template-columns: repeat(2, 1fr); }
  .nav-btn     { min-width: 100px; font-size: 0.82rem; padding: 0.65rem 1rem; }
}
</style>