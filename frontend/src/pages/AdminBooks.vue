<template>
  <AdminLayout>
    <div class="admin-manage-books">
      <!-- Header -->
      <div class="manage-header">
        <div>
          <h1 class="page-title">Kelola Buku</h1>
          <p class="page-subtitle">Tambah, edit, atau hapus buku dari toko Anda</p>
        </div>
        <button class="btn-primary" @click="showAddBook = true">
          <span>+</span> Tambah Buku Baru
        </button>
      </div>

      <!-- Bulk Actions Toolbar -->
      <div v-if="selectedBooks.length > 0" class="bulk-actions-bar">
        <span class="selection-info">{{ selectedBooks.length }} buku dipilih</span>
        <div class="bulk-actions-buttons">
          <button class="btn-secondary" @click="clearSelection">Batalkan Pilihan</button>
          <button class="btn-danger" @click="bulkDeleteBooks" :disabled="isSaving">
            Hapus {{ selectedBooks.length }} Buku
          </button>
        </div>
      </div>

      <!-- Search & Filter -->
      <div class="search-bar">
        <input
          v-model="searchQuery"
          type="text"
          class="search-input"
          placeholder="Cari judul atau penulis..."
          @input="searchBooks"
        />
        <select v-model="filterCategory" class="filter-select" @change="fetchBooks">
          <option value="">Semua Kategori</option>
          <option v-for="cat in categories" :key="cat.id" :value="cat.id">
            {{ cat.name }}
          </option>
        </select>
      </div>

      <!-- Books Table -->
      <div class="table-container">
        <div v-if="loading" class="loading">Memuat data...</div>

        <div v-else-if="books.length === 0" class="empty-state">
          <p>Belum ada buku. Mulai dengan menambahkan buku baru!</p>
        </div>

        <table v-else class="data-table">
          <thead>
            <tr>
              <th style="width: 40px;">
                <input
                  type="checkbox"
                  :checked="selectedBooks.length === books.length && books.length > 0"
                  @change="toggleSelectAll"
                  title="Pilih semua"
                />
              </th>
              <th>Cover</th>
              <th>Judul</th>
              <th>Penulis</th>
              <th>Kategori</th>
              <th>Harga</th>
              <th>Stok</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="book in books" :key="book.id" :class="{ selected: selectedBooks.includes(book.id) }">
              <td style="width: 40px;">
                <input
                  type="checkbox"
                  :checked="selectedBooks.includes(book.id)"
                  @change="toggleSelectBook(book.id)"
                />
              </td>
              <td>
                <img
                  v-if="book.cover_image"
                  :src="book.cover_image"
                  :alt="book.title"
                  class="book-thumb"
                />
                <div v-else class="book-thumb-placeholder" />
              </td>
              <td><strong>{{ book.title }}</strong></td>
              <td>{{ book.author }}</td>
              <td>
                <span class="badge">{{ book.category?.name }}</span>
              </td>
              <td>{{ formatPrice(book.price) }}</td>
              <td>
                <span :class="['stock-badge', { 'out-of-stock': book.stock === 0 }]">
                  {{ book.stock }} buku
                </span>
              </td>
              <td>
                <div class="action-buttons">
                  <button class="btn-small btn-edit" @click="editBook(book)">Edit</button>
                  <button class="btn-small btn-delete" @click="deleteBook(book.id)">Hapus</button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Add/Edit Book Modal -->
      <div v-if="showAddBook || editingBook" class="modal-backdrop" @click.self="closeModal">
        <div class="modal-content">
          <h2>{{ editingBook ? 'Edit Buku' : 'Tambah Buku Baru' }}</h2>

          <form @submit.prevent="saveBook" class="book-form">
            <div class="form-group">
              <label>Judul Buku *</label>
              <input v-model="bookForm.title" type="text" required />
            </div>

            <div class="form-row">
              <div class="form-group">
                <label>Penulis *</label>
                <input v-model="bookForm.author" type="text" required />
              </div>
              <div class="form-group">
                <label>Kategori *</label>
                <select v-model="bookForm.category_id" required>
                  <option value="">Pilih Kategori</option>
                  <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                    {{ cat.name }}
                  </option>
                </select>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label>Harga (Rp) *</label>
                <input v-model.number="bookForm.price" type="number" required />
              </div>
              <div class="form-group">
                <label>Stok *</label>
                <input v-model.number="bookForm.stock" type="number" required />
              </div>
            </div>

            <div class="form-group">
              <label>Deskripsi</label>
              <textarea v-model="bookForm.description" rows="4" />
            </div>

            <div class="form-group">
              <label>Cover Image</label>
              <div class="image-upload-wrapper">
                <input 
                  ref="fileInput"
                  type="file" 
                  accept="image/*"
                  @change="handleImageSelect"
                  style="display: none"
                />
                <button 
                  type="button" 
                  class="btn-upload"
                  @click="$refs.fileInput.click()"
                >
                  📷 Pilih Gambar
                </button>
                <span v-if="bookForm.cover_image" class="file-name">
                  {{ typeof bookForm.cover_image === 'object' 
                    ? bookForm.cover_image.name 
                    : bookForm.cover_image.split('/').pop() }}
                </span>
              </div>
            </div>

            <div class="form-actions">
              <button type="button" class="btn-secondary" @click="closeModal">Batal</button>
              <button type="submit" class="btn-primary" :disabled="isSaving">
                {{ isSaving ? 'Menyimpan...' : 'Simpan Buku' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import AdminLayout from '@/layouts/AdminLayout.vue'
import api from '@/services/api'
import { useNotificationStore } from '@/stores/notifications'

const notify = useNotificationStore()

const books = ref([])
const categories = ref([])
const fileInput = ref(null)
const loading = ref(false)
const isSaving = ref(false)
const searchQuery = ref('')
const filterCategory = ref('')
const showAddBook = ref(false)
const editingBook = ref(null)
const selectedBooks = ref([])  // Track selected book IDs for bulk actions

const bookForm = ref({
  title: '',
  author: '',
  price: 0,
  stock: 0,
  category_id: '',
  description: '',
  cover_image: '',
})

function resetForm() {
  bookForm.value = {
    title: '',
    author: '',
    price: 0,
    stock: 0,
    category_id: '',
    description: '',
    cover_image: '',
  }
}

function formatPrice(price) {
  return 'Rp' + Number(price || 0).toLocaleString('id-ID')
}

async function fetchBooks() {
  loading.value = true
  try {
    const params = {
      per_page: 100,
    }
    if (filterCategory.value) params.category_id = filterCategory.value
    if (searchQuery.value) params.search = searchQuery.value

    console.log('Fetching books with params:', params)
    const res = await api.get('/books', { params })
    console.log('Books response:', res.data)
    
    // Handle both paginated and non-paginated responses
    books.value = res.data?.data || res.data || []
    console.log('Books loaded:', books.value)
  } catch (e) {
    console.error('Error fetching books:', e)
    notify.error('Gagal memuat buku: ' + (e.response?.data?.message || e.message))
  } finally {
    loading.value = false
  }
}

async function fetchCategories() {
  try {
    console.log('Fetching categories...')
    const res = await api.get('/categories')
    console.log('Categories response:', res.data)
    categories.value = res.data?.data || res.data || []
    console.log('Categories loaded:', categories.value)
  } catch (e) {
    console.error('Error fetching categories:', e)
    notify.error('Gagal memuat kategori: ' + (e.response?.data?.message || e.message))
  }
}

function searchBooks() {
  fetchBooks()
}

function handleImageSelect(event) {
  const file = event.target.files?.[0]
  if (file) {
    bookForm.value.cover_image = file
  }
}

function editBook(book) {
  editingBook.value = book
  bookForm.value = {
    title: book.title,
    author: book.author,
    price: book.price,
    stock: book.stock,
    category_id: book.category_id || book.category?.id || '',
    description: book.description,
    cover_image: book.cover_image, // Keep the URL for display
  }
  showAddBook.value = false
}

function closeModal() {
  showAddBook.value = false
  editingBook.value = null
  resetForm()
}

async function saveBook() {
  isSaving.value = true
  try {
    // Validate required fields
    if (!bookForm.value.title || !bookForm.value.author || !bookForm.value.category_id || bookForm.value.price === null || bookForm.value.price === '') {
      notify.error('Semua field wajib diisi (kecuali cover image)')
      isSaving.value = false
      return
    }

    // Create FormData to support file upload
    const formData = new FormData()
    
    // Add all fields with proper type conversion
    formData.append('title', String(bookForm.value.title).trim())
    formData.append('author', String(bookForm.value.author).trim())
    formData.append('price', Number(bookForm.value.price))
    formData.append('stock', Number(bookForm.value.stock))
    formData.append('category_id', String(bookForm.value.category_id).trim())
    formData.append('description', String(bookForm.value.description || '').trim())
    
    // For PUT request, add _method field for Laravel form spoofing
    if (editingBook.value) {
      formData.append('_method', 'PUT')
    }
    
    console.log('Form data entries:')
    for (let [key, value] of formData.entries()) {
      console.log(`  ${key}: ${value}`)
    }
    
    // Handle cover_image - could be File or string path
    if (bookForm.value.cover_image) {
      if (typeof bookForm.value.cover_image === 'object') {
        // It's a File object
        console.log('Adding file:', bookForm.value.cover_image.name)
        formData.append('cover_image', bookForm.value.cover_image)
      }
    }

    if (editingBook.value) {
      // Update - Use POST with _method=PUT for Laravel form spoofing
      console.log('Updating book:', editingBook.value.id)
      await api.post(`/books/${editingBook.value.id}`, formData)
      notify.success('Buku berhasil diperbarui!')
    } else {
      // Create
      console.log('Creating new book')
      await api.post('/books', formData)
      notify.success('Buku berhasil ditambahkan!')
    }
    closeModal()
    fetchBooks()
  } catch (e) {
    console.error('Error saving book:', e)
    let message = e.response?.data?.message || 'Gagal menyimpan buku'
    
    // If validation errors, show them
    if (e.response?.data?.errors) {
      const errors = Object.values(e.response.data.errors).flat()
      message = errors.join(', ')
    }
    
    notify.error(message)
  } finally {
    isSaving.value = false
  }
}

async function deleteBook(bookId) {
  if (!confirm('Yakin ingin menghapus buku ini?')) return

  try {
    await api.delete(`/books/${bookId}`)
    notify.success('Buku berhasil dihapus!')
    fetchBooks()
  } catch (e) {
    notify.error('Gagal menghapus buku')
  }
}

// Bulk actions
function toggleSelectBook(bookId) {
  const idx = selectedBooks.value.indexOf(bookId)
  if (idx > -1) {
    selectedBooks.value.splice(idx, 1)
  } else {
    selectedBooks.value.push(bookId)
  }
}

function toggleSelectAll() {
  if (selectedBooks.value.length === books.value.length) {
    selectedBooks.value = []
  } else {
    selectedBooks.value = books.value.map(b => b.id)
  }
}

function clearSelection() {
  selectedBooks.value = []
}

async function bulkDeleteBooks() {
  if (selectedBooks.value.length === 0) {
    notify.error('Pilih minimal 1 buku')
    return
  }

  if (!confirm(`Yakin ingin menghapus ${selectedBooks.value.length} buku?`)) return

  isSaving.value = true
  try {
    // Delete each book
    for (const bookId of selectedBooks.value) {
      await api.delete(`/books/${bookId}`)
    }
    notify.success(`${selectedBooks.value.length} buku berhasil dihapus!`)
    selectedBooks.value = []
    fetchBooks()
  } catch (e) {
    notify.error('Gagal menghapus beberapa buku')
  } finally {
    isSaving.value = false
  }
}

onMounted(() => {
  fetchBooks()
  fetchCategories()
})
</script>

<style scoped>
.admin-manage-books {
  display: flex;
  flex-direction: column;
  gap: 2rem;
}

.manage-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
}

.page-title {
  font-family: var(--font-display);
  font-size: 1.75rem;
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0 0 0.5rem;
}

.page-subtitle {
  font-size: 0.9rem;
  color: var(--color-text-muted);
  margin: 0;
}

.btn-primary {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  background: var(--color-primary);
  color: white;
  border: none;
  padding: 0.75rem 1.5rem;
  border-radius: var(--radius-md);
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.2s;
}

.btn-primary:hover {
  background: var(--color-primary-hover);
}

.search-bar {
  display: flex;
  gap: 1rem;
  margin-bottom: 1.5rem;
}

.search-input,
.filter-select {
  flex: 1;
  padding: 0.75rem;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-md);
  font-size: 0.9rem;
}

