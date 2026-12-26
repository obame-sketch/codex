export interface ApiEnvelope<T> {
  data: T
}

export interface PaginationLinks {
  first: string | null
  last: string | null
  prev: string | null
  next: string | null
}

export interface PaginationMeta {
  current_page: number
  from: number | null
  last_page: number
  per_page: number
  to: number | null
  total: number
}

export interface PaginatedResponse<T> extends ApiEnvelope<T[]> {
  links: PaginationLinks
  meta: PaginationMeta
}
