// src/stores/notifications.js
import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useNotificationStore = defineStore('notifications', () => {
  const notifications = ref([])
  let nextId = 1

  function addNotification(message, type = 'info', duration = 3000) {
    const id = nextId++
    const notification = { id, message, type }
    
    notifications.value.push(notification)
    
    // Auto-remove after duration
    if (duration > 0) {
      setTimeout(() => {
        removeNotification(id)
      }, duration)
    }
    
    return id
  }

  function removeNotification(id) {
    const index = notifications.value.findIndex(n => n.id === id)
    if (index > -1) {
      notifications.value.splice(index, 1)
    }
  }

  function success(message, duration = 3000) {
    return addNotification(message, 'success', duration)
  }

  function error(message, duration = 6000) {
    return addNotification(message, 'error', duration)
  }

  function warning(message, duration = 4000) {
    return addNotification(message, 'warning', duration)
  }

  function info(message, duration = 3000) {
    return addNotification(message, 'info', duration)
  }

  return { 
    notifications, 
    addNotification, 
    removeNotification, 
    success, 
    error, 
    warning, 
    info 
  }
})
