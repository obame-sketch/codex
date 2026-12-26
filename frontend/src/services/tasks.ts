import type { PaginatedResponse } from '../types/api'
import type { Task, TaskPayload, TaskPriority, TaskStatus } from '../types/task'
import { api } from './api'

export interface TaskFilters {
  page?: number
  per_page?: number
  search?: string
  status?: TaskStatus | ''
  priority?: TaskPriority | ''
  sort_by?: 'title' | 'due_date' | 'priority' | 'status' | 'created_at' | 'updated_at'
  sort_direction?: 'asc' | 'desc'
}

export async function getTasks(filters: TaskFilters = {}, admin = false): Promise<PaginatedResponse<Task>> {
  const response = await api.get<PaginatedResponse<Task>>(admin ? '/admin/tasks' : '/tasks', {
    params: filters,
  })
  return response.data
}

export async function createTask(payload: TaskPayload): Promise<Task> {
  const response = await api.post<{ data: Task }>('/tasks', payload)
  return response.data.data
}

export async function updateTask(id: number, payload: TaskPayload): Promise<Task> {
  const response = await api.put<{ data: Task }>(`/tasks/${id}`, payload)
  return response.data.data
}

export async function deleteTask(id: number): Promise<void> {
  await api.delete(`/tasks/${id}`)
}
