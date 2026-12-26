import { defineStore } from 'pinia'
import { ref } from 'vue'
import type { AuthSession, User } from '../types/user'
import {
  getProfile,
  login as loginRequest,
  logout as logoutRequest,
  register as registerRequest,
  updateProfile as updateProfileRequest,
  type Credentials,
  type ProfileUpdate,
  type Registration,
} from '../services/auth'
import { TOKEN_STORAGE_KEY } from '../services/api'

export const useAuthStore = defineStore('auth', () => {
  const user = ref<User | null>(null)
  const token = ref(localStorage.getItem(TOKEN_STORAGE_KEY))
  const isReady = ref(false)

  function applySession(session: AuthSession) {
    token.value = session.token
    user.value = session.user
    localStorage.setItem(TOKEN_STORAGE_KEY, session.token)
    isReady.value = true
  }

  function clearSession() {
    user.value = null
    token.value = null
    localStorage.removeItem(TOKEN_STORAGE_KEY)
    isReady.value = true
  }

  async function restoreSession() {
    if (!token.value) {
      isReady.value = true
      return
    }

    try {
      user.value = await getProfile()
    } catch (error) {
      throw error
    } finally {
      isReady.value = true
    }
  }

  async function login(payload: Credentials) {
    applySession(await loginRequest(payload))
  }

  async function register(payload: Registration) {
    applySession(await registerRequest(payload))
  }

  async function logout() {
    try {
      await logoutRequest()
    } finally {
      clearSession()
    }
  }

  async function updateProfile(payload: ProfileUpdate) {
    user.value = await updateProfileRequest(payload)
  }

  return {
    user,
    token,
    isReady,
    isAuthenticated: () => Boolean(token.value && user.value),
    applySession,
    clearSession,
    restoreSession,
    login,
    register,
    logout,
    updateProfile,
  }
})
