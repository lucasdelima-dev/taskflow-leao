import type { CreateScheduleDto, CreateScheduleItemDto } from '../dto/ScheduleDto'
import { ScheduleRepository } from '../repository/ScheduleRepository'

export const ScheduleService = {
  list: () => ScheduleRepository.list(),
  get: (id: number) => ScheduleRepository.get(id),
  create: (input: CreateScheduleDto) => ScheduleRepository.create(input),
  createItems: (scheduleId: number, items: CreateScheduleItemDto[]) => ScheduleRepository.createItems(scheduleId, items),
}
