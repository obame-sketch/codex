export type TaskStatus = 'en attente' | 'en cours' | 'terminée'
export type TaskPriority = 'faible' | 'moyenne' | 'élevée'

export interface Task {
  id: number
  user_id: number
  title: string
  description: string | null
  due_date: string | null
  priority: TaskPriority
  status: TaskStatus
  created_at: string | null
  updated_at: string | null
  user?: {
    id: number
    name: string
    email: string
    role: 'user' | 'admin'
  } | null
}

export interface TaskPayload {
  title: string
  description: string | null
  due_date: string | null
  priority: TaskPriority
  status: TaskStatus
}
