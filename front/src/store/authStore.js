import create from 'zustand'
import axiosClient from '../api/axiosClient'

const useAuthStore = create((set) => ({
  user: null,
  token: null,
  loading: false,
  error: null,

  init: async () => {
    try {
      const res = await axiosClient.get('/me')
      set({ user: res.data })
    } catch (e) {
      set({ user: null })
    }
  },

  register: async (payload) => {
    set({ loading: true, error: null })
    try {
      await axiosClient.get('/sanctum/csrf-cookie') // if backend expects CSRF cookie
      const res = await axiosClient.post('/register', payload)
      set({ user: res.data.user, token: res.data.token, loading: false })
      axiosClient.defaults.headers.common['Authorization'] = `Bearer ${res.data.token}`
    } catch (e) {
      set({ error: e.response?.data ?? e.message, loading: false })
    }
  },

  login: async (email, password) => {
    set({ loading: true, error: null })
    try {
      await axiosClient.get('/sanctum/csrf-cookie')
      const res = await axiosClient.post('/login', { email, password })
      set({ user: res.data.user, token: res.data.token, loading: false })
      axiosClient.defaults.headers.common['Authorization'] = `Bearer ${res.data.token}`
    } catch (e) {
      set({ error: e.response?.data ?? e.message, loading: false })
    }
  },

  logout: async () => {
    try {
      await axiosClient.post('/logout')
    } catch (e) {}
    set({ user: null, token: null })
    delete axiosClient.defaults.headers.common['Authorization']
  }
}))

export default useAuthStore
