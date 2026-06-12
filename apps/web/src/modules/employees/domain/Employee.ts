export interface Employee {
  id: number
  name: string
  telegramChatId: string | null
  telegramLinkCode: string | null
  phone: string | null
  role: string | null
  department: string | null
  active: boolean
  telegramLinked: boolean
}
