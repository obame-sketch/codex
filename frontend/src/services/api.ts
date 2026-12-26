import axios, { type AxiosError } from 'axios'

export const TOKEN_STORAGE_KEY = 'codex_token'

export const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000/api',
  headers: { Accept: 'application/json' },
})

api.interceptors.request.use((config) => {
  const token = localStorage.getItem(TOKEN_STORAGE_KEY)

  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }

  return config
})

api.interceptors.response.use(
  (response) => response,
  (error: AxiosError<{ message?: string }>) => {
    if (error.response?.status === 401 && localStorage.getItem(TOKEN_STORAGE_KEY)) {
      localStorage.removeItem(TOKEN_STORAGE_KEY)
      window.dispatchEvent(new CustomEvent('codex:unauthorized'))
    }

    return Promise.reject(error)
  },
)

export interface ApiFailure {
  message: string
  errors: Record<string, string[]>
  status?: number
}

export function getApiFailure(error: unknown, fallback: string): ApiFailure {
  if (!axios.isAxiosError(error)) {
    return { message: fallback, errors: {} }
  }

  const response = error.response
  const body = response?.data as { message?: string; errors?: Record<string, string[]> } | undefined
  let message = body?.message

  if (response?.status === 403) {
    message = 'Vous ne disposez pas des droits nécessaires pour cette action.'
  } else if (!response) {
    message = 'Impossible de joindre le serveur. Vérifiez que l’API Laravel est démarrée.'
  }

  return {
    message: message || fallback,
    errors: body?.errors || {},
    status: response?.status,
  }
}

export function firstFieldError(failure: ApiFailure, field: string): string | undefined {
  return failure.errors[field]?.[0]
}
