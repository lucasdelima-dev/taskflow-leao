<template>
  <q-layout view="lHh Lpr lFf" class="taskflow-shell">
    <q-drawer show-if-above :width="250" class="taskflow-drawer">
      <div class="brand-row">
        <q-icon name="route" size="28px" />
        <strong>TaskFlow</strong>
      </div>

      <q-list padding>
        <q-item-label header>Geral</q-item-label>
        <q-item v-for="item in menu" :key="item.to" clickable :to="item.to" active-class="active-menu">
          <q-item-section avatar><q-icon :name="item.icon" /></q-item-section>
          <q-item-section>{{ item.label }}</q-item-section>
        </q-item>
      </q-list>
    </q-drawer>

    <q-header class="topbar bg-white text-dark">
      <q-toolbar>
        <q-input v-model="search" dense outlined rounded debounce="300" placeholder="Buscar..." class="search-input">
          <template #prepend><q-icon name="search" /></template>
        </q-input>

        <q-space />

        <q-btn flat round dense icon="dark_mode" />
        <q-btn flat round dense icon="apps" />
        <q-btn flat round dense icon="notifications" />
        <q-btn flat round dense icon="settings" />
        <q-btn flat round dense icon="logout" @click="logout" />
        <q-avatar size="34px" class="q-ml-sm user-avatar" />
      </q-toolbar>
    </q-header>

    <q-page-container>
      <router-view />
    </q-page-container>
  </q-layout>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth-store'

const router = useRouter()
const auth = useAuthStore()
const search = ref('')

const menu = [
  { to: '/', icon: 'dashboard', label: 'Dashboard' },
  { to: '/employees', icon: 'groups', label: 'Funcionarios' },
  { to: '/tasks', icon: 'fact_check', label: 'Tarefas' },
  { to: '/schedules', icon: 'event_note', label: 'Cronogramas' },
]

function logout() {
  auth.logout()
  router.push('/login')
}
</script>
