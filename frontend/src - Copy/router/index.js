import { createRouter, createWebHistory } from 'vue-router'
import Login from '@/pages/Login.vue'
import Register from '@/pages/Register.vue'
import Dashboard from '@/pages/Dashboard.vue'
import { useAuthStore } from '@/stores/auth.js'

const routes = [
  { path: '/', redirect: '/login' },
  { path: '/login', component: Login, meta: { layout: 'login' } },
  { path: '/register', component: Register, meta: { layout: 'login' } },
  {
    path: '/dashboard',
    component: Dashboard,
    meta: { layout: 'dashboard', requiresAuth: true },
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.beforeEach((to, from, next) => {
  const auth = useAuthStore()

  if (!auth.isAuthenticated) {
    auth.load()
  }

  if (to.meta.requiresAuth && !auth.isAuthenticated) {
    next('/login')
  } else {
    next()
  }
})

export default router
