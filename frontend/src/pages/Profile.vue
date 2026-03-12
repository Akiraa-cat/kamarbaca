<template>
  <div>
    <Navbar />

    <main class="profile-page">
      <div class="section-container">

        <!-- Profile Header Card -->
        <div class="profile-hero">
          <!-- Avatar Upload -->
          <div class="avatar-section">
            <div class="avatar-wrapper">
              <img
                v-if="previewUrl || auth.user?.avatar"
                :src="previewUrl || fullAvatarUrl"
                :alt="auth.user?.name"
                class="avatar-img"
              />
              <div v-else class="avatar-initials-lg">
                {{ initials }}
              </div>
              <label class="avatar-upload-btn" title="Ganti foto profil">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
                <input
                  ref="fileInput"
                  type="file"
                  accept="image/jpeg,image/png,image/webp"
                  style="display:none"
                  @change="handleAvatarChange"
                />
              </label>
            </div>
            <div class="avatar-info">
              <h1 class="profile-name">{{ auth.user?.name }}</h1>
              <p class="profile-email">{{ auth.user?.email }}</p>
              <span class="role-badge" :class="auth.user?.role">
                {{ auth.user?.role === 'admin' ? '⚡ Admin' : '📚 Pembaca' }}
              </span>
            </div>
          </div>

          <!-- Stats -->
          <div class="profile-stats">
            <div class="stat-item">
              <span class="stat-num">{{ stats.totalOrders }}</span>
              <span class="stat-lbl">Pesanan</span>
            </div>
            <div class="stat-div" />
            <div class="stat-item">
              <span class="stat-num">{{ stats.totalBooks }}</span>
              <span class="stat-lbl">Buku Dibeli</span>
            </div>
            <div class="stat-div" />
            <div class="stat-item">
              <span class="stat-num">{{ formatPrice(stats.totalSpend) }}</span>
              <span class="stat-lbl">Total Belanja</span>
            </div>
          </div>
        </div>

        <!-- Tabs -->
        <div class="profile-tabs">
          <button
            v-for="tab in tabs"
            :key="tab.key"
            class="tab-btn"
            :class="{ active: activeTab === tab.key }"
            @click="activeTab = tab.key"
          >
            {{ tab.icon }} {{ tab.label }}
          </button>
        </div>

        <!-- Tab: Edit Profil -->
        <div v-if="activeTab === 'edit'" class="tab-content">
          <div class="form-card">
            <h3 class="form-section-title">Informasi Akun</h3>

            <form @submit.prevent="handleSaveProfile" class="profile-form">
              <!-- Avatar upload preview -->
              <div v-if="previewUrl" class="avatar-preview-bar">
                <img :src="previewUrl" class="preview-thumb" alt="preview" />
                <div>
                  <p class="preview-name">{{ pendingFile?.name }}</p>
                  <p class="preview-size">{{ formatFileSize(pendingFile?.size) }}</p>
                </div>
                <button type="button" class="preview-remove" @click="cancelAvatar">×</button>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label class="form-label">Nama Lengkap</label>
                  <input v-model="profileForm.name" type="text" class="input-field" placeholder="Nama kamu" required />
                </div>
                <div class="form-group">
                  <label class="form-label">Email</label>
                  <input v-model="profileForm.email" type="email" class="input-field" placeholder="Email" required />
                </div>
              </div>

              <div v-if="saveSuccess" class="alert-success">
                ✅ Profil berhasil diperbarui!
              </div>
              <div v-if="saveError" class="alert-error">
                ❌ {{ saveError }}
              </div>

              <div class="form-actions">
                <button type="submit" class="btn-primary" :disabled="isSaving">
                  {{ isSaving ? 'Menyimpan...' : 'Simpan Perubahan' }}
                </button>
              </div>
            </form>

            <div class="divider-section" />

            <h3 class="form-section-title">Ubah Password</h3>
            <form @submit.prevent="handleChangePassword" class="profile-form">
              <div class="form-group">
                <label class="form-label">Password Lama</label>
                <input v-model="passwordForm.current" type="password" class="input-field" placeholder="••••••••" />
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label class="form-label">Password Baru</label>
                  <input v-model="passwordForm.new" type="password" class="input-field" placeholder="Min. 8 karakter" />
                </div>
                <div class="form-group">
                  <label class="form-label">Konfirmasi Password Baru</label>
                  <input v-model="passwordForm.confirm" type="password" class="input-field" placeholder="Ulangi password baru" />
                </div>
              </div>
              <div class="form-actions">
                <button type="submit" class="btn-outline" :disabled="isChangingPassword">
                  {{ isChangingPassword ? 'Mengubah...' : 'Ubah Password' }}
                </button>
              </div>
            </form>
          </div>
        </div>

        <!-- Tab: Riwayat Pesanan -->
        <div v-if="activeTab === 'orders'" class="tab-content">
          <div v-if="loadingOrders" class="orders-grid">
            <div v-for="n in 3" :key="n" class="order-skeleton" />
          </div>
          <div v-else-if="orders.length === 0" class="empty-tab">
            <span>📦</span>
            <p>Belum ada pesanan.</p>
            <RouterLink to="/rak-buku" class="btn-primary" style="margin-top:1rem;">Mulai Belanja</RouterLink>
          </div>
          <div v-else class="orders-list">
            <RouterLink
              v-for="order in orders"
              :key="order.id"
              :to="`/pesanan/${order.id}`"
              class="order-card"
            >
              <div class="order-top">
                <div>
                  <span class="order-id">#{{ String(order.id).padStart(5, '0') }}</span>
                  <span class="order-date">{{ formatDate(order.created_at) }}</span>
                </div>
                <span class="status-badge" :class="order.status">{{ statusLabel(order.status) }}</span>
              </div>
              <div class="order-items-preview">
                <div v-for="item in order.order_items?.slice(0, 3)" :key="item.id" class="item-thumb">
                  <img v-if="item.book?.cover_image" :src="item.book.cover_image" :alt="item.book.title" />
                  <div v-else class="thumb-placeholder" />
                </div>
                <div v-if="order.order_items?.length > 3" class="item-thumb more-thumb">
                  +{{ order.order_items.length - 3 }}
                </div>
              </div>
              <div class="order-bottom">
                <span class="order-count">{{ order.order_items?.length || 0 }} buku</span>
                <span class="order-total">{{ formatPrice(order.total_price) }}</span>
              </div>
            </RouterLink>
          </div>
        </div>

        <!-- Tab: Alamat -->
        <div v-if="activeTab === 'address'" class="tab-content">
          <div class="form-card">
            <div class="address-header">
              <h3 class="form-section-title" style="margin:0">Alamat Tersimpan</h3>
              <button class="btn-primary" style="font-size:0.82rem;padding:0.5rem 1rem;" @click="openAddressModal()">+ Tambah Alamat</button>
            </div>
            
            <!-- Loading -->
            <div v-if="loadingAddresses" class="loading-state">
              <p>Memuat alamat...</p>
            </div>
            
            <!-- No addresses -->
            <div v-else-if="addresses.length === 0" class="no-addresses-state">
              <p>Belum ada alamat tersimpan.</p>
              <button class="btn-primary" style="font-size:0.82rem;" @click="openAddressModal()">Tambah Alamat Sekarang</button>
            </div>
            
            <!-- Address list -->
            <div v-else class="address-list">
              <div v-for="addr in addresses" :key="addr.id" class="address-item-card">
                <div class="addr-dot"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg></div>
                <div class="addr-body">
                  <div class="addr-name-row">
                    <span class="addr-name">{{ addr.recipient_name }}</span>
                    <span v-if="addr.is_primary" class="badge badge-utama" style="font-size:0.65rem;padding:0.1rem 0.5rem;">Utama</span>
                  </div>
                  <p class="addr-phone">{{ addr.phone_number }}</p>
                  <p class="addr-detail">{{ addr.street_address }}, {{ addr.district }}, {{ addr.city }}, {{ addr.province }} {{ addr.postal_code }}</p>
                </div>
                <div class="addr-actions">
                  <button class="addr-edit-btn" @click="openAddressModal(addr)">Edit</button>
                  <button class="addr-delete-btn" @click="handleDeleteAddress(addr.id)">Hapus</button>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Address Modal -->
        <div v-if="showAddressModal" class="modal-overlay" @click="closeAddressModal">
          <div class="modal-card" @click.stop>
            <div class="modal-header">
              <h3>{{ editingAddress ? 'Edit Alamat' : 'Tambah Alamat Baru' }}</h3>
              <button class="modal-close-btn" @click="closeAddressModal">×</button>
            </div>
            <form @submit.prevent="handleSaveAddress" class="address-form">
              <div class="form-row">
                <div class="form-group">
                  <label class="form-label">Nama Penerima</label>
                  <input v-model="addressForm.recipient_name" type="text" class="input-field" required />
                </div>
                <div class="form-group">
                  <label class="form-label">No. Telepon</label>
                  <input v-model="addressForm.phone_number" type="text" class="input-field" required />
                </div>
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label class="form-label">Provinsi</label>
                  <input v-model="addressForm.province" type="text" class="input-field" required />
                </div>
                <div class="form-group">
                  <label class="form-label">Kota/Kabupaten</label>
                  <input v-model="addressForm.city" type="text" class="input-field" required />
                </div>
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label class="form-label">Kecamatan</label>
                  <input v-model="addressForm.district" type="text" class="input-field" required />
                </div>
                <div class="form-group">
                  <label class="form-label">Kode Pos</label>
                  <input v-model="addressForm.postal_code" type="text" class="input-field" required />
                </div>
              </div>
              <div class="form-group">
                <label class="form-label">Alamat Lengkap</label>
                <textarea v-model="addressForm.street_address" class="input-field" rows="3" required></textarea>
              </div>
              <div class="form-group">
                <label class="form-label">Catatan (Opsional)</label>
                <textarea v-model="addressForm.notes" class="input-field" rows="2" placeholder="Contoh: Rumah dekat stasiun, blok C"></textarea>
              </div>
              <div class="form-group">
                <label class="checkbox-label">
                  <input v-model="addressForm.is_primary" type="checkbox" />
                  Jadikan Alamat Utama
                </label>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn-secondary" @click="closeAddressModal">Batal</button>
                <button type="submit" class="btn-primary">Simpan Alamat</button>
              </div>
            </form>
          </div>
        </div>

      </div>
    </main>

    <Footer />
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import Navbar from '@/components/common/Navbar.vue'
import Footer from '@/components/common/Footer.vue'
import { useAuthStore } from '@/stores/auth'
import { useNotificationStore } from '@/stores/notifications'
import api from '@/services/api'

