export interface Task {
  id: number
  title: string
  description: string | null
  category: string | null
  priority: string
  estimatedMinutes: number | null
  active: boolean
}
