import type { Employee } from '../domain/Employee'
import type { EmployeeDto } from '../dto/EmployeeDto'

export const EmployeeMapper = {
  toDomain(dto: EmployeeDto): Employee {
    return {
      id: dto.id,
      name: dto.name,
      telegramChatId: dto.telegram_chat_id,
      telegramLinkCode: dto.telegram_link_code,
      phone: dto.phone,
      role: dto.role,
      department: dto.department,
      active: dto.active,
      telegramLinked: Boolean(dto.telegram_chat_id),
    }
  },
}
