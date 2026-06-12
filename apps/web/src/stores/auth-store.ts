import { defineStore } from 'pinia'
import { http, TOKEN_KEY } from '@/core/http/HttpClient'

export interface AuthUser {
  id: number
  name: string
  email: string
  role: string
}

interface LoginResponse {
  access_token: string
  token_type: 'Bearer'
  expires_in: number
  user: AuthUser
}

export const useAuthStore = defineStore('auth', {
  state: () => ({
    accessToken: localStorage.getItem(TOKEN_KEY),
    user: null as AuthUser | null,
  }),
  getters: {
    isAuthenticated: (state) => Boolean(state.accessToken),
  },
  actions: {
    async login(email: string, password: string) {
      const { data } = await http.post<LoginResponse>('/auth/login', { email, password })

      this.accessToken = data.access_token
      this.user = data.user
      localStorage.setItem(TOKEN_KEY, data.access_token)
    },
    async loadMe() {
      const { data } = await http.get<{ user: AuthUser }>('/auth/me')
      this.user = data.user
    },
    logout() {
      this.accessToken = null
      this.user = null
      localStorage.removeItem(TOKEN_KEY)
    },
  },
})
