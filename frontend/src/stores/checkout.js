// src/stores/checkout.js
import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useCheckoutStore = defineStore('checkout', () => {
  const selectedItemIds = ref([])
  const discountAmount = ref(0)
  const promoCode = ref('')

  function setSelectedItems(itemIds) {
    selectedItemIds.value = itemIds
  }

  function setDiscount(amount, code = '') {
    discountAmount.value = amount
    promoCode.value = code
  }

  function clearCheckout() {
    selectedItemIds.value = []
    discountAmount.value = 0
    promoCode.value = ''
  }

  return {
    selectedItemIds,
    discountAmount,
    promoCode,
    setSelectedItems,
    setDiscount,
    clearCheckout,
  }
})
