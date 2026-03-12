<template>
  <div>
    <Navbar />
    <main class="admin-page">
      <div class="section-container">

        <div class="admin-page-header">
          <div>
            <div class="breadcrumb-nav">
              <RouterLink to="/admin" class="breadcrumb-link">Dashboard</RouterLink>
              <span>/</span>
              <span>Kelola Kategori</span>
            </div>
            <h1 class="admin-title">Kelola Kategori</h1>
            <p class="admin-desc">{{ categories.length }} kategori tersedia</p>
          </div>
          <button class="btn-primary" @click="openModal()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Tambah Kategori
          </button>
        </div>

        <!-- Grid kartu kategori -->
        <div v-if="loading" class="categories-grid">
          <div v-for="n in 6" :key="n" class="cat-skeleton" />
        </div>

        <div v-else-if="categories.length === 0" class="empty-state">
          <span>🗂️</span>
          <p>Belum ada kategori</p>
        </div>

        <div v-else class="categories-grid">
          <div v-for="cat in categories" :key="cat.id" class="cat-card">
            <div class="cat-card-top">
              <div class="cat-icon">{{ catEmoji(cat.name) }}</div>
              <div class="cat-actions">
                <button class="action-btn edit" @click="openModal(cat)">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                  </svg>
                </button>
                <button class="action-btn delete" @click="confirmDelete(cat)">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                    <path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/>
                  </svg>
                </button>
              </div>
            </div>
            <h3 class="cat-name">{{ cat.name }}</h3>
            <p class="cat-desc">{{ cat.description || 'Tidak ada deskripsi' }}</p>
            <div class="cat-footer">
              <span class="cat-count">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
                </svg>
                {{ cat.books_count || 0 }} buku
              </span>
            </div>
          </div>
        </div>

      </div>
    </main>

    <!-- Modal Add/Edit -->
    <Transition name="modal">
      <div v-if="showModal" class="modal-overlay" @click.self="closeModal">
        <div class="modal-box">
          <div class="modal-header">
            <h3 class="modal-title">{{ editingCat ? 'Edit Kategori' : 'Tambah Kategori Baru' }}</h3>
            <button class="modal-close" @click="closeModal">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
              </svg>
            </button>
          </div>
          <form @submit.prevent="handleSubmit" class="modal-form">
            <div class="form-group">
              <label class="form-label">Nama Kategori *</label>
              <input v-model="catForm.name" type="text" class="input-field" placeholder="Contoh: Fiksi Sastra" required />
            </div>
            <div class="form-group" style="margin-top:1rem;">
              <label class="form-label">Deskripsi</label>
              <textarea v-model="catForm.description" class="input-field" rows="3"
                placeholder="Deskripsi singkat kategori ini..." style="resize:vertical;" />
            </div>
            <div v-if="formError" class="form-error">{{ formError }}</div>
            <div class="modal-footer">
              <button type="button" class="btn-outline" @click="closeModal">Batal</button>
              <button type="submit" class="btn-primary" :disabled="formLoading">
                {{ formLoading ? 'Menyimpan...' : (editingCat ? 'Simpan Perubahan' : 'Tambah Kategori') }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </Transition>

    <!-- Confirm Delete -->
    <Transition name="modal">
      <div v-if="deleteTarget" class="modal-overlay" @click.self="deleteTarget = null">
        <div class="confirm-box">
          <div class="confirm-icon">🗂️</div>
          <h3 class="confirm-title">Hapus kategori ini?</h3>
          <p class="confirm-desc">
            <strong>{{ deleteTarget.name }}</strong> akan dihapus. Buku dalam kategori ini tidak ikut terhapus.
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
import Navbar from '@/components/common/Navbar.vue'
import Footer from '@/components/common/Footer.vue'
import api from '@/services/api'

const categories  = ref([])
const loading     = ref(false)
const showModal   = ref(false)
const editingCat  = ref(null)
const formLoading = ref(false)
const formError   = ref('')
const deleteTarget  = ref(null)
const deleteLoading = ref(false)

const catForm = reactive({ name: '', description: '' })

const emojiMap = { fiksi:'📖', nonfiksi:'🔍', romansa:'💕', thriller:'🔦', sejarah:'🏛️', 'self-help':'🌱', 'sci-fi':'🚀', budaya:'🌏', humor:'😄', spiritual:'🕊️', sastra:'📚', novel:'📕', komik:'🎨', biografi:'👤', sains:'🔬' }
function catEmoji(name) {
  if (!name) return '📚'
  const k = Object.keys(emojiMap).find(k => name.toLowerCase().includes(k))
  return k ? emojiMap[k] : '📚'
}

async function fetchCategories() {
  loading.value = true
  try {
    const { data } = await api.get('/categories')
    categories.value = data.data
  } finally { loading.value = false }
}

function openModal(cat = null) {
  editingCat.value = cat
  catForm.name        = cat?.name        || ''
  catForm.description = cat?.description || ''
  formError.value = ''
  showModal.value = true
}
function closeModal() { showModal.value = false; editingCat.value = null }

async function handleSubmit() {
  formLoading.value = true; formError.value = ''
  try {
    if (editingCat.value) {
      await api.put(`/categories/${editingCat.value.id}`, catForm)
    } else {
      await api.post('/categories', catForm)
    }
    closeModal()
    await fetchCategories()
  } catch (e) {
    formError.value = e.response?.data?.message || 'Gagal menyimpan.'
  } finally { formLoading.value = false }
}

function confirmDelete(cat) { deleteTarget.value = cat }
async function handleDelete() {
  deleteLoading.value = true
  try {
    await api.delete(`/categories/${deleteTarget.value.id}`)
    deleteTarget.value = null
    await fetchCategories()
  } finally { deleteLoading.value = false }
}

onMounted(fetchCategories)
</script>

<style scoped>
.admin-page { padding: 2.5rem 0 5rem; min-height: 70vh; }
.admin-page-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem; }
.breadcrumb-nav { display: flex; align-items: center; gap: 0.5rem; font-size: 0.78rem; color: var(--color-text-muted); margin-bottom: 0.3rem; }
.breadcrumb-link { color: var(--color-text-muted); text-decoration: none; transition: color 0.15s; }
.breadcrumb-link:hover { color: var(--color-primary); }
.admin-title { font-family: var(--font-display); font-size: 1.6rem; font-weight: 700; color: var(--color-text-primary); margin: 0 0 0.2rem; }
.admin-desc  { font-size: 0.82rem; color: var(--color-text-muted); margin: 0; }

