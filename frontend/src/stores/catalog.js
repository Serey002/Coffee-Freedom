import { defineStore } from 'pinia'
import http from '../api/http'

export const useCatalogStore = defineStore('catalog', {
  state: () => ({
    products: [],
    categories: [],
    product: null,
    meta: null,
    loading: false,
  }),
  actions: {
    async fetchCategories() {
      const { data } = await http.get('/categories')
      this.categories = data.data
    },
    async fetchProducts(params = {}) {
      this.loading = true
      try {
        const { data } = await http.get('/products', { params })
        this.products = data.data
        this.meta = data.meta
      } finally {
        this.loading = false
      }
    },
    async fetchProduct(id) {
      const { data } = await http.get(`/products/${id}`)
      this.product = data.data
    },
  },
})
