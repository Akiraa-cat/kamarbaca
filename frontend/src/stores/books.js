// src/stores/books.js
import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '@/services/api'

export const useBooksStore = defineStore('books', () => {
  const books      = ref([])
  const categories = ref([])
  const book       = ref(null)
  const meta       = ref({})
  const loading    = ref(false)

  async function fetchBooks(params = {}) {
    loading.value = true
    try {
      const { data } = await api.get('/books', { params })
      books.value = data.data
      meta.value  = data.meta || {}
    } finally {
      loading.value = false
    }
  }

  async function fetchBook(id) {
    loading.value = true
    try {
      const { data } = await api.get(`/books/${id}`)
      book.value = data.data
    } finally {
      loading.value = false
    }
  }

  async function fetchCategories() {
    const { data } = await api.get('/categories')
    categories.value = data.data
  }

  return { books, categories, book, meta, loading, fetchBooks, fetchBook, fetchCategories }
})