import { defineStore } from 'pinia'
import apiFetch from '@/services/api.js'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
  }),
  
  actions: {
    async fetchUser() {
      const token = localStorage.getItem('token')
      if (!token) return 
      try {
        const response = await apiFetch('/api/user', {
          method: 'GET',
          headers: {
            Authorization: `Bearer ${token}`,
            Accept: 'application/json',
          },
        })
        this.user = response.data || response 
      } catch (error) {
        console.error('Gagal ambil user di Pinia:', error)
        this.user = null
      }
    }
  }
})