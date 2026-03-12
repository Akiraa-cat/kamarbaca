<template>
  <div v-if="lastPage > 1" class="pagination">
    <button class="page-btn" :disabled="currentPage === 1" @click="$emit('change', 1)" aria-label="Pertama">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="11 17 6 12 11 7"/><polyline points="18 17 13 12 18 7"/></svg>
    </button>
    <button class="page-btn" :disabled="currentPage === 1" @click="$emit('change', currentPage - 1)" aria-label="Sebelumnya">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
    </button>

    <span class="page-info">{{ currentPage }} dari {{ lastPage }}</span>

    <button class="page-btn" :disabled="currentPage === lastPage" @click="$emit('change', currentPage + 1)" aria-label="Selanjutnya">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
    </button>
    <button class="page-btn" :disabled="currentPage === lastPage" @click="$emit('change', lastPage)" aria-label="Terakhir">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="13 17 18 12 13 7"/><polyline points="6 17 11 12 6 7"/></svg>
    </button>
  </div>
</template>

<script setup>
defineProps({
  currentPage: { type: Number, required: true },
  lastPage:    { type: Number, required: true },
})
defineEmits(['change'])
</script>

<style scoped>
.pagination {
  display: flex;
  align-items: center;
  gap: 0.375rem;
  justify-content: center;
}
.page-btn {
  width: 34px; height: 34px;
  display: flex; align-items: center; justify-content: center;
  border: 1.5px solid var(--color-border);
  border-radius: var(--radius-full);
  background: white;
  cursor: pointer;
  color: var(--color-text-secondary);
  transition: all 0.15s;
}
.page-btn:hover:not(:disabled) {
  border-color: var(--color-primary);
  color: var(--color-primary);
  background: var(--color-primary-light);
}
.page-btn:disabled {
  opacity: 0.35;
  cursor: not-allowed;
}
.page-info {
  padding: 0.35rem 1rem;
  border: 1.5px solid var(--color-border);
  border-radius: var(--radius-full);
  font-size: 0.82rem;
  font-family: var(--font-display);
  font-weight: 500;
  color: var(--color-text-primary);
  background: white;
  min-width: 90px;
  text-align: center;
}
</style>