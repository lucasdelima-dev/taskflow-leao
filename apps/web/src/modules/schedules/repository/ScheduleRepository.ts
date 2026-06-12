import { http } from '@/core/http/HttpClient'
import type { Schedule, ScheduleDetail } from '../domain/Schedule'
import type { CreateScheduleDto, CreateScheduleItemDto, ScheduleDetailDto, ScheduleDto } from '../dto/ScheduleDto'
import { ScheduleMapper } from '../mapper/ScheduleMapper'

export const ScheduleRepository = {
  async list(): Promise<Schedule[]> {
    const { data } = await http.get<ScheduleDto[]>('/schedules')

    return data.map(ScheduleMapper.toDomain)
  },
  async create(input: CreateScheduleDto): Promise<Schedule> {
    const { data } = await http.post<ScheduleDto>('/schedules', input)

    return ScheduleMapper.toDomain(data)
  },
  async get(id: number): Promise<ScheduleDetail> {
    const { data } = await http.get<ScheduleDetailDto>(`/schedules/${id}`)

    return ScheduleMapper.toDetailDomain(data)
  },
  async createItems(scheduleId: number, items: CreateScheduleItemDto[]): Promise<void> {
    await http.post(`/schedules/${scheduleId}/items`, { items })
  },
}
