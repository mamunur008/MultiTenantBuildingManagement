import BillForm from '@/pages/bills/BillForm.vue'
import Bills from '@/pages/bills/BillsList.vue'
import Dashboard from '@/pages/Dashboard.vue'
import FlatForm from '@/pages/flats/FlatForm.vue'
import Flats from '@/pages/flats/FlatsList.vue'
import Login from '@/pages/Login.vue'
import Profile from '@/pages/Profile.vue'
import Register from '@/pages/Register.vue'
import TenantForm from '@/pages/tenants/TenantForm.vue'
import Tenants from '@/pages/tenants/TenantsList.vue'
import { useAuthStore } from '@/stores/auth.js'
import { createRouter, createWebHistory } from 'vue-router'

// User pages
import UserCreate from '@/pages/users/UserCreate.vue'
import UserEdit from '@/pages/users/UserEdit.vue'
import UserList from '@/pages/users/UserList.vue'

// Building pages
import BillCategoryForm from "@/pages/bill-categories/BillCategoryForm.vue"
import BillCategoryList from "@/pages/bill-categories/BillCategoryList.vue"
import BuildingCreate from '@/pages/buildings/BuildingCreate.vue'
import BuildingEdit from '@/pages/buildings/BuildingEdit.vue'
import BuildingList from '@/pages/buildings/BuildingList.vue'
const routes = [
  { path: '/', redirect: '/dashboard' },
  { path: '/login', component: Login, meta: { layout: 'login' } },
  { path: '/register', component: Register, meta: { layout: 'login' } },
  {
    path: '/dashboard',
    component: Dashboard,
    meta: { layout: 'dashboard', requiresAuth: true },
  },
   {
    path: '/flats',
    component: Flats,
    meta: { layout: 'dashboard', requiresAuth: true },
  },
   { path: '/flats/create', component: FlatForm, meta: { layout: 'dashboard', requiresAuth: true }  },
  { path: '/flats/:id/edit', component: FlatForm, meta: { layout: 'dashboard', requiresAuth: true }, props: true },
  
  { path: '/bills', component: Bills, meta:{layout: 'dashboard', requiresAuth: true} },
  { path: '/bills/create', component: BillForm, meta:{ layout: 'dashboard', requiresAuth: true } },
  { path: '/bills/:id/edit', component: BillForm, meta:{ layout: 'dashboard', requiresAuth: true }, props:true },
  { path: '/tenants', component: Tenants, meta:{ layout: 'dashboard', requiresAuth: true } },
  { path: '/tenants/create', component: TenantForm, meta:{ layout: 'dashboard', requiresAuth: true } },
  { path: '/tenants/:id/edit', component: TenantForm, meta: { layout: 'dashboard', requiresAuth: true }, props: true },
  
   { path: '/users', component: UserList, meta:{ layout: 'dashboard', requiresAuth: true }  },
  { path: '/users/create', component: UserCreate,meta:{ layout: 'dashboard', requiresAuth: true }  },
  { path: '/users/:id/edit', component: UserEdit, meta: { layout: 'dashboard', requiresAuth: true }, props: true },

  { path: '/buildings', component: BuildingList, meta:{ layout: 'dashboard', requiresAuth: true }  },
  { path: '/buildings/create', component: BuildingCreate,meta:{ layout: 'dashboard', requiresAuth: true }  },
  { path: '/buildings/:id/edit', component: BuildingEdit, meta: { layout: 'dashboard', requiresAuth: true }, props: true },
  
  { path: '/profile', component: Profile, meta: { layout: 'dashboard', requiresAuth: true } },

  { path: '/bill-categories', component: BillCategoryList, meta: { layout: 'dashboard', requiresAuth: true } },
  
   { path: '/bill-categories/create', component: BillCategoryForm, meta: { layout: 'dashboard', requiresAuth: true } },
 { path: '/bill-categories/:id/edit', component: BillCategoryForm, meta: { layout: 'dashboard', requiresAuth: true } },
 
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
