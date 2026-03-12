// src/stores/cart.js
import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '@/services/api'

export const useCartStore = defineStore('cart', () => {
  const items   = ref([])
  const loading = ref(false)

  const totalItems = computed(() =>
    items.value.reduce((sum, i) => sum + i.quantity, 0)
  )
  const totalPrice = computed(() =>
    items.value.reduce((sum, i) => sum + (i.book?.price || 0) * i.quantity, 0)
  )

  async function fetchCart() {
    loading.value = true
    try {
      const { data } = await api.get('/cart')
      // API returns CartResource wrapped in data key: { data: { id, user_id, items: [...] } }
      const cartData = data.data || data
      items.value = Array.isArray(cartData.items) ? cartData.items : []
    } catch (error) {
      console.error('Fetch cart error:', error)
      items.value = []
    } finally {
      loading.value = false
    }
  }

  async function addToCart(bookId, quantity = 1) {
    try {
      const { data } = await api.post('/cart', { book_id: bookId, quantity })
      const cartData = data.data || data
      items.value = Array.isArray(cartData.items) ? cartData.items : []
      return data
    } catch (error) {
      console.error('Add to cart error:', error)
      throw error
    }
  }

  async function updateQuantity(cartItemId, quantity) {
    try {
      const { data } = await api.put(`/cart/${cartItemId}`, { quantity })
      const cartData = data.data || data
      items.value = Array.isArray(cartData.items) ? cartData.items : []
    } catch (error) {
      console.error('Update quantity error:', error)
      throw error
    }
  }

  async function removeItem(cartItemId) {
    try {
      const { data } = await api.delete(`/cart/${cartItemId}`)
      const cartData = data.data || data
      items.value = Array.isArray(cartData.items) ? cartData.items : []
    } catch (error) {
      console.error('Remove item error:', error)
      throw error
    }
  }

  async function clearCart() {
    for (const item of items.value) {
      await api.delete(`/cart/${item.id}`)
    }
    items.value = []
  }

  return { items, loading, totalItems, totalPrice, fetchCart, addToCart, updateQuantity, removeItem, clearCart }
})