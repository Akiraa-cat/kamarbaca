// src/stores/auth.js
import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '@/services/api'

export const useAuthStore = defineStore('auth', () => {
  const user  = ref(JSON.parse(localStorage.getItem('kamarbaca_user') || 'null'))
  const token = ref(localStorage.getItem('kamarbaca_token') || null)

  const isLoggedIn = computed(() => !!token.value)
  const isAdmin    = computed(() => user.value?.role === 'admin')

  function setAuth(userData, tokenValue) {
    user.value  = userData
    token.value = tokenValue
    localStorage.setItem('kamarbaca_user',  JSON.stringify(userData))
    localStorage.setItem('kamarbaca_token', tokenValue)
  }

  function clearAuth() {
    user.value  = null
    token.value = null
    localStorage.removeItem('kamarbaca_user')
    localStorage.removeItem('kamarbaca_token')
  }

  async function login(credentials) {
    const { data } = await api.post('/login', credentials)
    setAuth(data.user, data.access_token)
    return data
  }

  async function register(payload) {
    const { data } = await api.post('/register', payload)
    setAuth(data.user, data.access_token)
    return data
  }

  async function logout() {
    try { await api.post('/logout') } catch (_) {}
    clearAuth()
  }

  async function fetchMe() {
    if (!token.value) return
    try {
      const { data } = await api.get('/me')
      user.value = data
      localStorage.setItem('kamarbaca_user', JSON.stringify(data))
    } catch (_) {
      clearAuth()
    }
  }

  return { user, token, isLoggedIn, isAdmin, login, register, logout, fetchMe, clearAuth }
})