export type UserRole = 'user' | 'admin'

export interface User {
  id: number
  name: string
  email: string
  role: UserRole
  created_at: string | null
  updated_at: string | null
}

export interface AuthSession {
  token: string
  user: User
}
