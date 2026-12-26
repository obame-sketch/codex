import type { ApiEnvelope } from '../types/api'
import type { AuthSession, User } from '../types/user'
import { api } from './api'

export interface Credentials {
  email: string
  password: string
}

export interface Registration extends Credentials {
  name: string
  password_confirmation: string
}

export interface ProfileUpdate {
  name: string
  email: string
}

export async function login(payload: Credentials): Promise<AuthSession> {
  const response = await api.post<ApiEnvelope<AuthSession>>('/auth/login', payload)
  return response.data.data
}

export async function register(payload: Registration): Promise<AuthSession> {
  const response = await api.post<ApiEnvelope<AuthSession>>('/auth/register', payload)
  return response.data.data
}

export async function logout(): Promise<void> {
  await api.post('/auth/logout')
}

export async function getProfile(): Promise<User> {
  const response = await api.get<ApiEnvelope<User>>('/profile')
  return response.data.data
}

export async function updateProfile(payload: ProfileUpdate): Promise<User> {
  const response = await api.patch<ApiEnvelope<User>>('/profile', payload)
  return response.data.data
}
