// src/services/api.js
import axios from 'axios'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://localhost:8000/api',
  headers: {
    'Content-Type': 'application/json',
    Accept: 'application/json',
  },
  withCredentials: false,
})

// Request interceptor — inject token & handle FormData
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('kamarbaca_token')
    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }
    
    // If data is FormData, let browser auto-set Content-Type with boundary
    if (config.data instanceof FormData) {
      delete config.headers['Content-Type']
    }
    
    return config
  },
  (error) => Promise.reject(error)
)

// Response interceptor — handle 401
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('kamarbaca_token')
      localStorage.removeItem('kamarbaca_user')
      window.location.href = '/login'
    }
    return Promise.reject(error)
  }
)

export default api