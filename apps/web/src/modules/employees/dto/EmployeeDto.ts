export interface EmployeeDto {
  id: number
  name: string
  telegram_chat_id: string | null
  telegram_link_code: string | null
  phone: string | null
  role: string | null
  department: string | null
  active: boolean
}

export interface CreateEmployeeDto {
  name: string
  telegram_chat_id?: string | null
  telegram_link_code?: string | null
  phone?: string | null
  role?: string | null
  department?: string | null
  active: boolean
}

export type UpdateEmployeeDto = CreateEmployeeDto
