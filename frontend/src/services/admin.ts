import type { PaginatedResponse } from '../types/api'
import type { Task } from '../types/task'
import type { User, UserRole } from '../types/user'
import { api } from './api'

export async function getUsers(params: {
  page: number
  per_page: number
  search?: string
  role?: UserRole | ''
}): Promise<PaginatedResponse<User>> {
  const response = await api.get<PaginatedResponse<User>>('/admin/users', { params })
  return response.data
}

export async function setUserRole(id: number, role: UserRole): Promise<User> {
  const response = await api.patch<{ data: User }>(`/admin/users/${id}/role`, { role })
  return response.data.data
}

export async function getAdminTasks(params: {
  page: number
  per_page: number
  search?: string
  status?: string
  priority?: string
}): Promise<PaginatedResponse<Task>> {
  const response = await api.get<PaginatedResponse<Task>>('/admin/tasks', { params })
  return response.data
}
