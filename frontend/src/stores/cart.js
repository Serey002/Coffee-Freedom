import { defineStore } from 'pinia'
import http from '../api/http'

export const useCartStore = defineStore('cart', {
  state: () => ({
    items: [],
  }),
  getters: {
    count: (state) => state.items.reduce((sum, item) => sum + item.quantity, 0),
    total: (state) => state.items.reduce((sum, item) => sum + item.line_total, 0),
  },
  actions: {
    async fetchCart() {
      const { data } = await http.get('/cart')
      this.items = data.data
    },
    async add(productId, quantity = 1) {
      await http.post('/cart', { product_id: productId, quantity })
      await this.fetchCart()
    },
    async update(itemId, quantity) {
      await http.put(`/cart/${itemId}`, { quantity })
      await this.fetchCart()
    },
    async remove(itemId) {
      await http.delete(`/cart/${itemId}`)
      await this.fetchCart()
    },
    clearLocal() {
      this.items = []
    },
  },
})
