import type { CreateTaskDto, UpdateTaskDto } from '../dto/TaskDto'
import { TaskRepository } from '../repository/TaskRepository'

export const TaskService = {
  list: () => TaskRepository.list(),
  get: (id: number) => TaskRepository.get(id),
  create: (input: CreateTaskDto) => TaskRepository.create(input),
  update: (id: number, input: UpdateTaskDto) => TaskRepository.update(id, input),
  delete: (id: number) => TaskRepository.delete(id),
}
