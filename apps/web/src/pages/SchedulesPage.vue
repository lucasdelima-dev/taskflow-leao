<template>
  <q-page class="page-wrap">
    <div class="page-head">
      <div>
        <h1>Cronogramas</h1>
        <p>Dashboards > Planejamento diario</p>
      </div>
      <q-btn color="primary" unelevated icon="event_available" label="Criar cronograma" @click="dialog = true" />
    </div>

    <div class="row q-col-gutter-lg">
      <div class="col-12 col-lg-8">
        <q-card flat bordered class="panel-card">
          <q-card-section class="row items-center justify-between">
            <div>
              <div class="panel-title">Planejamento diario</div>
              <div class="text-caption text-grey-7">{{ schedules.length }} cronogramas registrados</div>
            </div>
            <q-btn flat round icon="refresh" :loading="loading" @click="load" />
          </q-card-section>

          <q-table flat :rows="schedules" :columns="scheduleColumns" row-key="id" :loading="loading">
            <template #body-cell-status="props">
              <q-td :props="props">
                <q-badge :color="props.row.status === 'sent' ? 'green-1' : 'blue-1'" text-color="dark">
                  {{ statusLabel(props.row.status) }}
                </q-badge>
              </q-td>
            </template>

            <template #body-cell-actions="props">
              <q-td :props="props">
                <q-btn flat dense color="primary" icon="open_in_new" label="Detalhar" @click="goDetail(props.row.id)" />
              </q-td>
            </template>
          </q-table>
        </q-card>
      </div>

      <div class="col-12 col-lg-4">
        <q-card flat bordered class="panel-card status-card">
          <q-card-section>
            <div class="panel-title">Pronto para envio</div>
            <div class="text-caption text-grey-7">Funcionarios com Telegram vinculado</div>
          </q-card-section>

          <q-list separator>
            <q-item v-for="employee in linkedEmployees" :key="employee.id">
              <q-item-section avatar>
                <q-avatar color="green-1" text-color="positive" icon="send" />
              </q-item-section>
              <q-item-section>
                <q-item-label>{{ employee.name }}</q-item-label>
                <q-item-label caption>{{ employee.department || 'Sem setor' }} · {{ employee.telegramChatId }}</q-item-label>
              </q-item-section>
            </q-item>
          </q-list>

          <q-card-section v-if="linkedEmployees.length === 0" class="text-grey-7">
            Nenhum funcionario vinculado ao Telegram ainda.
          </q-card-section>
        </q-card>
      </div>
    </div>

    <q-dialog v-model="dialog">
      <q-card class="dialog-card">
        <q-card-section>
          <div class="panel-title">Novo cronograma</div>
          <div class="text-caption text-grey-7">Crie o cronograma e adicione varios itens na tela de detalhe</div>
        </q-card-section>

        <q-form @submit="create">
          <q-card-section>
            <q-input v-model="form.schedule_date" label="Data" outlined type="date" :rules="[(value) => Boolean(value) || 'Informe a data']" />
          </q-card-section>

          <q-card-actions align="right">
            <q-btn flat label="Cancelar" v-close-popup />
            <q-btn color="primary" unelevated type="submit" label="Criar" :loading="saving" />
          </q-card-actions>
        </q-form>
      </q-card>
    </q-dialog>
  </q-page>
</template>

<script setup lang="ts">
import { computed, onMounted, reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import type { QTableColumn } from 'quasar'
import { Notify } from 'quasar'
import type { Employee } from '@/modules/employees/domain/Employee'
import { EmployeeService } from '@/modules/employees/service/EmployeeService'
import type { Schedule } from '@/modules/schedules/domain/Schedule'
import { ScheduleService } from '@/modules/schedules/service/ScheduleService'

const router = useRouter()
const schedules = ref<Schedule[]>([])
const employees = ref<Employee[]>([])
const loading = ref(false)
const saving = ref(false)
const dialog = ref(false)

const form = reactive({
  schedule_date: todayIso(),
})

const scheduleColumns: QTableColumn<Schedule>[] = [
  { name: 'id', label: 'ID', field: (row) => `#${row.id}`, align: 'left', sortable: true },
  { name: 'scheduleDate', label: 'Data', field: 'scheduleDate', align: 'left', sortable: true },
  { name: 'status', label: 'Status', field: 'status', align: 'left' },
  { name: 'sentAt', label: 'Enviado em', field: (row) => row.sentAt ?? '-', align: 'left' },
  { name: 'createdAt', label: 'Criado em', field: 'createdAt', align: 'left' },
  { name: 'actions', label: 'Acoes', field: 'id', align: 'right' },
]

const linkedEmployees = computed(() => employees.value.filter((employee) => employee.telegramLinked && employee.active))

function todayIso(): string {
  return new Date().toISOString().slice(0, 10)
}

function statusLabel(status: string): string {
  const labels: Record<string, string> = {
    draft: 'Rascunho',
    sent: 'Enviado',
    cancelled: 'Cancelado',
  }

  return labels[status] ?? status
}

async function load() {
  loading.value = true
  try {
    const [scheduleRows, employeeRows] = await Promise.all([
      ScheduleService.list(),
      EmployeeService.list(),
    ])

    schedules.value = scheduleRows
    employees.value = employeeRows
  } finally {
    loading.value = false
  }
}

async function create() {
  saving.value = true
  try {
    const created = await ScheduleService.create({
      schedule_date: form.schedule_date,
      status: 'draft',
    })

    Notify.create({ type: 'positive', message: 'Cronograma criado. Agora adicione os itens.' })
    dialog.value = false
    await router.push(`/schedules/${created.id}`)
  } finally {
    saving.value = false
  }
}

function goDetail(id: number) {
  router.push(`/schedules/${id}`)
}

onMounted(load)
</script>
