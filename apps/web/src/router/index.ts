import { createRouter, createWebHashHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth-store'

export const router = createRouter({
  history: createWebHashHistory(),
  routes: [
    {
      path: '/login',
      component: () => import('@/pages/LoginPage.vue'),
      meta: { public: true },
    },
    {
      path: '/',
      component: () => import('@/layouts/MainLayout.vue'),
      children: [
        { path: '', name: 'dashboard', component: () => import('@/pages/DashboardPage.vue') },
        { path: 'employees', name: 'employees', component: () => import('@/pages/EmployeesPage.vue') },
        { path: 'tasks', name: 'tasks', component: () => import('@/pages/TasksPage.vue') },
        { path: 'schedules', name: 'schedules', component: () => import('@/pages/SchedulesPage.vue') },
        { path: 'schedules/:id', name: 'schedule-detail', component: () => import('@/pages/ScheduleDetailPage.vue') },
      ],
    },
  ],
})

router.beforeEach(async (to) => {
  const auth = useAuthStore()

  if (auth.isAuthenticated && !auth.user) {
    await auth.loadMe().catch(() => auth.logout())
  }

  if (!to.meta.public && !auth.isAuthenticated) {
    return '/login'
  }

  if (to.path === '/login' && auth.isAuthenticated) {
    return '/'
  }

  return true
})
