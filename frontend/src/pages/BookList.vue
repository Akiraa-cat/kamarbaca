<template>
  <div>
    <Navbar />

    <main class="page-content">
      <div class="section-container">
        <!-- Page Header -->
        <div class="page-header">
          <h1 class="page-title">Aksara dan Cerita</h1>
          <p class="page-desc">
            Di sini, setiap buku adalah percakapan kecil antara penulis dan pembaca.<br>
            Kamu tinggal mendengarkannya perlahan.
          </p>
        </div>

        <!-- Filters -->
        <div class="filter-bar">
          <div class="search-wrapper">
            <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input
              v-model="filters.search"
              type="text"
              class="search-input"
              placeholder="Ketik judul, penulis, atau sekadar rasa..."
              @input="debouncedFetch"
            />
          </div>

          <select v-model="filters.category_id" class="filter-select" @change="fetchPage(1)">
            <option value="">Pilih Kategori</option>
            <option v-for="cat in books.categories" :key="cat.id" :value="cat.id">
              {{ cat.name }}
            </option>
          </select>

          <select v-model="filters.sort" class="filter-select" @change="fetchPage(1)">
            <option value="">Pilih Berdasarkan...</option>
            <option value="newest">Terbaru</option>
            <option value="oldest">Terlama</option>
            <option value="price_asc">Harga: Terendah</option>
            <option value="price_desc">Harga: Tertinggi</option>
          </select>
        </div>

        <!-- Books Grid -->
        <div v-if="books.loading" class="books-grid">
          <div v-for="n in 12" :key="n" class="book-skeleton" />
        </div>

        <div v-else-if="books.books.length === 0" class="empty-state">
          <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" opacity="0.3">
            <path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
          </svg>
          <p>Tidak ada buku yang ditemukan.<br><span>Coba ubah filter pencarianmu.</span></p>
        </div>

        <div v-else class="books-grid">
          <BookCard v-for="book in books.books" :key="book.id" :book="book" variant="default" />
        </div>

        <!-- Pagination -->
        <div class="pagination-wrapper">
          <Pagination
            :current-page="currentPage"
            :last-page="books.meta?.last_page || 1"
            @change="fetchPage"
          />
        </div>
      </div>
    </main>

    <Footer />
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import Navbar     from '@/components/common/Navbar.vue'
import Footer     from '@/components/common/Footer.vue'
import BookCard   from '@/components/books/BookCard.vue'
import Pagination from '@/components/common/Pagination.vue'
import { useBooksStore } from '@/stores/books'

const books  = useBooksStore()
const route  = useRoute()
const router = useRouter()

const currentPage = ref(1)
const filters = reactive({
  search:      route.query.search      || '',
  category_id: route.query.category_id || '',
  sort:        route.query.sort        || '',
})

let debounceTimer = null
function debouncedFetch() {
  clearTimeout(debounceTimer)
  debounceTimer = setTimeout(() => fetchPage(1), 400)
}

async function fetchPage(page) {
  currentPage.value = page
  const params = {
    page,
    per_page: 12,
    ...(filters.search      && { search: filters.search }),
    ...(filters.category_id && { category_id: filters.category_id }),
    ...(filters.sort        && { sort: filters.sort }),
  }
  // Sync URL
  router.replace({ query: { ...params } })
  await books.fetchBooks(params)
}

onMounted(async () => {
  await books.fetchCategories()
  await fetchPage(1)
})
</script>

<style scoped>
.page-content { padding: 3rem 0 4rem; min-height: 70vh; }
.page-header  { margin-bottom: 2.5rem; }
.page-title {
  font-family: var(--font-display);
  font-size: 2rem;
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0 0 0.5rem;
  letter-spacing: -0.025em;
}
.page-desc {
  font-size: 0.9rem;
  color: var(--color-text-secondary);
  margin: 0;
  line-height: 1.7;
}
.filter-bar {
  display: flex;
  gap: 0.75rem;
  margin-bottom: 2rem;
  flex-wrap: wrap;
}
.search-wrapper {
  flex: 1;
  min-width: 240px;
  position: relative;
  display: flex;
  align-items: center;
}
.search-icon {
  position: absolute;
  left: 0.875rem;
  color: var(--color-text-muted);
  pointer-events: none;
}
.search-input {
  width: 100%;
  padding: 0.75rem 1rem 0.75rem 2.5rem;
  border: 1.5px solid var(--color-border);
  border-radius: var(--radius-full);
  font-family: var(--font-body);
  font-size: 0.875rem;
  color: var(--color-text-primary);
  background: white;
  outline: none;
  transition: border-color 0.2s, box-shadow 0.2s;
}
.search-input:focus {
  border-color: var(--color-border-focus);
  box-shadow: 0 0 0 3px rgba(61,90,71,0.08);
}
.search-input::placeholder { color: var(--color-text-muted); }
.filter-select {
  padding: 0.75rem 2.25rem 0.75rem 1rem;
  border: 1.5px solid var(--color-border);
  border-radius: var(--radius-full);
  font-family: var(--font-body);
  font-size: 0.875rem;
  color: var(--color-text-primary);
  background: white url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") no-repeat right 0.875rem center;
  appearance: none;
  cursor: pointer;
  outline: none;
  transition: border-color 0.2s;
  min-width: 160px;
}
.filter-select:focus { border-color: var(--color-border-focus); }

/* Books Grid */
.books-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 1.25rem;
  margin-bottom: 2.5rem;
}
.book-skeleton {
  height: 360px;
  border-radius: var(--radius-lg);
  background: linear-gradient(90deg, #e8e3db 25%, #f0ece4 50%, #e8e3db 75%);
  background-size: 200% 100%;
  animation: shimmer 1.4s infinite;
}
@keyframes shimmer { to { background-position: -200% 0; } }

.empty-state {
  grid-column: 1 / -1;
  text-align: center;
  padding: 5rem 1rem;
  color: var(--color-text-muted);
}
.empty-state svg { margin: 0 auto 1rem; display: block; }
.empty-state p { font-size: 0.95rem; line-height: 1.7; }
.empty-state span { color: var(--color-text-muted); font-size: 0.85rem; }

.pagination-wrapper { display: flex; justify-content: center; margin-top: 1rem; }

@media (max-width: 1024px) { .books-grid { grid-template-columns: repeat(3, 1fr); } }
@media (max-width: 768px)  { .books-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 480px)  { .books-grid { grid-template-columns: 1fr; } }
</style>