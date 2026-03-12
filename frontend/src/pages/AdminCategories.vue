<template>
  <AdminLayout>
    <div class="admin-manage-categories">
      <!-- Header -->
      <div class="manage-header">
        <div>
          <h1 class="page-title">Kelola Kategori</h1>
          <p class="page-subtitle">Tambah atau edit kategori buku</p>
        </div>
        <button class="btn-primary" @click="showAddCategory = true">
          <span>+</span> Kategori Baru
        </button>
      </div>

      <!-- Bulk Actions Toolbar -->
      <div v-if="selectedCategories.length > 0" class="bulk-actions-bar">
        <span class="selection-info">{{ selectedCategories.length }} kategori dipilih</span>
        <div class="bulk-actions-buttons">
          <button class="btn-secondary" @click="clearSelection">Batalkan Pilihan</button>
          <button class="btn-danger" @click="bulkDeleteCategories" :disabled="isSaving">
            Hapus {{ selectedCategories.length }} Kategori
          </button>
        </div>
      </div>

      <!-- Categories Table -->
      <div class="table-container">
        <div v-if="loading" class="loading">Memuat data...</div>

        <div v-else-if="categories.length === 0" class="empty-state">
          <p>Belum ada kategori. Mulai dengan menambahkan kategori baru!</p>
        </div>

        <table v-else class="data-table">
          <thead>
            <tr>
              <th style="width: 40px;">
                <input
                  type="checkbox"
                  :checked="selectedCategories.length === categories.length && categories.length > 0"
                  @change="toggleSelectAll"
                  title="Pilih semua"
                />
              </th>
              <th>Nama Kategori</th>
              <th>Jumlah Buku</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="category in categories" :key="category.id" :class="{ selected: selectedCategories.includes(category.id) }">
              <td style="width: 40px;">
                <input
                  type="checkbox"
                  :checked="selectedCategories.includes(category.id)"
                  @change="toggleSelectCategory(category.id)"
                />
              </td>
              <td><strong>{{ category.name }}</strong></td>
              <td>
                <span class="count-badge">{{ category.books_count || 0 }} buku</span>
              </td>
              <td>
                <div class="action-buttons">
                  <button class="btn-small btn-edit" @click="editCategory(category)">
                    Edit
                  </button>
                  <button class="btn-small btn-delete" @click="deleteCategory(category.id)">
                    Hapus
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Add/Edit Category Modal -->
      <div v-if="showAddCategory || editingCategory" class="modal-backdrop" @click.self="closeModal">
        <div class="modal-content">
          <h2>{{ editingCategory ? 'Edit Kategori' : 'Tambah Kategori Baru' }}</h2>

          <form @submit.prevent="saveCategory" class="category-form">
            <div class="form-group">
              <label>Nama Kategori *</label>
              <input
                v-model="categoryForm.name"
                type="text"
                placeholder="Masukkan nama kategori"
                required
              />
            </div>

            <div class="form-actions">
              <button type="button" class="btn-secondary" @click="closeModal">Batal</button>
              <button type="submit" class="btn-primary" :disabled="isSaving">
                {{ isSaving ? 'Menyimpan...' : 'Simpan Kategori' }}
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

const categories = ref([])
const loading = ref(false)
const isSaving = ref(false)
const showAddCategory = ref(false)
const editingCategory = ref(null)
const selectedCategories = ref([])

const categoryForm = ref({
  name: '',
})

function resetForm() {
  categoryForm.value = {
    name: '',
  }
}

async function fetchCategories() {
  loading.value = true
  try {
    console.log('Fetching categories...')
    const res = await api.get('/categories')
    console.log('Categories response:', res.data)
    categories.value = res.data?.data || res.data || []
    console.log('Categories loaded:', categories.value)
  } catch (e) {
    console.error('Error fetching categories:', e)
    notify.error('Gagal memuat kategori: ' + (e.response?.data?.message || e.message))
  } finally {
    loading.value = false
  }
}

function editCategory(category) {
  editingCategory.value = category
  categoryForm.value = { ...category }
  showAddCategory.value = false
}

function closeModal() {
  showAddCategory.value = false
  editingCategory.value = null
  resetForm()
}

async function saveCategory() {
  isSaving.value = true
  try {
    if (editingCategory.value) {
      // Update
      await api.put(`/categories/${editingCategory.value.id}`, categoryForm.value)
      notify.success('Kategori berhasil diperbarui!')
    } else {
      // Create
      await api.post('/categories', categoryForm.value)
      notify.success('Kategori berhasil ditambahkan!')
    }
    closeModal()
    fetchCategories()
  } catch (e) {
    const message = e.response?.data?.message || 'Gagal menyimpan kategori'
    notify.error(message)
  } finally {
    isSaving.value = false
  }
}

async function deleteCategory(categoryId) {
  if (!confirm('Yakin ingin menghapus kategori ini?')) return

  try {
    await api.delete(`/categories/${categoryId}`)
    notify.success('Kategori berhasil dihapus!')
    fetchCategories()
  } catch (e) {
    notify.error('Gagal menghapus kategori')
  }
}

// Bulk actions
function toggleSelectCategory(categoryId) {
  const idx = selectedCategories.value.indexOf(categoryId)
  if (idx > -1) {
    selectedCategories.value.splice(idx, 1)
  } else {
    selectedCategories.value.push(categoryId)
  }
}

function toggleSelectAll() {
  if (selectedCategories.value.length === categories.value.length) {
    selectedCategories.value = []
  } else {
    selectedCategories.value = categories.value.map(c => c.id)
  }
}

function clearSelection() {
  selectedCategories.value = []
}

async function bulkDeleteCategories() {
  if (selectedCategories.value.length === 0) {
    notify.error('Pilih minimal 1 kategori')
    return
  }

  if (!confirm(`Yakin ingin menghapus ${selectedCategories.value.length} kategori?`)) return

  isSaving.value = true
  try {
    for (const categoryId of selectedCategories.value) {
      await api.delete(`/categories/${categoryId}`)
    }
    notify.success(`${selectedCategories.value.length} kategori berhasil dihapus!`)
    selectedCategories.value = []
    fetchCategories()
  } catch (e) {
    notify.error('Gagal menghapus beberapa kategori')
  } finally {
    isSaving.value = false
  }
}

onMounted(() => {
  fetchCategories()
})
</script>

<style scoped>
.admin-manage-categories {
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

.count-badge {
  display: inline-block;
  background: var(--color-bg-secondary);
  color: var(--color-text-primary);
  padding: 0.4rem 0.75rem;
  border-radius: 999px;
  font-size: 0.85rem;
  font-weight: 500;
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
  max-width: 400px;
  width: 90%;
}

.modal-content h2 {
  font-family: var(--font-display);
  font-size: 1.3rem;
  font-weight: 700;
  margin: 0 0 1.5rem;
  color: var(--color-text-primary);
}

.category-form {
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

.form-group input {
  padding: 0.75rem;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-md);
  font-size: 0.9rem;
  font-family: inherit;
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
