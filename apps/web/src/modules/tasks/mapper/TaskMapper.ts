import type { Task } from '../domain/Task'
import type { TaskDto } from '../dto/TaskDto'

export const TaskMapper = {
  toDomain(dto: TaskDto): Task {
    return {
      id: dto.id,
      title: dto.title,
      description: dto.description,
      category: dto.category,
      priority: dto.priority,
      estimatedMinutes: dto.estimated_minutes,
      active: dto.active,
    }
  },
}
