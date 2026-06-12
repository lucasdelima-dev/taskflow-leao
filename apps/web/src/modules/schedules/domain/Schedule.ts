export interface Schedule {
  id: number
  scheduleDate: string
  status: string
  sentAt: string | null
  createdAt: string
}

export interface ScheduleItem {
  id: number
  scheduleId: number
  employeeId: number
  employeeName: string
  employeeDepartment: string | null
  taskId: number
  taskTitle: string
  taskCategory: string | null
  taskPriority: string
  startTime: string | null
  endTime: string | null
  notes: string | null
  status: string
  dispatchStatus: string | null
  dispatchSentAt: string | null
  errorMessage: string | null
}

export interface ScheduleDetail extends Schedule {
  items: ScheduleItem[]
}
