    <template>
  <div>
    <Navbar />
    <main class="page-content" v-if="!booksStore.loading && booksStore.book">
      <div class="section-container">
        <nav class="breadcrumb">
          <RouterLink to="/">Beranda</RouterLink>
          <span>/</span>
          <RouterLink to="/rak-buku">Rak Buku</RouterLink>
          <span>/</span>
          <span>{{ booksStore.book.title }}</span>
        </nav>
        <div class="detail-grid">
          <div class="detail-cover-col">
            <div class="book-cover-lg">
              <img v-if="booksStore.book.cover_image" :src="booksStore.book.cover_image" :alt="booksStore.book.title" class="cover-img-lg" />
              <div v-else class="cover-placeholder-lg"><svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" opacity="0.25"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg></div>
            </div>
          </div>
          <div class="detail-info-col">
            <span v-if="booksStore.book.category" class="badge badge-primary" style="margin-bottom:0.75rem;display:inline-flex;">{{ booksStore.book.category.name }}</span>
            <h1 class="detail-title">{{ booksStore.book.title }}</h1>
            <p class="detail-author">oleh {{ booksStore.book.author }}</p>
            <div class="detail-meta">
              <span class="meta-chip"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>~3 Jam Baca</span>
              <span class="stock-chip" :class="booksStore.book.stock > 0 ? 'in-stock' : 'out-stock'">{{ booksStore.book.stock > 0 ? 'Stok: ' + booksStore.book.stock : 'Habis' }}</span>
            </div>
            <p class="detail-price">{{ formatPrice(booksStore.book.price) }}</p>
            <div class="detail-actions">
              <div class="qty-wrapper">
                <button class="qty-btn" :disabled="qty <= 1" @click="qty--"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="5" y1="12" x2="19" y2="12"/></svg></button>
                <span class="qty-val">{{ qty }}</span>
                <button class="qty-btn" @click="qty++"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></button>
              </div>
              <button class="btn-primary" style="flex:1;" :disabled="booksStore.book.stock === 0 || isAdding" @click="handleAddToCart">
                {{ booksStore.book.stock === 0 ? 'Stok Habis' : isAdding ? 'Menambahkan...' : 'Tambah ke Keranjang' }}
              </button>
            </div>
            <div class="detail-desc">
              <h3 class="desc-title">Tentang Buku</h3>
              <p class="desc-text">{{ booksStore.book.description || 'Deskripsi belum tersedia.' }}</p>
            </div>
          </div>
        </div>
      </div>
    </main>
    <main v-else style="padding:4rem 0;"><div class="section-container"><div style="height:400px;border-radius:1rem;background:linear-gradient(90deg,#e8e3db 25%,#f0ece4 50%,#e8e3db 75%);background-size:200% 100%;animation:shimmer 1.4s infinite;" /></div></main>
    <Footer />
  </div>
</template>
<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import Navbar from '@/components/common/Navbar.vue'
import Footer from '@/components/common/Footer.vue'
import { useBooksStore } from '@/stores/books'
import { useAuthStore }  from '@/stores/auth'
import { useCartStore }  from '@/stores/cart'
import { useNotificationStore } from '@/stores/notifications'
const route = useRoute(); const router = useRouter()
const booksStore = useBooksStore(); const auth = useAuthStore(); const cart = useCartStore(); const notify = useNotificationStore()
const qty = ref(1); const isAdding = ref(false)
onMounted(() => booksStore.fetchBook(route.params.id))
function formatPrice(p) { return 'Rp' + Number(p||0).toLocaleString('id-ID') }
async function handleAddToCart() {
  if (!auth.isLoggedIn) { router.push({ name:'Login', query:{ redirect: route.fullPath } }); return }
  isAdding.value = true
  try { 
    await cart.addToCart(booksStore.book.id, qty.value)
    notify.success(`"${booksStore.book.title}" ditambahkan ke keranjang! (${qty.value}x)`)
  } catch (e) {
    const status = e.response?.status
    const message = e.response?.data?.message
    if (status === 404) {
      notify.error('Buku tidak ditemukan.')
    } else if (status === 422) {
      notify.error(message || 'Data tidak valid.')
    } else if (status === 500) {
      notify.error('⚠️ Server sedang bermasalah. Coba lagi nanti.')
    } else {
      notify.error(message || 'Gagal menambahkan ke keranjang. Coba lagi.')
    }
  } finally { isAdding.value = false }
}
</script>
<style scoped>
.page-content{padding:2.5rem 0 5rem;}
.breadcrumb{display:flex;align-items:center;gap:0.5rem;font-size:0.8rem;color:var(--color-text-muted);margin-bottom:2rem;}
.breadcrumb a{color:var(--color-text-muted);text-decoration:none;}
.breadcrumb a:hover{color:var(--color-primary);}
.detail-grid{display:grid;grid-template-columns:320px 1fr;gap:3rem;align-items:start;}
.book-cover-lg{border-radius:var(--radius-xl);overflow:hidden;box-shadow:0 16px 48px rgba(0,0,0,.14);}
.cover-img-lg{width:100%;aspect-ratio:3/4;object-fit:cover;display:block;}
.cover-placeholder-lg{width:100%;aspect-ratio:3/4;background:linear-gradient(135deg,#e8e3db,#d5cfc6);display:flex;align-items:center;justify-content:center;}
.detail-title{font-family:var(--font-display);font-size:1.8rem;font-weight:700;color:var(--color-text-primary);margin:0.25rem 0;line-height:1.2;}
.detail-author{font-size:0.9rem;color:var(--color-text-muted);margin:0 0 1rem;}
.detail-meta{display:flex;gap:0.5rem;flex-wrap:wrap;margin-bottom:1.25rem;}
.meta-chip{display:flex;align-items:center;gap:0.35rem;padding:0.3rem 0.75rem;border:1px solid var(--color-border);border-radius:var(--radius-full);font-size:0.78rem;color:var(--color-text-secondary);background:white;}
.stock-chip{padding:0.3rem 0.75rem;border-radius:var(--radius-full);font-size:0.78rem;font-weight:600;}
.in-stock{background:#dcfce7;color:#15803d;}
.out-stock{background:#fee2e2;color:#dc2626;}
.detail-price{font-family:var(--font-display);font-size:1.8rem;font-weight:700;color:var(--color-accent);margin:0 0 1.5rem;}
.detail-actions{display:flex;gap:0.75rem;align-items:center;margin-bottom:2rem;}
.qty-wrapper{display:flex;align-items:center;gap:0.75rem;border:1.5px solid var(--color-border);border-radius:var(--radius-full);padding:0.4rem 0.75rem;background:white;}
.qty-btn{width:28px;height:28px;display:flex;align-items:center;justify-content:center;background:transparent;border:none;cursor:pointer;color:var(--color-text-secondary);border-radius:50%;}
.qty-btn:hover:not(:disabled){background:var(--color-primary-light);color:var(--color-primary);}
.qty-btn:disabled{opacity:.3;cursor:not-allowed;}
.qty-val{font-family:var(--font-display);font-weight:700;font-size:0.95rem;min-width:24px;text-align:center;}
.detail-desc{padding-top:1.5rem;border-top:1px solid var(--color-border);}
.desc-title{font-family:var(--font-display);font-size:1rem;font-weight:700;margin:0 0 0.75rem;}
.desc-text{font-size:0.9rem;color:var(--color-text-secondary);line-height:1.8;margin:0;}
@keyframes shimmer{to{background-position:-200% 0;}}
@media(max-width:768px){.detail-grid{grid-template-columns:1fr;}.book-cover-lg{max-width:280px;margin:0 auto;}}
</style>