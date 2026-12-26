import type { ApiEnvelope } from '../types/api'
import type { Task } from '../types/task'
import { api } from './api'

export interface DashboardData {
  stats: {
    total: number
    pending: number
    in_progress: number
    completed: number
    overdue: number
  }
  recent_tasks: Task[]
}

export async function getDashboard(): Promise<DashboardData> {
  const response = await api.get<ApiEnvelope<DashboardData>>('/dashboard')
  return response.data.data
}
