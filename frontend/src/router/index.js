import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import LoginView from '../views/LoginView.vue'
import UsersView from '../views/usuarios/UsersView.vue'
import DiccionarioAdminView from '../views/diccionario/DiccionarioAdminView.vue'
import DiccionarioView from '../views/diccionario/DiccionarioView.vue'
import SugerenciasAdminView from '../views/sugerencias/SugerenciasAdminView.vue'
const routes = [
  { path: '/', redirect: '/login' },

  { path: '/login', name: 'login', component: LoginView },

  {
    path: '/traductor',
    name: 'traductor',
    component: HomeView,
    meta: { requiresAuth: true }
  },

  {
    path: '/diccionario',
    name: 'diccionario',
    component: DiccionarioView,
    meta: {
      requiresAuth: true
    }
  },
  { path: '/dashboard', redirect: '/traductor' },

  {
    path: '/usuarios',
    name: 'usuarios',
    component: UsersView,
    meta: {
      requiresAuth: true,
      roles: ['ADMIN_SISTEMA']
    }
  },

  {
    path: '/administrar-diccionario',
    name: 'administrar-diccionario',
    component: DiccionarioAdminView,
    meta: {
      requiresAuth: true,
      roles: ['ADMIN_SISTEMA', 'ADMIN_SERVICIOS']
    }
  },

  {
    path: '/administrar-sugerencias',
    name: 'administrar-sugerencias',
    component: SugerenciasAdminView,
    meta: {
      requiresAuth: true,
      roles: ['ADMIN_SISTEMA', 'ADMIN_SERVICIOS']
    }
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(to) {
    if (to.hash) {
      return {
        el: to.hash,
        behavior: 'smooth'
      }
    }

    return { top: 0 }
  }
})

router.beforeEach(async (to) => {
  const { initialized, authenticated, checkSession, user } =
    (await import('../services/auth')).useAuth()

  if (!initialized.value) {
    await checkSession()
  }

  if (to.meta.requiresAuth && !authenticated.value) {
    return {
      path: '/login',
      query: { redirect: to.fullPath }
    }
  }

  if (to.meta.roles && !to.meta.roles.includes(user.value?.rol)) {
    return '/traductor'
  }

  if (to.path === '/login' && authenticated.value) {
    return '/traductor'
  }

  return true
})

export default router