const auth = useAuthStore()
const notify = useNotificationStore()
const route = useRoute()

const activeTab  = ref(route.query.tab || 'edit')
const tabs = [
  { key: 'edit',    label: 'Edit Profil',      icon: '✏️'  },
  { key: 'orders',  label: 'Riwayat Pesanan',  icon: '📦'  },
  { key: 'address', label: 'Alamat',           icon: '📍'  },
]

// Avatar
const previewUrl  = ref(null)
const pendingFile = ref(null)
const fileInput   = ref(null)

const fullAvatarUrl = computed(() => {
  if (!auth.user?.avatar) return null
  if (auth.user.avatar.startsWith('http')) return auth.user.avatar
  return `http://localhost:8000/storage/${auth.user.avatar}`
})

const initials = computed(() => {
  if (!auth.user?.name) return '?'
  return auth.user.name.split(' ').map(n => n[0]).join('').slice(0, 2).toUpperCase()
})

function handleAvatarChange(e) {
  const file = e.target.files[0]
  if (!file) return
  pendingFile.value = file
  previewUrl.value  = URL.createObjectURL(file)
}
function cancelAvatar() {
  previewUrl.value  = null
  pendingFile.value = null
  if (fileInput.value) fileInput.value.value = ''
}
function formatFileSize(bytes) {
  if (!bytes) return ''
  return (bytes / 1024).toFixed(0) + ' KB'
}

