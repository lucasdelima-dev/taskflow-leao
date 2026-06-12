import { http } from '@/core/http/HttpClient'
import type { Task } from '../domain/Task'
import type { CreateTaskDto, TaskDto, UpdateTaskDto } from '../dto/TaskDto'
import { TaskMapper } from '../mapper/TaskMapper'

export const TaskRepository = {
  async list(): Promise<Task[]> {
    const { data } = await http.get<TaskDto[]>('/tasks')

    return data.map(TaskMapper.toDomain)
  },
  async create(input: CreateTaskDto): Promise<Task> {
    const { data } = await http.post<TaskDto>('/tasks', input)

    return TaskMapper.toDomain(data)
  },
  async get(id: number): Promise<Task> {
    const { data } = await http.get<TaskDto>(`/tasks/${id}`)

    return TaskMapper.toDomain(data)
  },
  async update(id: number, input: UpdateTaskDto): Promise<Task> {
    const { data } = await http.patch<TaskDto>(`/tasks/${id}`, input)

    return TaskMapper.toDomain(data)
  },
  async delete(id: number): Promise<void> {
    await http.delete(`/tasks/${id}`)
  },
}
