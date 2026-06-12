<template>
  <q-page class="page-wrap">
    <div class="page-head">
      <div>
        <h1>Cronograma #{{ schedule?.id ?? route.params.id }}</h1>
        <p>Detalhe > {{ schedule?.scheduleDate ?? 'Carregando' }}</p>
      </div>
      <div class="q-gutter-sm">
        <q-btn flat icon="arrow_back" label="Voltar" @click="router.push('/schedules')" />
        <q-btn color="primary" unelevated icon="playlist_add" label="Adicionar item" @click="openItemDialog" />
      </div>
    </div>

    <div class="row q-col-gutter-lg">
      <div class="col-12 col-lg-8">
        <q-card flat bordered class="panel-card">
          <q-card-section class="row items-center justify-between">
            <div>
              <div class="panel-title">Itens do cronograma</div>
              <div class="text-caption text-grey-7">{{ schedule?.items.length ?? 0 }} tarefas planejadas</div>
            </div>
            <q-btn flat round icon="refresh" :loading="loading" @click="load" />
          </q-card-section>

          <q-table flat :rows="schedule?.items ?? []" :columns="itemColumns" row-key="id" :loading="loading">
            <template #body-cell-status="props">
              <q-td :props="props">
                <q-badge :color="itemStatusColor(props.row.status)" text-color="dark">{{ props.row.status }}</q-badge>
              </q-td>
            </template>

            <template #body-cell-dispatchStatus="props">
              <q-td :props="props">
                <q-badge :color="dispatchColor(props.row.dispatchStatus)" text-color="dark">
                  {{ props.row.dispatchStatus ?? 'sem envio' }}
                </q-badge>
              </q-td>
            </template>
          </q-table>
        </q-card>
      </div>

      <div class="col-12 col-lg-4">
        <q-card flat bordered class="panel-card status-card">
          <q-card-section>
            <div class="panel-title">Resumo</div>
            <div class="text-caption text-grey-7">Visao operacional do dia</div>
          </q-card-section>
          <q-list separator>
            <q-item>
              <q-item-section>Data</q-item-section>
              <q-item-section side>{{ schedule?.scheduleDate ?? '-' }}</q-item-section>
            </q-item>
            <q-item>
              <q-item-section>Status</q-item-section>
              <q-item-section side>{{ schedule?.status ?? '-' }}</q-item-section>
            </q-item>
            <q-item>
              <q-item-section>Itens</q-item-section>
              <q-item-section side>{{ schedule?.items.length ?? 0 }}</q-item-section>
            </q-item>
            <q-item>
              <q-item-section>Mensagens pendentes</q-item-section>
              <q-item-section side>{{ pendingDispatches }}</q-item-section>
            </q-item>
          </q-list>
        </q-card>
      </div>
    </div>

    <q-dialog v-model="dialog">
      <q-card class="dialog-card wide-dialog">
        <q-card-section>
          <div class="panel-title">Adicionar tarefa ao cronograma</div>
          <div class="text-caption text-grey-7">Cada item cria uma mensagem pendente para o worker enviar</div>
        </q-card-section>

        <q-form @submit="addItem">
          <q-card-section class="row q-col-gutter-md">
            <div class="col-12 col-md-6">
              <q-select
                v-model="form.employee_id"
                label="Funcionario"
                outlined
                emit-value
                map-options
                :options="employeeOptions"
                :rules="[(value) => Boolean(value) || 'Escolha um funcionario']"
              />
            </div>
            <div class="col-12 col-md-6">
              <q-select
                v-model="form.task_id"
                label="Tarefa"
                outlined
                emit-value
                map-options
                :options="taskOptions"
                :rules="[(value) => Boolean(value) || 'Escolha uma tarefa']"
              />
            </div>
            <div class="col-12 col-md-3">
              <q-input v-model="form.start_time" label="Inicio" outlined type="time" />
            </div>
            <div class="col-12 col-md-3">
              <q-input v-model="form.end_time" label="Fim" outlined type="time" />
            </div>
            <div class="col-12 col-md-6">
              <q-input v-model="form.notes" label="Observacao" outlined />
            </div>
          </q-card-section>

          <q-card-actions align="right">
            <q-btn flat label="Cancelar" v-close-popup />
            <q-btn color="primary" unelevated type="submit" label="Adicionar" :loading="saving" />
          </q-card-actions>
        </q-form>
      </q-card>
    </q-dialog>
  </q-page>
