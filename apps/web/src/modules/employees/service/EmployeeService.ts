import { EmployeeRepository } from '../repository/EmployeeRepository'
import type { CreateEmployeeDto, UpdateEmployeeDto } from '../dto/EmployeeDto'

export const EmployeeService = {
  list: () => EmployeeRepository.list(),
  get: (id: number) => EmployeeRepository.get(id),
  create: (input: CreateEmployeeDto) => EmployeeRepository.create(input),
  update: (id: number, input: UpdateEmployeeDto) => EmployeeRepository.update(id, input),
  delete: (id: number) => EmployeeRepository.delete(id),
}
