import type { Schedule, ScheduleDetail, ScheduleItem } from '../domain/Schedule'
import type { ScheduleDetailDto, ScheduleDto, ScheduleItemDto } from '../dto/ScheduleDto'

export const ScheduleMapper = {
  toDomain(dto: ScheduleDto): Schedule {
    return {
      id: dto.id,
      scheduleDate: dto.schedule_date,
      status: dto.status,
      sentAt: dto.sent_at,
      createdAt: dto.created_at,
    }
  },
  toItemDomain(dto: ScheduleItemDto): ScheduleItem {
    return {
      id: dto.id,
      scheduleId: dto.schedule_id,
      employeeId: dto.employee_id,
      employeeName: dto.employee_name,
      employeeDepartment: dto.employee_department,
      taskId: dto.task_id,
      taskTitle: dto.task_title,
      taskCategory: dto.task_category,
      taskPriority: dto.task_priority,
      startTime: dto.start_time,
      endTime: dto.end_time,
      notes: dto.notes,
      status: dto.status,
      dispatchStatus: dto.dispatch_status,
      dispatchSentAt: dto.dispatch_sent_at,
      errorMessage: dto.error_message,
    }
  },
  toDetailDomain(dto: ScheduleDetailDto): ScheduleDetail {
    return {
      ...this.toDomain(dto),
      items: dto.items.map(this.toItemDomain),
    }
  },
}
