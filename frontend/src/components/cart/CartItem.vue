<template>
  <div class="cart-item">
    <!-- Checkbox -->
    <input
      type="checkbox"
      :checked="selected"
      @change="$emit('select', item.id)"
      class="item-checkbox"
      style="width: 20px; height: 20px; cursor: pointer; flex-shrink: 0;"
    />

    <!-- Cover -->
    <div class="item-cover">
      <img
        v-if="item.book?.cover_image"
        :src="item.book.cover_image"
        :alt="item.book?.title"
        class="cover-img"
      />
      <div v-else class="cover-placeholder">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" opacity="0.4">
          <path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
        </svg>
      </div>
    </div>

    <!-- Info -->
    <div class="item-info">
      <h4 class="item-title">{{ item.book?.title }}</h4>
      <p class="item-author">{{ item.book?.author }}</p>

      <!-- Qty Controls -->
      <div class="qty-row">
        <div class="qty-controls">
          <button class="qty-btn" :disabled="item.quantity <= 1 || loading" @click="$emit('update', item.id, item.quantity - 1)">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="5" y1="12" x2="19" y2="12"/></svg>
          </button>
          <span class="qty-value">{{ item.quantity }}</span>
          <button class="qty-btn" :disabled="loading" @click="$emit('update', item.id, item.quantity + 1)">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          </button>
        </div>
        <span class="item-price">{{ formatPrice(item.book?.price * item.quantity) }}</span>
      </div>
    </div>

    <!-- Remove -->
    <button class="remove-btn" :disabled="loading" @click="$emit('remove', item.id)" aria-label="Hapus item">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
      </svg>
    </button>
  </div>
</template>

<script setup>
defineProps({
  item:     { type: Object, required: true },
  loading:  { type: Boolean, default: false },
  selected: { type: Boolean, default: false },
})
defineEmits(['update', 'remove', 'select'])

function formatPrice(price) {
  return 'Rp' + Number(price || 0).toLocaleString('id-ID')
}
</script>

<style scoped>
.cart-item {
  display: flex;
  align-items: flex-start;
  gap: 0.875rem;
  padding: 1rem;
  background: white;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-md);
  position: relative;
}
.item-cover {
  width: 60px; height: 75px;
  border-radius: var(--radius-sm);
  overflow: hidden;
  flex-shrink: 0;
  background: var(--color-primary-light);
}
.cover-img { width: 100%; height: 100%; object-fit: cover; }
.cover-placeholder {
  width: 100%; height: 100%;
  display: flex; align-items: center; justify-content: center;
  background: #e8e3db;
}
.item-info { flex: 1; min-width: 0; }
.item-title {
  font-family: var(--font-display);
  font-size: 0.9rem;
  font-weight: 600;
  color: var(--color-text-primary);
  margin: 0 0 0.2rem;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.item-author {
  font-size: 0.78rem;
  color: var(--color-text-muted);
  margin: 0 0 0.6rem;
}
.qty-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.qty-controls {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-full);
  padding: 0.2rem 0.4rem;
}
.qty-btn {
  width: 24px; height: 24px;
  display: flex; align-items: center; justify-content: center;
  background: transparent;
  border: none;
  cursor: pointer;
  color: var(--color-text-secondary);
  border-radius: 50%;
  transition: background-color 0.1s;
}
.qty-btn:hover:not(:disabled) { background: var(--color-primary-light); color: var(--color-primary); }
.qty-btn:disabled { opacity: 0.4; cursor: not-allowed; }
.qty-value {
  font-family: var(--font-display);
  font-size: 0.85rem;
  font-weight: 600;
  min-width: 20px;
  text-align: center;
  color: var(--color-text-primary);
}
.item-price {
  font-family: var(--font-display);
  font-size: 0.9rem;
  font-weight: 700;
  color: var(--color-text-price);
}
.remove-btn {
  position: absolute;
  top: 0.75rem; right: 0.75rem;
  width: 28px; height: 28px;
  display: flex; align-items: center; justify-content: center;
  background: transparent;
  border: none;
  cursor: pointer;
  color: var(--color-text-muted);
  border-radius: 50%;
  transition: background-color 0.1s, color 0.1s;
}
.remove-btn:hover:not(:disabled) {
  background: #fee2e2;
  color: #ef4444;
}
</style>