// Profile form - watch auth.user to update form values
const profileForm = reactive({
  name:  '',
  email: '',
})

// Watch auth.user changes to update form
watch(() => ({ name: auth.user?.name, email: auth.user?.email }), 
  (newVal) => {
    profileForm.name = newVal.name || ''
    profileForm.email = newVal.email || ''
  },
  { immediate: true }
)

const isSaving   = ref(false)
const saveSuccess = ref(false)
const saveError   = ref('')

async function handleSaveProfile() {
  isSaving.value   = true
  saveSuccess.value = false
  saveError.value   = ''
  try {
    const fd = new FormData()
    fd.append('name',  profileForm.name)
    fd.append('email', profileForm.email)
    if (pendingFile.value) fd.append('avatar', pendingFile.value)
    
    const response = await api.post('/profile', fd, { 
      headers: { 'Content-Type': 'multipart/form-data' } 
    })
    
    // Update auth store with new data
    auth.user.name = response.data.data.name
    auth.user.email = response.data.data.email
    if (response.data.data.avatar) {
      auth.user.avatar = response.data.data.avatar
    }
    localStorage.setItem('kamarbaca_user', JSON.stringify(auth.user))
    
    previewUrl.value  = null
    pendingFile.value = null
    saveSuccess.value = true
    notify.success('✅ Profil berhasil diperbarui!')
    setTimeout(() => saveSuccess.value = false, 3000)
  } catch (e) {
    const message = e.response?.data?.message || 'Gagal menyimpan profil.'
    saveError.value = message
    notify.error(`❌ ${message}`)
  } finally {
    isSaving.value = false
  }
}