.search-input::placeholder {
  color: var(--color-text-muted);
}

.table-container {
  background: white;
  border-radius: var(--radius-lg);
  border: 1px solid var(--color-border);
  overflow: hidden;
}

.loading,
.empty-state {
  padding: 3rem 2rem;
  text-align: center;
  color: var(--color-text-muted);
}

.data-table {
  width: 100%;
  border-collapse: collapse;
}

.data-table thead {
  background: var(--color-bg-secondary);
}

.data-table th {
  padding: 1rem;
  text-align: left;
  font-weight: 600;
  color: var(--color-text-primary);
  border-bottom: 2px solid var(--color-border);
}

.data-table td {
  padding: 1rem;
  border-bottom: 1px solid var(--color-border);
}

.data-table tbody tr:hover {
  background: var(--color-bg-secondary);
}

.book-thumb {
  width: 40px;
  height: 56px;
  object-fit: cover;
  border-radius: var(--radius-sm);
}

.book-thumb-placeholder {
  width: 40px;
  height: 56px;
  background: var(--color-bg-secondary);
  border-radius: var(--radius-sm);
}

.badge {
  display: inline-block;
  background: var(--color-bg-secondary);
  color: var(--color-text-primary);
  padding: 0.4rem 0.75rem;
  border-radius: 999px;
  font-size: 0.85rem;
  font-weight: 500;
}

