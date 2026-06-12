export interface ScheduleDto {
  id: number
  schedule_date: string
  status: string
  created_by: number | null
  sent_at: string | null
  created_at: string
}

export interface ScheduleItemDto {
  id: number
  schedule_id: number
  employee_id: number
  employee_name: string
  employee_department: string | null
  task_id: number
  task_title: string
  task_category: string | null
  task_priority: string
  start_time: string | null
  end_time: string | null
  notes: string | null
  status: string
  dispatch_status: string | null
  dispatch_sent_at: string | null
  error_message: string | null
}

export interface ScheduleDetailDto extends ScheduleDto {
  items: ScheduleItemDto[]
}

export interface CreateScheduleDto {
  schedule_date: string
  status: 'draft' | 'sent' | 'cancelled'
}

export interface CreateScheduleItemDto {
  employee_id: number
  task_id: number
  start_time: string
  end_time: string
  notes?: string | null
}