// Password form
const passwordForm = reactive({ current: '', new: '', confirm: '' })
const isChangingPassword = ref(false)
async function handleChangePassword() {
  if (passwordForm.new !== passwordForm.confirm) {
    notify.error('Password baru tidak cocok!')
    return
  }
  isChangingPassword.value = true
  try {
    await api.post('/profile/password', {
      current_password:      passwordForm.current,
      password:              passwordForm.new,
      password_confirmation: passwordForm.confirm,
    })
    passwordForm.current = ''
    passwordForm.new     = ''
    passwordForm.confirm = ''
    notify.success('✅ Password berhasil diubah!')
  } catch (e) {
    const message = e.response?.data?.message || 'Gagal mengubah password.'
    notify.error(`❌ ${message}`)
  } finally {
    isChangingPassword.value = false
  }
}

// Orders
const orders       = ref([])
const loadingOrders = ref(false)
const stats = reactive({ totalOrders: 0, totalBooks: 0, totalSpend: 0 })

// Addresses
const addresses = ref([])
const loadingAddresses = ref(false)
const showAddressModal = ref(false)
const editingAddress = ref(null)
const addressForm = reactive({
  recipient_name: '',
  phone_number: '',
  province: '',
  city: '',
  district: '',
  postal_code: '',
  street_address: '',
  is_primary: false,
  notes: '',
})

async function fetchAddresses() {
  loadingAddresses.value = true
  try {
    const { data } = await api.get('/addresses')
    addresses.value = data.data || []
  } catch (e) {
    notify.error('Gagal memuat alamat.')
  } finally {
    loadingAddresses.value = false
  }
}

function openAddressModal(address = null) {
  if (address) {
    editingAddress.value = address
    Object.assign(addressForm, address)
  } else {
    editingAddress.value = null
    Object.assign(addressForm, {
      recipient_name: auth.user?.name || '',
      phone_number: '',
      province: '',
      city: '',
      district: '',
      postal_code: '',
      street_address: '',
      is_primary: false,
      notes: '',
    })
  }
  showAddressModal.value = true
}

function closeAddressModal() {
  showAddressModal.value = false
  editingAddress.value = null
}

async function handleSaveAddress() {
  try {
    if (editingAddress.value) {
      // Update
      await api.put(`/addresses/${editingAddress.value.id}`, addressForm)
      notify.success('✅ Alamat berhasil diperbarui!')
    } else {
      // Create
      await api.post('/addresses', addressForm)
      notify.success('✅ Alamat berhasil ditambahkan!')
    }
    closeAddressModal()
    fetchAddresses()
  } catch (e) {
    const message = e.response?.data?.message || 'Gagal menyimpan alamat.'
    notify.error(`❌ ${message}`)
  }
}

async function handleDeleteAddress(id) {
  if (!confirm('Yakin ingin menghapus alamat ini?')) return
  try {
    await api.delete(`/addresses/${id}`)
    notify.success('✅ Alamat berhasil dihapus!')
    fetchAddresses()
  } catch (e) {
    notify.error('❌ Gagal menghapus alamat.')
  }
}

