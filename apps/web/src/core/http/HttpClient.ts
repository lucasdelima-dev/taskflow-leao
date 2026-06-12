import axios, { AxiosError } from 'axios'
import { Notify } from 'quasar'

const TOKEN_KEY = 'taskflow.access_token'

export const http = axios.create({
  baseURL: '/api',
  timeout: 15000,
})

http.interceptors.request.use((config) => {
  const token = localStorage.getItem(TOKEN_KEY)

  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }

  return config
})

http.interceptors.response.use(
  (response) => response,
  (error: AxiosError<{ error?: string }>) => {
    if (error.response?.status === 401) {
      localStorage.removeItem(TOKEN_KEY)
    }

    const message = error.response?.data?.error ?? error.message
    Notify.create({ type: 'negative', message })

    throw error
  },
)

export { TOKEN_KEY }
