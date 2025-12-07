import { defineStore } from 'pinia'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    isAuthenticated: false,
    user: null,
  }),
  actions: {
    login(userData) {
      this.isAuthenticated = true
      this.user = userData
      localStorage.setItem('auth', JSON.stringify(this.$state))
    },
    logout() {
      this.isAuthenticated = false
      this.user = null
      localStorage.removeItem('auth')
    },
    load() {
      const saved = localStorage.getItem('auth')
      if (saved) {
        this.$state = JSON.parse(saved)
      }
    },
  },
})