.stock-badge {
  display: inline-block;
  padding: 0.4rem 0.75rem;
  border-radius: var(--radius-md);
  font-size: 0.85rem;
  font-weight: 600;
  background: #dcfce7;
  color: #166534;
}

.stock-badge.out-of-stock {
  background: #fee2e2;
  color: #991b1b;
}

/* Bulk Actions */
.bulk-actions-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 1.5rem;
  background: #fef3c7;
  border: 1px solid #fcd34d;
  border-radius: var(--radius-md);
  gap: 1rem;
  animation: slideDown 0.2s ease;
}

@keyframes slideDown {
  from { opacity: 0; transform: translateY(-10px); }
  to { opacity: 1; transform: translateY(0); }
}

.selection-info {
  font-weight: 600;
  color: #78350f;
}

.bulk-actions-buttons {
  display: flex;
  gap: 0.5rem;
}

.btn-danger {
  background: #dc2626;
  color: white;
  border: none;
  padding: 0.5rem 1rem;
  border-radius: var(--radius-md);
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.2s;
  font-family: var(--font-display);
}

.btn-danger:hover:not(:disabled) {
  background: #991b1b;
}

.btn-danger:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.data-table tbody tr.selected {
  background: #f0f9ff;
}

.data-table tbody tr.selected:hover {
  background: #e0f2fe;
}

