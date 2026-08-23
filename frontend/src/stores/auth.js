import { defineStore } from 'pinia'
import api from '@/services/api'
import router from '@/router'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: JSON.parse(localStorage.getItem('user')) || null,
    token: localStorage.getItem('token') || null,
  }),
  getters: {
    isAuthenticated: (state) => !!state.token,
    isAdmin: (state) => state.user?.role === 'admin',
  },
  actions: {
    async login(email, password) {
      try {
        const response = await api.post('/login', { email, password })
        const { token, user } = response.data
        this.token = token
        this.user = user
        localStorage.setItem('token', token)
        localStorage.setItem('user', JSON.stringify(user))
        router.push('/')
      } catch (error) {
        throw error
      }
    },
    async logout() {
      try {
        await api.post('/logout')
      } catch (e) {
        //
      } finally {
        this.token = null;
        this.user = null;
        localStorage.removeItem('token')
        localStorage.removeItem('user')
        router.push('/login')
      }
    },
  },
})