.categories-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 1rem; }
.cat-skeleton { height: 160px; border-radius: var(--radius-lg); background: linear-gradient(90deg,#e8e3db 25%,#f0ece4 50%,#e8e3db 75%); background-size: 200% 100%; animation: shimmer 1.4s infinite; }
@keyframes shimmer { to { background-position: -200% 0; } }

.empty-state { text-align: center; padding: 4rem 1rem; color: var(--color-text-muted); }
.empty-state span { font-size: 3rem; display: block; margin-bottom: 0.75rem; }
.empty-state p    { font-size: 0.9rem; margin: 0; }

.cat-card { background: white; border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 1.5rem; display: flex; flex-direction: column; gap: 0.5rem; transition: border-color 0.2s, box-shadow 0.2s; }
.cat-card:hover { border-color: var(--color-primary); box-shadow: 0 4px 16px rgba(61,90,71,0.08); }
.cat-card-top { display: flex; justify-content: space-between; align-items: flex-start; }
.cat-icon { font-size: 2rem; }
.cat-actions { display: flex; gap: 0.35rem; }
.action-btn { width: 30px; height: 30px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); background: white; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.15s; }
.action-btn.edit:hover   { background: var(--color-primary-light); border-color: var(--color-primary); color: var(--color-primary); }
.action-btn.delete:hover { background: #fee2e2; border-color: #fca5a5; color: #dc2626; }
.cat-name { font-family: var(--font-display); font-size: 0.975rem; font-weight: 700; color: var(--color-text-primary); margin: 0; }
.cat-desc { font-size: 0.78rem; color: var(--color-text-muted); margin: 0; line-height: 1.5; flex: 1; }
.cat-footer { margin-top: auto; padding-top: 0.75rem; border-top: 1px solid var(--color-border); }
.cat-count { display: inline-flex; align-items: center; gap: 0.35rem; font-size: 0.75rem; font-weight: 600; color: var(--color-primary); font-family: var(--font-display); background: var(--color-primary-light); padding: 0.2rem 0.6rem; border-radius: 99px; }

.modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.45); z-index: 200; display: flex; align-items: center; justify-content: center; padding: 1rem; }
.modal-box { background: white; border-radius: var(--radius-xl); width: 100%; max-width: 480px; box-shadow: 0 24px 64px rgba(0,0,0,0.2); }
.modal-header { display: flex; justify-content: space-between; align-items: center; padding: 1.5rem 1.75rem 1rem; border-bottom: 1px solid var(--color-border); }
.modal-title { font-family: var(--font-display); font-size: 1rem; font-weight: 700; color: var(--color-text-primary); margin: 0; }
.modal-close { width: 32px; height: 32px; border: none; background: var(--color-bg); border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; color: var(--color-text-muted); }
.modal-close:hover { background: #fee2e2; color: #dc2626; }
.modal-form { padding: 1.5rem 1.75rem; }
.form-group { display: flex; flex-direction: column; gap: 0.4rem; }
.form-label { font-size: 0.8rem; font-weight: 600; color: var(--color-text-primary); font-family: var(--font-display); }
.form-error { font-size: 0.8rem; color: #dc2626; background: #fee2e2; padding: 0.6rem 0.875rem; border-radius: var(--radius-md); margin-top: 0.5rem; }
.modal-footer { display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid var(--color-border); }

.confirm-box { background: white; border-radius: var(--radius-xl); width: 100%; max-width: 360px; padding: 2rem; text-align: center; box-shadow: 0 24px 64px rgba(0,0,0,0.2); }
.confirm-icon { font-size: 3rem; margin-bottom: 1rem; }
.confirm-title { font-family: var(--font-display); font-size: 1.1rem; font-weight: 700; margin: 0 0 0.5rem; }
.confirm-desc { font-size: 0.875rem; color: var(--color-text-muted); margin: 0 0 1.5rem; line-height: 1.6; }
.confirm-actions { display: flex; gap: 0.75rem; justify-content: center; }
.btn-delete { padding: 0.75rem 1.5rem; background: #dc2626; color: white; border: none; border-radius: 99px; font-family: var(--font-display); font-weight: 600; font-size: 0.875rem; cursor: pointer; transition: background-color 0.15s; }
.btn-delete:hover:not(:disabled) { background: #b91c1c; }
.btn-delete:disabled { opacity: 0.6; cursor: not-allowed; }

.modal-enter-active, .modal-leave-active { transition: opacity 0.2s ease; }
.modal-enter-from, .modal-leave-to { opacity: 0; }
.modal-enter-active .modal-box, .modal-enter-active .confirm-box { animation: modal-slide 0.25s ease; }
@keyframes modal-slide { from { transform: translateY(20px) scale(0.97); } to { transform: translateY(0) scale(1); } }
</style>