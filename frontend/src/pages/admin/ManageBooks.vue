<template>
  <div>
    <Navbar />
    <main class="admin-page">
      <div class="section-container">

        <!-- Page Header -->
        <div class="admin-page-header">
          <div>
            <div class="breadcrumb-nav">
              <RouterLink to="/admin" class="breadcrumb-link">Dashboard</RouterLink>
              <span>/</span>
              <span>Kelola Buku</span>
            </div>
            <h1 class="admin-title">Kelola Buku</h1>
            <p class="admin-desc">{{ total }} buku tersedia di toko</p>
          </div>
          <button class="btn-primary" @click="openModal()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Tambah Buku
          </button>
        </div>

        <!-- Search + Filter -->
        <div class="admin-toolbar">
          <div class="search-box">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="position:absolute;left:0.875rem;color:var(--color-text-muted);pointer-events:none;">
              <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input
              v-model="searchQuery"
              type="text"
              class="input-field"
              style="padding-left:2.5rem;"
              placeholder="Cari judul, penulis..."
              @input="debouncedFetch"
            />
          </div>
          <select v-model="selectedCategory" class="filter-select" @change="fetchBooks(1)">
            <option value="">Semua Kategori</option>
            <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
          </select>
        </div>

        <!-- Table -->
        <div class="table-wrapper">
          <table class="data-table">
            <thead>
              <tr>
                <th style="width:60px">Cover</th>
                <th>Judul & Penulis</th>
                <th>Kategori</th>
                <th style="text-align:right">Harga</th>
                <th style="text-align:center">Stok</th>
                <th style="width:140px;text-align:center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <tr v-if="loading">
                <td colspan="6">
                  <div class="table-loading">
                    <div v-for="n in 5" :key="n" class="row-skeleton" />
                  </div>
                </td>
              </tr>
              <tr v-else-if="books.length === 0">
                <td colspan="6" class="empty-cell">
                  <div class="empty-table">
                    <span>📚</span>
                    <p>Belum ada buku</p>
                  </div>
                </td>
              </tr>
              <tr v-for="book in books" :key="book.id" v-else class="table-row">
                <td>
                  <div class="table-cover">
                    <img v-if="book.cover_image" :src="coverUrl(book.cover_image)" :alt="book.title" />
                    <div v-else class="cover-ph">📖</div>
                  </div>
                </td>
                <td>
                  <p class="book-title-cell">{{ book.title }}</p>
                  <p class="book-author-cell">{{ book.author }}</p>
                </td>
                <td>
                  <span class="category-chip">{{ book.category?.name || '—' }}</span>
                </td>
                <td class="text-right price-cell">{{ formatPrice(book.price) }}</td>
                <td class="text-center">
                  <span class="stock-chip" :class="book.stock > 5 ? 'ok' : book.stock > 0 ? 'low' : 'empty'">
                    {{ book.stock }}
                  </span>
                </td>
                <td class="text-center">
                  <div class="action-btns">
                    <button class="action-btn edit" @click="openModal(book)" title="Edit">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                        <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                      </svg>
                    </button>
                    <button class="action-btn delete" @click="confirmDelete(book)" title="Hapus">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <polyline points="3 6 5 6 21 6"/>
                        <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                        <path d="M10 11v6M14 11v6"/>
                        <path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/>
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="table-footer" v-if="lastPage > 1">
          <p class="table-info">Menampilkan {{ books.length }} dari {{ total }} buku</p>
          <Pagination :current-page="currentPage" :last-page="lastPage" @change="fetchBooks" />
        </div>

      </div>
    </main>

    <!-- ── Modal Add/Edit ───────────────────────────────────────────── -->
    <Transition name="modal">
      <div v-if="showModal" class="modal-overlay" @click.self="closeModal">
        <div class="modal-box">
          <div class="modal-header">
            <h3 class="modal-title">{{ editingBook ? 'Edit Buku' : 'Tambah Buku Baru' }}</h3>
            <button class="modal-close" @click="closeModal">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
              </svg>
            </button>
          </div>

          <form @submit.prevent="handleSubmit" class="modal-form">
            <!-- Cover Upload -->
            <div class="cover-upload-area" @click="$refs.coverInput.click()">
              <img v-if="coverPreview" :src="coverPreview" class="cover-preview-img" alt="cover preview" />
              <div v-else class="cover-upload-placeholder">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" opacity="0.4">
                  <path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <span>Klik untuk upload cover</span>
                <span class="upload-hint">JPG, PNG, WEBP — maks 2MB</span>
              </div>
              <input ref="coverInput" type="file" accept="image/*" style="display:none" @change="handleCoverChange" />
            </div>

            <div class="form-grid">
              <div class="form-group span-2">
                <label class="form-label">Judul Buku *</label>
                <input v-model="bookForm.title" type="text" class="input-field" placeholder="Masukkan judul buku" required />
              </div>
              <div class="form-group">
                <label class="form-label">Penulis *</label>
                <input v-model="bookForm.author" type="text" class="input-field" placeholder="Nama penulis" required />
              </div>
              <div class="form-group">
                <label class="form-label">Kategori *</label>
                <select v-model="bookForm.category_id" class="input-field" required>
                  <option value="">Pilih kategori</option>
                  <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label">Harga (Rp) *</label>
                <input v-model="bookForm.price" type="number" min="0" class="input-field" placeholder="85000" required />
              </div>
              <div class="form-group">
                <label class="form-label">Stok *</label>
                <input v-model="bookForm.stock" type="number" min="0" class="input-field" placeholder="50" required />
              </div>
              <div class="form-group span-2">
                <label class="form-label">Deskripsi</label>
                <textarea v-model="bookForm.description" class="input-field" rows="3" placeholder="Sinopsis singkat buku..." style="resize:vertical;" />
              </div>
            </div>

            <div v-if="formError" class="form-error">{{ formError }}</div>

            <div class="modal-footer">
              <button type="button" class="btn-outline" @click="closeModal">Batal</button>
              <button type="submit" class="btn-primary" :disabled="formLoading">
                {{ formLoading ? 'Menyimpan...' : (editingBook ? 'Simpan Perubahan' : 'Tambah Buku') }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </Transition>

    <!-- Confirm Delete Modal -->
    <Transition name="modal">
      <div v-if="deleteTarget" class="modal-overlay" @click.self="deleteTarget = null">
        <div class="confirm-box">
          <div class="confirm-icon">🗑️</div>
          <h3 class="confirm-title">Hapus buku ini?</h3>
          <p class="confirm-desc">
            <strong>{{ deleteTarget.title }}</strong> akan dihapus permanen dan tidak bisa dikembalikan.
          </p>
          <div class="confirm-actions">
            <button class="btn-outline" @click="deleteTarget = null">Batal</button>
            <button class="btn-delete" :disabled="deleteLoading" @click="handleDelete">
              {{ deleteLoading ? 'Menghapus...' : 'Ya, Hapus' }}
            </button>
          </div>
        </div>
      </div>
    </Transition>

    <Footer />
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import Navbar     from '@/components/common/Navbar.vue'
import Footer     from '@/components/common/Footer.vue'
import Pagination from '@/components/common/Pagination.vue'
import api from '@/services/api'

const books          = ref([])
const categories     = ref([])
const loading        = ref(false)
const total          = ref(0)
const currentPage    = ref(1)
const lastPage       = ref(1)
const searchQuery    = ref('')
const selectedCategory = ref('')

// Modal
const showModal   = ref(false)
const editingBook = ref(null)
const formLoading = ref(false)
const formError   = ref('')
const coverPreview = ref(null)
const coverFile    = ref(null)

const bookForm = reactive({
  title: '', author: '', category_id: '', price: '', stock: '', description: '',
})

// Delete
const deleteTarget  = ref(null)
const deleteLoading = ref(false)

function coverUrl(path) {
  if (!path) return null
  if (path.startsWith('http')) return path
  return `http://localhost:8000/storage/${path}`
}
function formatPrice(p) { return 'Rp' + Number(p||0).toLocaleString('id-ID') }

let debounceTimer = null
function debouncedFetch() {
  clearTimeout(debounceTimer)
  debounceTimer = setTimeout(() => fetchBooks(1), 400)
}

async function fetchBooks(page = 1) {
  loading.value    = true
  currentPage.value = page
  try {
    const { data } = await api.get('/books', {
      params: {
        page, per_page: 10,
        ...(searchQuery.value      && { search: searchQuery.value }),
        ...(selectedCategory.value && { category_id: selectedCategory.value }),
      }
    })
    books.value   = data.data
    total.value   = data.meta?.total    || data.data.length
    lastPage.value = data.meta?.last_page || 1
  } finally { loading.value = false }
}

async function fetchCategories() {
  const { data } = await api.get('/categories')
  categories.value = data.data
}

function openModal(book = null) {
  editingBook.value = book
  coverPreview.value = book?.cover_image ? coverUrl(book.cover_image) : null
  coverFile.value    = null
  if (book) {
    Object.assign(bookForm, {
      title: book.title, author: book.author, category_id: book.category_id,
      price: book.price, stock: book.stock, description: book.description || '',
    })
  } else {
    Object.assign(bookForm, { title:'', author:'', category_id:'', price:'', stock:'', description:'' })
  }
  formError.value = ''
  showModal.value = true
}

function closeModal() { showModal.value = false; editingBook.value = null }

function handleCoverChange(e) {
  const file = e.target.files[0]
  if (!file) return
  coverFile.value    = file
  coverPreview.value = URL.createObjectURL(file)
}

async function handleSubmit() {
  formLoading.value = true
  formError.value   = ''
  try {
    const fd = new FormData()
    Object.entries(bookForm).forEach(([k, v]) => { if (v !== '') fd.append(k, v) })
    if (coverFile.value) fd.append('cover_image', coverFile.value)

    if (editingBook.value) {
      fd.append('_method', 'PUT')
      await api.post(`/books/${editingBook.value.id}`, fd, { headers: {'Content-Type':'multipart/form-data'} })
    } else {
      await api.post('/books', fd, { headers: {'Content-Type':'multipart/form-data'} })
    }
    closeModal()
    await fetchBooks(currentPage.value)
  } catch (e) {
    const errs = e.response?.data?.errors
    formError.value = errs ? Object.values(errs).flat().join(' ') : (e.response?.data?.message || 'Gagal menyimpan.')
  } finally { formLoading.value = false }
}

function confirmDelete(book) { deleteTarget.value = book }

async function handleDelete() {
  if (!deleteTarget.value) return
  deleteLoading.value = true
  try {
    await api.delete(`/books/${deleteTarget.value.id}`)
    deleteTarget.value = null
    await fetchBooks(currentPage.value)
  } finally { deleteLoading.value = false }
}

onMounted(async () => {
  await fetchCategories()
  await fetchBooks()
})
</script>

<style scoped>
.admin-page { padding: 2.5rem 0 5rem; min-height: 70vh; }

.admin-page-header {
  display: flex; justify-content: space-between; align-items: flex-end;
  margin-bottom: 1.75rem; flex-wrap: wrap; gap: 1rem;
}
.breadcrumb-nav { display: flex; align-items: center; gap: 0.5rem; font-size: 0.78rem; color: var(--color-text-muted); margin-bottom: 0.3rem; }
.breadcrumb-link { color: var(--color-text-muted); text-decoration: none; transition: color 0.15s; }
.breadcrumb-link:hover { color: var(--color-primary); }
.admin-title { font-family: var(--font-display); font-size: 1.6rem; font-weight: 700; color: var(--color-text-primary); margin: 0 0 0.2rem; }
.admin-desc  { font-size: 0.82rem; color: var(--color-text-muted); margin: 0; }

/* Toolbar */
.admin-toolbar { display: flex; gap: 0.75rem; margin-bottom: 1.25rem; flex-wrap: wrap; }
.search-box    { flex: 1; min-width: 220px; position: relative; }
.filter-select {
  padding: 0.75rem 2.25rem 0.75rem 1rem; border: 1.5px solid var(--color-border);
  border-radius: var(--radius-full); font-family: var(--font-body); font-size: 0.875rem;
  color: var(--color-text-primary); background: white url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") no-repeat right 0.875rem center;
  appearance: none; cursor: pointer; outline: none; min-width: 160px;
}

/* Table */
.table-wrapper { background: white; border: 1px solid var(--color-border); border-radius: var(--radius-lg); overflow: hidden; }
.data-table    { width: 100%; border-collapse: collapse; }
.data-table th {
  padding: 0.875rem 1rem; text-align: left;
  font-family: var(--font-display); font-size: 0.75rem; font-weight: 700;
  color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.05em;
  background: var(--color-bg); border-bottom: 1px solid var(--color-border);
}
.table-row td { padding: 0.875rem 1rem; border-bottom: 1px solid var(--color-border); vertical-align: middle; }
.table-row:last-child td { border-bottom: none; }
.table-row:hover td { background: var(--color-bg); }
.text-right  { text-align: right; }
.text-center { text-align: center; }

.table-loading { display: flex; flex-direction: column; gap: 0.5rem; padding: 1rem; }
.row-skeleton  { height: 52px; border-radius: var(--radius-sm); background: linear-gradient(90deg,#e8e3db 25%,#f0ece4 50%,#e8e3db 75%); background-size: 200% 100%; animation: shimmer 1.4s infinite; }
@keyframes shimmer { to { background-position: -200% 0; } }
.empty-cell    { text-align: center; padding: 3rem !important; }
.empty-table   { display: flex; flex-direction: column; align-items: center; gap: 0.5rem; color: var(--color-text-muted); }
.empty-table span { font-size: 2.5rem; }
.empty-table p    { font-size: 0.875rem; margin: 0; }

.table-cover { width: 40px; height: 52px; border-radius: 4px; overflow: hidden; border: 1px solid var(--color-border); }
.table-cover img { width: 100%; height: 100%; object-fit: cover; }
.cover-ph { width: 100%; height: 100%; background: var(--color-bg); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }

.book-title-cell  { font-family: var(--font-display); font-size: 0.875rem; font-weight: 600; color: var(--color-text-primary); margin: 0 0 0.15rem; }
.book-author-cell { font-size: 0.75rem; color: var(--color-text-muted); margin: 0; }

.category-chip { font-size: 0.72rem; padding: 0.2rem 0.6rem; background: var(--color-primary-light); color: var(--color-primary); border-radius: 99px; font-weight: 600; font-family: var(--font-display); }
.price-cell    { font-family: var(--font-display); font-size: 0.875rem; font-weight: 700; color: var(--color-accent); }

.stock-chip { font-size: 0.72rem; font-weight: 700; padding: 0.2rem 0.6rem; border-radius: 99px; font-family: var(--font-display); }
.stock-chip.ok    { background: #dcfce7; color: #15803d; }
.stock-chip.low   { background: #fef9c3; color: #854d0e; }
.stock-chip.empty { background: #fee2e2; color: #dc2626; }

.action-btns { display: flex; gap: 0.35rem; justify-content: center; }
.action-btn  { width: 32px; height: 32px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); background: white; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.15s; }
.action-btn.edit:hover   { background: var(--color-primary-light); border-color: var(--color-primary); color: var(--color-primary); }
.action-btn.delete:hover { background: #fee2e2; border-color: #fca5a5; color: #dc2626; }

.table-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 1.25rem; flex-wrap: wrap; gap: 0.75rem; }
.table-info   { font-size: 0.8rem; color: var(--color-text-muted); }

/* Modal */
.modal-overlay {
  position: fixed; inset: 0; background: rgba(0,0,0,0.45); z-index: 200;
  display: flex; align-items: center; justify-content: center; padding: 1rem;
}
.modal-box {
  background: white; border-radius: var(--radius-xl); width: 100%; max-width: 600px;
  max-height: 90vh; overflow-y: auto; box-shadow: 0 24px 64px rgba(0,0,0,0.2);
}
.modal-header {
  display: flex; justify-content: space-between; align-items: center;
  padding: 1.5rem 1.75rem 1rem; border-bottom: 1px solid var(--color-border);
}
.modal-title { font-family: var(--font-display); font-size: 1rem; font-weight: 700; color: var(--color-text-primary); margin: 0; }
.modal-close { width: 32px; height: 32px; border: none; background: var(--color-bg); border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; color: var(--color-text-muted); transition: background-color 0.15s; }
.modal-close:hover { background: #fee2e2; color: #dc2626; }

.modal-form { padding: 1.5rem 1.75rem; }

.cover-upload-area {
  width: 120px; height: 152px; border-radius: var(--radius-md);
  border: 2px dashed var(--color-border); background: var(--color-bg);
  cursor: pointer; overflow: hidden; margin: 0 auto 1.5rem;
  display: flex; align-items: center; justify-content: center;
  transition: border-color 0.15s;
}
.cover-upload-area:hover { border-color: var(--color-primary); }
.cover-preview-img { width: 100%; height: 100%; object-fit: cover; }
.cover-upload-placeholder { display: flex; flex-direction: column; align-items: center; gap: 0.4rem; padding: 0.75rem; text-align: center; }
.cover-upload-placeholder span:first-of-type { font-size: 0.75rem; font-weight: 600; color: var(--color-text-secondary); }
.upload-hint { font-size: 0.65rem; color: var(--color-text-muted); }

.form-grid  { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
.form-group { display: flex; flex-direction: column; gap: 0.4rem; }
.span-2     { grid-column: span 2; }
.form-label { font-size: 0.8rem; font-weight: 600; color: var(--color-text-primary); font-family: var(--font-display); }
.form-error { font-size: 0.8rem; color: #dc2626; background: #fee2e2; padding: 0.6rem 0.875rem; border-radius: var(--radius-md); margin-top: 0.5rem; }
.modal-footer { display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid var(--color-border); }

/* Confirm Delete */
.confirm-box {
  background: white; border-radius: var(--radius-xl); width: 100%; max-width: 360px;
  padding: 2rem; text-align: center; box-shadow: 0 24px 64px rgba(0,0,0,0.2);
}
.confirm-icon  { font-size: 3rem; margin-bottom: 1rem; }
.confirm-title { font-family: var(--font-display); font-size: 1.1rem; font-weight: 700; margin: 0 0 0.5rem; }
.confirm-desc  { font-size: 0.875rem; color: var(--color-text-muted); margin: 0 0 1.5rem; line-height: 1.6; }
.confirm-actions { display: flex; gap: 0.75rem; justify-content: center; }
.btn-delete {
  padding: 0.75rem 1.5rem; background: #dc2626; color: white; border: none;
  border-radius: 99px; font-family: var(--font-display); font-weight: 600;
  font-size: 0.875rem; cursor: pointer; transition: background-color 0.15s;
}
.btn-delete:hover:not(:disabled) { background: #b91c1c; }
.btn-delete:disabled { opacity: 0.6; cursor: not-allowed; }

/* Transition modal */
.modal-enter-active, .modal-leave-active { transition: opacity 0.2s ease; }
.modal-enter-from, .modal-leave-to { opacity: 0; }
.modal-enter-active .modal-box, .modal-enter-active .confirm-box { animation: modal-slide 0.25s ease; }
@keyframes modal-slide { from { transform: translateY(20px) scale(0.97); } to { transform: translateY(0) scale(1); } }

@media (max-width: 640px) {
  .form-grid { grid-template-columns: 1fr; }
  .span-2    { grid-column: span 1; }
}
</style>