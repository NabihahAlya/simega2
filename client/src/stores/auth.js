import { defineStore } from 'pinia'
import apiFetch from '@/services/api.js'
import { useRouter } from 'vue-router'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
  }),

  actions: {
    async fetchUser() {
      const token = localStorage.getItem('token')
      const router = useRouter()
      if (!token) {
        router.push('/')
      }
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
        if (error.status == 401){
          router.push('/')
        }
        this.user = null
      }
    }
  }
})