onMounted(async () => {
  // Prefill form
  profileForm.name  = auth.user?.name  || ''
  profileForm.email = auth.user?.email || ''
  
  // Load orders
  loadingOrders.value = true
  try {
    const { data } = await api.get('/orders')
    orders.value = data.data || []
    stats.totalOrders = orders.value.length
    stats.totalBooks  = orders.value.reduce((s, o) => s + (o.order_items?.length || 0), 0)
    stats.totalSpend  = orders.value.reduce((s, o) => s + Number(o.total_price || 0), 0)
  } catch (_) {}
  finally { loadingOrders.value = false }
  
  // Load addresses
  fetchAddresses()
})

function formatPrice(p) { return 'Rp' + Number(p || 0).toLocaleString('id-ID') }
function formatDate(d) {
  if (!d) return ''
  return new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })
}
function statusLabel(s) {
  const m = { pending: 'Menunggu', paid: 'Dibayar', shipped: 'Dikirim', completed: 'Selesai', cancelled: 'Dibatalkan' }
  return m[s] || s
}
</script>

<style scoped>
.profile-page { padding: 2.5rem 0 5rem; min-height: 70vh; }

/* Hero */
.profile-hero {
  background: white;
  border: 1px solid var(--color-border);
  border-radius: 1.25rem;
  padding: 2rem;
  margin-bottom: 1.5rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 2rem;
  flex-wrap: wrap;
}
.avatar-section { display: flex; align-items: center; gap: 1.5rem; }
.avatar-wrapper {
  position: relative;
  width: 90px; height: 90px;
  flex-shrink: 0;
}
.avatar-img {
  width: 90px; height: 90px;
  border-radius: 50%;
  object-fit: cover;
  border: 3px solid var(--color-border);
}
.avatar-initials-lg {
  width: 90px; height: 90px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--color-primary), var(--color-accent));
  display: flex; align-items: center; justify-content: center;
  font-family: var(--font-display);
  font-size: 1.8rem;
  font-weight: 700;
  color: white;
  border: 3px solid var(--color-border);
}
.avatar-upload-btn {
  position: absolute;
  bottom: 0; right: 0;
  width: 28px; height: 28px;
  background: var(--color-accent);
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  color: white;
  cursor: pointer;
  border: 2px solid white;
  transition: background-color 0.15s;
}
.avatar-upload-btn:hover { background: var(--color-accent-hover); }

