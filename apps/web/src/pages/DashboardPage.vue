<template>
  <q-page class="page-wrap">
    <div class="page-head">
      <div>
        <h1>Financeiro Operacional</h1>
        <p>Dashboards › Resumo</p>
      </div>
      <q-btn color="primary" unelevated icon="refresh" label="Atualizar" @click="load" />
    </div>

    <div class="row q-col-gutter-lg">
      <div v-for="card in cards" :key="card.label" class="col-12 col-sm-6 col-lg-3">
        <q-card flat bordered class="metric-card">
          <q-card-section class="row items-center justify-between">
            <div>
              <div class="text-grey-7 text-weight-bold">{{ card.label }}</div>
              <div class="metric-value">{{ card.value }}</div>
              <q-badge :color="card.warn ? 'red-1' : 'green-1'" :text-color="card.warn ? 'negative' : 'positive'">
                {{ card.delta }}
              </q-badge>
            </div>
            <q-avatar :class="card.tint" size="58px">
              <q-icon :name="card.icon" size="28px" />
            </q-avatar>
          </q-card-section>
        </q-card>
      </div>
    </div>

    <div class="row q-col-gutter-lg q-mt-sm">
      <div class="col-12 col-lg-7">
        <q-card flat bordered class="panel-card">
          <q-card-section class="row items-center justify-between">
            <div>
              <div class="panel-title">Volume operacional</div>
              <div class="text-caption text-grey-7">Planejamento e conclusao por periodo</div>
            </div>
            <q-btn-toggle v-model="range" dense unelevated :options="rangeOptions" />
          </q-card-section>
          <q-card-section>
            <svg class="line-chart" viewBox="0 0 720 250">
              <path class="grid-line" d="M30 40H700M30 95H700M30 150H700M30 205H700" />
              <path class="area" d="M35 178 C70 154 72 68 120 92 S155 168 205 102 S255 162 305 130 S355 103 392 158 S456 160 490 148 S525 50 565 82 S592 162 642 112 S680 108 705 96 L705 230 L35 230 Z" />
              <path class="line-main" d="M35 178 C70 154 72 68 120 92 S155 168 205 102 S255 162 305 130 S355 103 392 158 S456 160 490 148 S525 50 565 82 S592 162 642 112 S680 108 705 96" />
              <path class="line-alt" d="M35 208 C80 188 105 190 130 202 S170 216 200 184 S270 172 310 188 S362 206 418 214 S475 196 520 206 S552 124 588 146 S620 210 650 174 S682 142 705 116" />
            </svg>
          </q-card-section>
        </q-card>
      </div>

      <div class="col-12 col-lg-5">
        <q-card flat bordered class="panel-card">
          <q-card-section>
            <div class="panel-title">Funcionarios recentes</div>
          </q-card-section>
          <q-table flat :rows="employees.slice(0, 5)" :columns="employeeColumns" row-key="id" hide-pagination />
        </q-card>
      </div>
    </div>
  </q-page>
</template>

<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import type { QTableColumn } from 'quasar'
import { EmployeeService } from '@/modules/employees/service/EmployeeService'
import type { Employee } from '@/modules/employees/domain/Employee'
import { TaskService } from '@/modules/tasks/service/TaskService'
import type { Task } from '@/modules/tasks/domain/Task'
import { ScheduleService } from '@/modules/schedules/service/ScheduleService'
import type { Schedule } from '@/modules/schedules/domain/Schedule'

const employees = ref<Employee[]>([])
const tasks = ref<Task[]>([])
const schedules = ref<Schedule[]>([])
const range = ref('1Y')
const rangeOptions = ['ALL', '1M', '6M', '1Y'].map((value) => ({ label: value, value }))

const employeeColumns: QTableColumn<Employee>[] = [
  { name: 'name', label: 'Nome', field: 'name', align: 'left' },
  { name: 'department', label: 'Setor', field: (row) => row.department ?? '-', align: 'left' },
  { name: 'telegram', label: 'Telegram', field: (row) => row.telegramLinked ? 'Vinculado' : 'Pendente', align: 'left' },
]

const cards = computed(() => [
  { label: 'Funcionarios ativos', value: employees.value.filter((item) => item.active).length, delta: `${employees.value.filter((item) => item.telegramLinked).length} vinculados`, icon: 'groups', tint: 'tint-cyan' },
  { label: 'Tarefas cadastradas', value: tasks.value.filter((item) => item.active).length, delta: 'ativas', icon: 'fact_check', tint: 'tint-blue' },
  { label: 'Cronogramas', value: schedules.value.length, delta: 'registrados', icon: 'event_note', tint: 'tint-green' },
  { label: 'Canal Telegram', value: employees.value.filter((item) => item.telegramLinked).length, delta: 'prontos', icon: 'send', tint: 'tint-amber', warn: false },
])

async function load() {
  const [employeeRows, taskRows, scheduleRows] = await Promise.all([
    EmployeeService.list(),
    TaskService.list(),
    ScheduleService.list(),
  ])

  employees.value = employeeRows
  tasks.value = taskRows
  schedules.value = scheduleRows
}

onMounted(load)
</script>