.data-table input[type="checkbox"] {
  cursor: pointer;
  accent-color: var(--color-accent);
}

.action-buttons {
  display: flex;
  gap: 0.5rem;
}

.btn-small {
  padding: 0.4rem 0.8rem;
  border: none;
  border-radius: var(--radius-sm);
  font-size: 0.85rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-edit {
  background: #bfdbfe;
  color: #1e40af;
}

.btn-edit:hover {
  background: #93c5fd;
}

.btn-delete {
  background: #fee2e2;
  color: #991b1b;
}

.btn-delete:hover {
  background: #fecaca;
}

.modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.modal-content {
  background: white;
  border-radius: var(--radius-lg);
  padding: 2rem;
  max-width: 500px;
  width: 90%;
  max-height: 90vh;
  overflow-y: auto;
}

.modal-content h2 {
  font-family: var(--font-display);
  font-size: 1.3rem;
  font-weight: 700;
  margin: 0 0 1.5rem;
  color: var(--color-text-primary);
}

.book-form {
  display: flex;
  flex-direction: column;
  gap: 1.25rem;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.form-group label {
  font-weight: 600;
  font-size: 0.9rem;
  color: var(--color-text-primary);
}

.form-group input,
.form-group select,
.form-group textarea {
  padding: 0.75rem;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-md);
  font-size: 0.9rem;
  font-family: inherit;
}

.form-group textarea {
  resize: vertical;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
}

.image-upload-wrapper {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1rem;
  background: var(--color-bg-secondary);
  border: 2px dashed var(--color-border);
  border-radius: var(--radius-md);
  cursor: pointer;
}

.btn-upload {
  padding: 0.5rem 1rem;
  background: var(--color-primary);
  color: white;
  border: none;
  border-radius: var(--radius-md);
  font-weight: 600;
  cursor: pointer;
  white-space: nowrap;
  flex-shrink: 0;
}

.btn-upload:hover {
  background: var(--color-primary-hover);
}

.file-name {
  font-size: 0.85rem;
  color: var(--color-text-muted);
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.form-actions {
  display: flex;
  gap: 1rem;
  margin-top: 1rem;
}

.btn-secondary {
  flex: 1;
  padding: 0.75rem;
  border: 1px solid var(--color-border);
  background: white;
  border-radius: var(--radius-md);
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.2s;
}

.btn-secondary:hover {
  background: var(--color-bg-secondary);
}

.btn-primary[type="submit"] {
  flex: 1;
}
</style>