.profile-name {
  font-family: var(--font-display);
  font-size: 1.25rem;
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0 0 0.2rem;
}
.profile-email { font-size: 0.85rem; color: var(--color-text-muted); margin: 0 0 0.5rem; }
.role-badge {
  display: inline-flex;
  align-items: center;
  padding: 0.2rem 0.75rem;
  border-radius: 99px;
  font-size: 0.75rem;
  font-weight: 600;
  font-family: var(--font-display);
}
.role-badge.admin    { background: #fef9c3; color: #92400e; }
.role-badge.customer { background: var(--color-primary-light); color: var(--color-primary); }

.profile-stats { display: flex; align-items: center; gap: 2rem; }
.stat-item { display: flex; flex-direction: column; align-items: center; gap: 0.2rem; }
.stat-num { font-family: var(--font-display); font-size: 1.2rem; font-weight: 700; color: var(--color-text-primary); }
.stat-lbl { font-size: 0.72rem; color: var(--color-text-muted); text-align: center; }
.stat-div { width: 1px; height: 36px; background: var(--color-border); }

/* Tabs */
.profile-tabs {
  display: flex;
  gap: 0.25rem;
  border-bottom: 2px solid var(--color-border);
  margin-bottom: 1.75rem;
}
.tab-btn {
  padding: 0.65rem 1.25rem;
  font-family: var(--font-display);
  font-size: 0.875rem;
  font-weight: 500;
  color: var(--color-text-muted);
  background: transparent;
  border: none;
  border-bottom: 2px solid transparent;
  margin-bottom: -2px;
  cursor: pointer;
  transition: color 0.15s, border-color 0.15s;
}
.tab-btn:hover { color: var(--color-text-primary); }
.tab-btn.active { color: var(--color-accent); border-bottom-color: var(--color-accent); font-weight: 700; }

/* Form card */
.form-card {
  background: white;
  border: 1px solid var(--color-border);
  border-radius: 1.25rem;
  padding: 2rem;
}
.form-section-title {
  font-family: var(--font-display);
  font-size: 1rem;
  font-weight: 700;
  color: var(--color-text-primary);
  margin: 0 0 1.25rem;
}
.profile-form   { display: flex; flex-direction: column; gap: 1rem; }
.form-row       { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
.form-group     { display: flex; flex-direction: column; gap: 0.4rem; }
.form-label     { font-size: 0.82rem; font-weight: 600; color: var(--color-text-primary); font-family: var(--font-display); }
.form-actions   { display: flex; justify-content: flex-end; padding-top: 0.5rem; }
.divider-section{ height: 1px; background: var(--color-border); margin: 2rem 0; }

.alert-success {
  padding: 0.75rem 1rem; border-radius: var(--radius-md);
  background: #dcfce7; color: #15803d; font-size: 0.85rem;
}
.alert-error {
  padding: 0.75rem 1rem; border-radius: var(--radius-md);
  background: #fee2e2; color: #dc2626; font-size: 0.85rem;
}

/* Avatar preview */
.avatar-preview-bar {
  display: flex; align-items: center; gap: 0.75rem;
  padding: 0.75rem; background: var(--color-bg); border-radius: var(--radius-md);
}
.preview-thumb  { width: 48px; height: 48px; border-radius: 50%; object-fit: cover; border: 2px solid var(--color-border); }
.preview-name   { font-size: 0.82rem; font-weight: 600; color: var(--color-text-primary); margin: 0; }
.preview-size   { font-size: 0.72rem; color: var(--color-text-muted); margin: 0; }
.preview-remove {
  margin-left: auto; width: 28px; height: 28px;
  border-radius: 50%; border: none; background: #fee2e2; color: #dc2626;
  cursor: pointer; font-size: 1rem; display: flex; align-items: center; justify-content: center;
}

/* Orders */
.orders-list { display: flex; flex-direction: column; gap: 0.75rem; }
.orders-grid { display: flex; flex-direction: column; gap: 0.75rem; }
.order-skeleton { height: 110px; border-radius: var(--radius-md); background: linear-gradient(90deg,#e8e3db 25%,#f0ece4 50%,#e8e3db 75%); background-size: 200% 100%; animation: shimmer 1.4s infinite; }
@keyframes shimmer { to { background-position: -200% 0; } }

.order-card {
  display: block;
  background: white;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-md);
  padding: 1.1rem 1.25rem;
  text-decoration: none;
  transition: border-color 0.15s, box-shadow 0.15s;
}
.order-card:hover { border-color: var(--color-primary); box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
.order-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem; }
.order-id   { font-family: var(--font-display); font-size: 0.9rem; font-weight: 700; color: var(--color-text-primary); margin-right: 0.5rem; }
.order-date { font-size: 0.75rem; color: var(--color-text-muted); }
.status-badge {
  font-size: 0.7rem; font-weight: 700; padding: 0.2rem 0.65rem;
  border-radius: 99px; font-family: var(--font-display);
}
.status-badge.pending  { background: #fef9c3; color: #854d0e; }
.status-badge.paid     { background: #dcfce7; color: #15803d; }
.status-badge.shipped  { background: #dbeafe; color: #1d4ed8; }
.status-badge.completed{ background: var(--color-primary-light); color: var(--color-primary); }
.status-badge.cancelled{ background: #fee2e2; color: #dc2626; }
.order-items-preview { display: flex; gap: 0.4rem; margin-bottom: 0.75rem; }
.item-thumb {
  width: 40px; height: 50px; border-radius: 4px; overflow: hidden;
  border: 1px solid var(--color-border);
}
.item-thumb img { width: 100%; height: 100%; object-fit: cover; }
.thumb-placeholder { width: 100%; height: 100%; background: #e8e3db; }
.more-thumb {
  display: flex; align-items: center; justify-content: center;
  background: var(--color-primary-light);
  font-size: 0.7rem; font-weight: 700; color: var(--color-primary);
  font-family: var(--font-display);
}
.order-bottom { display: flex; justify-content: space-between; }
.order-count  { font-size: 0.8rem; color: var(--color-text-muted); }
.order-total  { font-family: var(--font-display); font-size: 0.9rem; font-weight: 700; color: var(--color-accent); }

/* Empty */
.empty-tab { text-align: center; padding: 4rem 1rem; color: var(--color-text-muted); }
.empty-tab span { font-size: 3rem; display: block; margin-bottom: 0.75rem; }
.empty-tab p    { font-size: 0.9rem; }

/* Address */
.address-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; }
.address-list   { display: flex; flex-direction: column; gap: 0.75rem; }
.address-item-card {
  display: flex; align-items: flex-start; gap: 0.875rem;
  padding: 1rem; border: 1.5px solid var(--color-accent); background: var(--color-accent-light);
  border-radius: var(--radius-md);
}
.addr-dot {
  width: 28px; height: 28px; background: var(--color-accent); border-radius: 50%;
  display: flex; align-items: center; justify-content: center; color: white; flex-shrink: 0;
}
.addr-body { flex: 1; }
.addr-name-row  { display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.2rem; }
.addr-name      { font-family: var(--font-display); font-size: 0.875rem; font-weight: 600; color: var(--color-text-primary); }
.addr-phone     { font-size: 0.78rem; color: var(--color-text-muted); margin: 0 0 0.2rem; }
.addr-detail    { font-size: 0.78rem; color: var(--color-text-secondary); margin: 0; }
.addr-actions   { display: flex; gap: 0.5rem; flex-shrink: 0; }
.addr-edit-btn, .addr-delete-btn {
  font-size: 0.78rem; font-weight: 600; background: none; border: none; cursor: pointer; font-family: var(--font-display);
  padding: 0.25rem;
  transition: opacity 0.15s;
}
.addr-edit-btn  { color: var(--color-accent); }
.addr-delete-btn { color: var(--color-danger, #dc2626); }
.addr-edit-btn:hover, .addr-delete-btn:hover { opacity: 0.75; }

.loading-state, .no-addresses-state {
  padding: 2rem;
  text-align: center;
  color: var(--color-text-secondary);
}
.no-addresses-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 1rem;
}

/* Modal */
.modal-overlay {
  position: fixed; top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center;
  z-index: 1000;
}
.modal-card {
  background: white; border-radius: 1rem; box-shadow: 0 10px 40px rgba(0,0,0,0.2);
  max-width: 500px; width: 90vw; max-height: 90vh; overflow-y: auto;
}
.modal-header {
  display: flex; justify-content: space-between; align-items: center;
  padding: 1.5rem; border-bottom: 1px solid var(--color-border);
}
.modal-header h3 { margin: 0; font-family: var(--font-display); font-size: 1.1rem; font-weight: 700; }
.modal-close-btn {
  background: none; border: none; font-size: 1.5rem; cursor: pointer;
  color: var(--color-text-secondary); transition: color 0.15s;
}
.modal-close-btn:hover { color: var(--color-text-primary); }
.address-form { padding: 1.5rem; display: flex; flex-direction: column; gap: 1rem; }
.modal-footer {
  display: flex; gap: 1rem; padding: 1rem; border-top: 1px solid var(--color-border);
  background: var(--color-bg-secondary);
}
.btn-secondary {
  flex: 1; padding: 0.75rem; background: var(--color-bg-secondary); border: 1px solid var(--color-border);
  border-radius: var(--radius-md); font-family: var(--font-display); font-weight: 600;
  cursor: pointer; transition: background-color 0.15s;
}
.btn-secondary:hover { background: var(--color-border); }

.checkbox-label {
  display: flex; align-items: center; gap: 0.5rem; cursor: pointer;
  font-size: 0.9rem; color: var(--color-text-secondary);
}
.checkbox-label input { cursor: pointer; }

@media (max-width: 768px) {
  .profile-hero   { flex-direction: column; align-items: flex-start; }
  .profile-stats  { width: 100%; justify-content: space-around; }
  .form-row       { grid-template-columns: 1fr; }
}
</style>