</template>

<script setup lang="ts">
import { computed, onMounted, reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import type { QTableColumn } from 'quasar'
import { Notify } from 'quasar'
import type { Employee } from '@/modules/employees/domain/Employee'
import { EmployeeService } from '@/modules/employees/service/EmployeeService'
import type { ScheduleDetail, ScheduleItem } from '@/modules/schedules/domain/Schedule'
import { ScheduleService } from '@/modules/schedules/service/ScheduleService'
import type { Task } from '@/modules/tasks/domain/Task'
import { TaskService } from '@/modules/tasks/service/TaskService'

const route = useRoute()
const router = useRouter()
const schedule = ref<ScheduleDetail | null>(null)
const employees = ref<Employee[]>([])
const tasks = ref<Task[]>([])
const loading = ref(false)
const saving = ref(false)
const dialog = ref(false)

const form = reactive({
  employee_id: null as number | null,
  task_id: null as number | null,
  start_time: '',
  end_time: '',
  notes: '',
})

const itemColumns: QTableColumn<ScheduleItem>[] = [
  { name: 'time', label: 'Horario', field: (row) => `${row.startTime ?? '-'} - ${row.endTime ?? '-'}`, align: 'left' },
  { name: 'employeeName', label: 'Funcionario', field: 'employeeName', align: 'left', sortable: true },
  { name: 'taskTitle', label: 'Tarefa', field: 'taskTitle', align: 'left', sortable: true },
  { name: 'notes', label: 'Obs.', field: (row) => row.notes ?? '-', align: 'left' },
  { name: 'status', label: 'Status', field: 'status', align: 'left' },
  { name: 'dispatchStatus', label: 'Envio', field: 'dispatchStatus', align: 'left' },
]

const linkedEmployees = computed(() => employees.value.filter((employee) => employee.active && employee.telegramLinked))
const employeeOptions = computed(() => linkedEmployees.value.map((employee) => ({ label: employee.name, value: employee.id })))
const taskOptions = computed(() => tasks.value.filter((task) => task.active).map((task) => ({ label: task.title, value: task.id })))
const pendingDispatches = computed(() => schedule.value?.items.filter((item) => item.dispatchStatus === 'pending').length ?? 0)

function scheduleId(): number {
  return Number(route.params.id)
}

function resetForm() {
  form.employee_id = null
  form.task_id = null
  form.start_time = ''
  form.end_time = ''
  form.notes = ''
}

function openItemDialog() {
  resetForm()
  dialog.value = true
}

function itemStatusColor(status: string): string {
  if (status === 'completed') {
    return 'green-1'
  }

  if (status === 'problem') {
    return 'red-1'
  }

  return 'blue-1'
}

function dispatchColor(status: string | null): string {
  if (status === 'sent') {
    return 'green-1'
  }

  if (status === 'failed') {
    return 'red-1'
  }

  return 'amber-1'
}

async function load() {
  loading.value = true
  try {
    const [scheduleRow, employeeRows, taskRows] = await Promise.all([
      ScheduleService.get(scheduleId()),
      EmployeeService.list(),
      TaskService.list(),
    ])

    schedule.value = scheduleRow
    employees.value = employeeRows
    tasks.value = taskRows
  } finally {
    loading.value = false
  }
}

async function addItem() {
  if (!form.employee_id || !form.task_id) {
    return
  }

  saving.value = true
  try {
    await ScheduleService.createItems(scheduleId(), [
      {
        employee_id: form.employee_id,
        task_id: form.task_id,
        start_time: form.start_time || '08:00',
        end_time: form.end_time || '09:00',
        notes: form.notes || null,
      },
    ])

    Notify.create({ type: 'positive', message: 'Item adicionado e mensagem enfileirada.' })
    dialog.value = false
    await load()
  } finally {
    saving.value = false
  }
}

onMounted(load)
</script>
