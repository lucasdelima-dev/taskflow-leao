export interface TaskDto {
  id: number
  title: string
  description: string | null
  category: string | null
  priority: string
  estimated_minutes: number | null
  active: boolean
}

export interface CreateTaskDto {
  title: string
  description?: string | null
  category?: string | null
  priority: string
  estimated_minutes?: number | null
  active: boolean
}

export type UpdateTaskDto = CreateTaskDto
