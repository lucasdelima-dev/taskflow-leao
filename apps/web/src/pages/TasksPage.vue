<template>
  <q-page class="page-wrap">
    <div class="page-head">
      <div>
        <h1>Tarefas</h1>
        <p>Dashboards > Catalogo operacional</p>
      </div>
      <q-btn color="primary" unelevated icon="add_task" label="Nova tarefa" @click="openCreate" />
    </div>

    <q-card flat bordered class="panel-card">
      <q-card-section class="row items-center justify-between">
        <div>
          <div class="panel-title">Catalogo de tarefas</div>
          <div class="text-caption text-grey-7">{{ tasks.length }} tarefas cadastradas</div>
        </div>
        <q-btn flat round icon="refresh" :loading="loading" @click="load" />
      </q-card-section>

      <q-table flat :rows="tasks" :columns="columns" row-key="id" :loading="loading">
        <template #body-cell-priority="props">
          <q-td :props="props">
            <q-badge :color="priorityColor(props.row.priority)" text-color="dark">{{ priorityLabel(props.row.priority) }}</q-badge>
          </q-td>
        </template>

        <template #body-cell-active="props">
          <q-td :props="props">
            <q-badge :color="props.row.active ? 'green-1' : 'red-1'" :text-color="props.row.active ? 'positive' : 'negative'">
              {{ props.row.active ? 'Ativa' : 'Inativa' }}
            </q-badge>
          </q-td>
        </template>

        <template #body-cell-actions="props">
          <q-td :props="props" class="q-gutter-xs">
            <q-btn flat round dense icon="edit" color="primary" @click="openEdit(props.row)" />
            <q-btn flat round dense icon="delete" color="negative" @click="remove(props.row)" />
          </q-td>
        </template>
      </q-table>
    </q-card>

    <q-dialog v-model="dialog">
      <q-card class="dialog-card">
        <q-card-section>
          <div class="panel-title">{{ editing ? 'Editar tarefa' : 'Nova tarefa' }}</div>
          <div class="text-caption text-grey-7">Modelo reutilizavel no cronograma diario</div>
        </q-card-section>

        <q-form @submit="save">
          <q-card-section class="row q-col-gutter-md">
            <div class="col-12">
              <q-input v-model="form.title" label="Titulo" outlined :rules="[(value) => Boolean(value) || 'Informe o titulo']" />
            </div>
            <div class="col-12">
              <q-input v-model="form.description" label="Descricao" outlined type="textarea" autogrow />
            </div>
            <div class="col-12 col-md-4">
              <q-input v-model="form.category" label="Categoria" outlined />
            </div>
            <div class="col-12 col-md-4">
              <q-input v-model.number="form.estimated_minutes" label="Duracao estimada" outlined type="number" min="1" suffix="min" />
            </div>
            <div class="col-12 col-md-4">
              <q-select v-model="form.priority" label="Prioridade" outlined emit-value map-options :options="priorityOptions" />
            </div>
            <div class="col-12">
              <q-toggle v-model="form.active" label="Tarefa ativa" color="primary" />
            </div>
          </q-card-section>

          <q-card-actions align="right">
            <q-btn flat label="Cancelar" v-close-popup />
            <q-btn color="primary" unelevated type="submit" label="Salvar" :loading="saving" />
          </q-card-actions>
        </q-form>
      </q-card>
    </q-dialog>
  </q-page>
</template>

<script setup lang="ts">
import { Dialog, Notify } from 'quasar'
import type { QTableColumn } from 'quasar'
import { onMounted, reactive, ref } from 'vue'
import type { Task } from '@/modules/tasks/domain/Task'
import type { CreateTaskDto } from '@/modules/tasks/dto/TaskDto'
import { TaskService } from '@/modules/tasks/service/TaskService'

const tasks = ref<Task[]>([])
const loading = ref(false)
const saving = ref(false)
const dialog = ref(false)
const editing = ref<Task | null>(null)

const priorityOptions = [
  { label: 'Baixa', value: 'low' },
  { label: 'Normal', value: 'normal' },
  { label: 'Alta', value: 'high' },
]

const form = reactive<CreateTaskDto>({
  title: '',
  description: '',
  category: '',
  priority: 'normal',
  estimated_minutes: null,
  active: true,
})

const columns: QTableColumn<Task>[] = [
  { name: 'title', label: 'Titulo', field: 'title', align: 'left', sortable: true },
  { name: 'category', label: 'Categoria', field: (row) => row.category ?? '-', align: 'left' },
  { name: 'estimatedMinutes', label: 'Duracao', field: (row) => row.estimatedMinutes ? `${row.estimatedMinutes} min` : '-', align: 'left' },
  { name: 'priority', label: 'Prioridade', field: 'priority', align: 'left' },
  { name: 'active', label: 'Status', field: 'active', align: 'left' },
  { name: 'actions', label: 'Acoes', field: 'id', align: 'right' },
]

function priorityLabel(priority: string): string {
  return priorityOptions.find((item) => item.value === priority)?.label ?? priority
}

function priorityColor(priority: string): string {
  if (priority === 'high') {
    return 'red-1'
  }

  if (priority === 'low') {
    return 'blue-1'
  }

  return 'green-1'
}

function fill(task?: Task) {
  editing.value = task ?? null
  form.title = task?.title ?? ''
  form.description = task?.description ?? ''
  form.category = task?.category ?? ''
  form.priority = task?.priority ?? 'normal'
  form.estimated_minutes = task?.estimatedMinutes ?? null
  form.active = task?.active ?? true
}

function compact(): CreateTaskDto {
  return {
    title: form.title,
    description: form.description || null,
    category: form.category || null,
    priority: form.priority,
    estimated_minutes: form.estimated_minutes || null,
    active: form.active,
  }
}

function openCreate() {
  fill()
  dialog.value = true
}

function openEdit(task: Task) {
  fill(task)
  dialog.value = true
}

async function load() {
  loading.value = true
  try {
    tasks.value = await TaskService.list()
  } finally {
    loading.value = false
  }
}

async function save() {
  saving.value = true
  try {
    if (editing.value) {
      await TaskService.update(editing.value.id, compact())
      Notify.create({ type: 'positive', message: 'Tarefa atualizada.' })
    } else {
      await TaskService.create(compact())
      Notify.create({ type: 'positive', message: 'Tarefa criada.' })
    }

    dialog.value = false
    await load()
  } finally {
    saving.value = false
  }
}

function remove(task: Task) {
  Dialog.create({
    title: 'Desativar tarefa',
    message: `Deseja desativar "${task.title}"? Cronogramas antigos continuarao preservados.`,
    cancel: true,
    persistent: true,
  }).onOk(async () => {
    await TaskService.delete(task.id)
    Notify.create({ type: 'positive', message: 'Tarefa desativada.' })
    await load()
  })
}

onMounted(load)
</script>
