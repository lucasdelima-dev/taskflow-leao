import { http } from '@/core/http/HttpClient'
import type { Employee } from '../domain/Employee'
import type { CreateEmployeeDto, EmployeeDto, UpdateEmployeeDto } from '../dto/EmployeeDto'
import { EmployeeMapper } from '../mapper/EmployeeMapper'

export const EmployeeRepository = {
  async list(): Promise<Employee[]> {
    const { data } = await http.get<EmployeeDto[]>('/employees')

    return data.map(EmployeeMapper.toDomain)
  },
  async create(input: CreateEmployeeDto): Promise<Employee> {
    const { data } = await http.post<EmployeeDto>('/employees', input)

    return EmployeeMapper.toDomain(data)
  },
  async get(id: number): Promise<Employee> {
    const { data } = await http.get<EmployeeDto>(`/employees/${id}`)

    return EmployeeMapper.toDomain(data)
  },
  async update(id: number, input: UpdateEmployeeDto): Promise<Employee> {
    const { data } = await http.patch<EmployeeDto>(`/employees/${id}`, input)

    return EmployeeMapper.toDomain(data)
  },
  async delete(id: number): Promise<void> {
    await http.delete(`/employees/${id}`)
  },
}
