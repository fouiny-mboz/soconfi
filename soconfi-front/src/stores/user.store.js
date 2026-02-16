import { defineStore } from 'pinia'
import { userApi } from '@/api/user.api'

export const useUserStore = defineStore('users', {
  state: () => ({
    users: [],
    loading: false,
    error: null
  }),

  actions: {
    async fetchUsers() {
      this.loading = true
      try {
        this.users = (await userApi.getAll()).data
      } catch (e) {
        this.error = e
      } finally {
        this.loading = false
      }
    },

    async createUser(data) {
      const res = await userApi.create(data)
      this.users.push(res.data)
    },

    async updateUser(id, data) {
      const res = await userApi.update(id, data)
      const i = this.users.findIndex(u => u.id === id)
      this.users[i] = res.data
    },

    async deleteUser(id) {
      await userApi.delete(id)
      this.users = this.users.filter(u => u.id !== id)
    }
  }
})
