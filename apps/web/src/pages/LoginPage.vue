<template>
  <div class="login-page">
    <q-card class="login-card">
      <q-card-section>
        <div class="brand-login">
          <q-icon name="route" size="34px" />
          <div>
            <div class="text-h6 text-weight-bold">TaskFlow Operacional</div>
            <div class="text-caption text-grey-7">Acesso do gestor</div>
          </div>
        </div>
      </q-card-section>

      <q-form @submit="submit">
        <q-card-section class="q-gutter-md">
          <q-input v-model="email" label="E-mail" type="email" outlined autocomplete="email" />
          <q-input v-model="password" label="Senha" type="password" outlined autocomplete="current-password" />
        </q-card-section>

        <q-card-section>
          <q-btn :loading="loading" label="Entrar" type="submit" color="primary" unelevated class="full-width" />
        </q-card-section>
      </q-form>
    </q-card>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth-store'

const router = useRouter()
const auth = useAuthStore()

const email = ref('admin@taskflow.local')
const password = ref('admin12345')
const loading = ref(false)

async function submit() {
  loading.value = true
  try {
    await auth.login(email.value, password.value)
    router.push('/')
  } finally {
    loading.value = false
  }
}
</script>
