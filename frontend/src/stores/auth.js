import { defineStore } from 'pinia'
import http from '../api/http'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: JSON.parse(localStorage.getItem('cf_user') || 'null'),
    token: localStorage.getItem('cf_token'),
  }),
  actions: {
    persist(payload) {
      this.user = payload.user
      this.token = payload.token
      localStorage.setItem('cf_user', JSON.stringify(payload.user))
      localStorage.setItem('cf_token', payload.token)
    },
    async login(credentials) {
      const { data } = await http.post('/auth/login', credentials)
      this.persist(data)
    },
    async register(form) {
      const { data } = await http.post('/auth/register', form)
      this.persist(data)
    },
    async fetchMe() {
      const { data } = await http.get('/auth/me')
      this.user = data.data
      localStorage.setItem('cf_user', JSON.stringify(this.user))
    },
    async updateProfile(form) {
      const { data } = await http.put('/profile', form)
      this.user = data.data
      localStorage.setItem('cf_user', JSON.stringify(this.user))
    },
    async logout() {
      if (this.token) {
        await http.post('/auth/logout').catch(() => {})
      }
      this.user = null
      this.token = null
      localStorage.removeItem('cf_user')
      localStorage.removeItem('cf_token')
    },
  },
})
