<template>
  <q-page class="page-wrap">
    <div class="page-head">
      <div>
        <h1>Funcionarios</h1>
        <p>Dashboards > Equipe operacional</p>
      </div>
      <q-btn color="primary" unelevated icon="person_add" label="Novo funcionario" @click="openCreate" />
    </div>

    <q-card flat bordered class="panel-card">
      <q-card-section class="row items-center justify-between">
        <div>
          <div class="panel-title">Equipe operacional</div>
          <div class="text-caption text-grey-7">{{ employees.length }} registros encontrados</div>
        </div>
        <q-btn flat round icon="refresh" :loading="loading" @click="load" />
      </q-card-section>

      <q-table flat :rows="employees" :columns="columns" row-key="id" :loading="loading">
        <template #body-cell-telegramLinked="props">
          <q-td :props="props">
            <q-badge :color="props.row.telegramLinked ? 'green-1' : 'amber-1'" :text-color="props.row.telegramLinked ? 'positive' : 'warning'">
              {{ props.row.telegramLinked ? 'Vinculado' : 'Pendente' }}
            </q-badge>
          </q-td>
        </template>

        <template #body-cell-active="props">
          <q-td :props="props">
            <q-badge :color="props.row.active ? 'green-1' : 'red-1'" :text-color="props.row.active ? 'positive' : 'negative'">
              {{ props.row.active ? 'Ativo' : 'Inativo' }}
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
          <div class="panel-title">{{ editing ? 'Editar funcionario' : 'Novo funcionario' }}</div>
          <div class="text-caption text-grey-7">Dados operacionais e vinculo Telegram</div>
        </q-card-section>

        <q-form @submit="save">
          <q-card-section class="row q-col-gutter-md">
            <div class="col-12 col-md-6">
              <q-input v-model="form.name" label="Nome" outlined :rules="[(value) => Boolean(value) || 'Informe o nome']" />
            </div>
            <div class="col-12 col-md-6">
              <q-input v-model="form.phone" label="Telefone" outlined />
            </div>
            <div class="col-12 col-md-6">
              <q-input v-model="form.role" label="Cargo" outlined />
            </div>
            <div class="col-12 col-md-6">
              <q-input v-model="form.department" label="Setor" outlined />
            </div>
            <div class="col-12 col-md-6">
              <q-input v-model="form.telegram_chat_id" label="Telegram Chat ID" outlined />
            </div>
            <div class="col-12 col-md-6">
              <q-input v-model="form.telegram_link_code" label="Codigo de vinculo" outlined hint="Exemplo: LUC123" />
            </div>
            <div class="col-12">
              <q-toggle v-model="form.active" label="Funcionario ativo" color="primary" />
            </div>
            <div class="col-12">
              <q-banner rounded class="info-banner">
                Para vincular, peca ao funcionario abrir o bot e enviar:
                <strong>/start {{ form.telegram_link_code || 'CODIGO' }}</strong>
              </q-banner>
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
import type { Employee } from '@/modules/employees/domain/Employee'
import type { CreateEmployeeDto } from '@/modules/employees/dto/EmployeeDto'
import { EmployeeService } from '@/modules/employees/service/EmployeeService'

const employees = ref<Employee[]>([])
const loading = ref(false)
const saving = ref(false)
const dialog = ref(false)
const editing = ref<Employee | null>(null)

const form = reactive<CreateEmployeeDto>({
  name: '',
  phone: '',
  role: '',
  department: '',
  telegram_chat_id: '',
  telegram_link_code: '',
  active: true,
})

const columns: QTableColumn<Employee>[] = [
  { name: 'name', label: 'Nome', field: 'name', align: 'left', sortable: true },
  { name: 'department', label: 'Setor', field: (row) => row.department ?? '-', align: 'left', sortable: true },
  { name: 'role', label: 'Cargo', field: (row) => row.role ?? '-', align: 'left' },
  { name: 'telegramLinked', label: 'Telegram', field: 'telegramLinked', align: 'left' },
  { name: 'telegramLinkCode', label: 'Codigo', field: (row) => row.telegramLinkCode ?? '-', align: 'left' },
  { name: 'active', label: 'Status', field: 'active', align: 'left' },
  { name: 'actions', label: 'Acoes', field: 'id', align: 'right' },
]

function fill(employee?: Employee) {
  editing.value = employee ?? null
  form.name = employee?.name ?? ''
  form.phone = employee?.phone ?? ''
  form.role = employee?.role ?? ''
  form.department = employee?.department ?? ''
  form.telegram_chat_id = employee?.telegramChatId ?? ''
  form.telegram_link_code = employee?.telegramLinkCode ?? ''
  form.active = employee?.active ?? true
}

function compact(): CreateEmployeeDto {
  return {
    name: form.name,
    phone: form.phone || null,
    role: form.role || null,
    department: form.department || null,
    telegram_chat_id: form.telegram_chat_id || null,
    telegram_link_code: form.telegram_link_code || null,
    active: form.active,
  }
}

function openCreate() {
  fill()
  dialog.value = true
}

function openEdit(employee: Employee) {
  fill(employee)
  dialog.value = true
}

async function load() {
  loading.value = true
  try {
    employees.value = await EmployeeService.list()
  } finally {
    loading.value = false
  }
}

async function save() {
  saving.value = true
  try {
    if (editing.value) {
      await EmployeeService.update(editing.value.id, compact())
      Notify.create({ type: 'positive', message: 'Funcionario atualizado.' })
    } else {
      await EmployeeService.create(compact())
      Notify.create({ type: 'positive', message: 'Funcionario criado.' })
    }

    dialog.value = false
    await load()
  } finally {
    saving.value = false
  }
}

function remove(employee: Employee) {
  Dialog.create({
    title: 'Desativar funcionario',
    message: `Deseja desativar ${employee.name}? O historico dos cronogramas sera preservado.`,
    cancel: true,
    persistent: true,
  }).onOk(async () => {
    await EmployeeService.delete(employee.id)
    Notify.create({ type: 'positive', message: 'Funcionario desativado.' })
    await load()
  })
}

onMounted(load)
</script>
