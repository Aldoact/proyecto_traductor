<script setup>
import { useRouter } from 'vue-router'
import { useAuth } from '../services/auth'

const router = useRouter()
const { user, userRole, logout } = useAuth()

async function salir() {
  await logout()
  router.push('/login')
}
</script>

<template>
  <header class="topbar">
    <div class="brand">
      <img class="brandmark" src="/images/logo-nahuatl.png" alt="Logotipo Náhuatl">

      <div class="brand-text">
        <strong>Traductores Digitales Axtla S.A. de C.V.</strong>
        <small>Conectando culturas, preservando nuestra lengua</small>
      </div>
    </div>

    <nav class="topbar-nav">
      <RouterLink to="/traductor">
        <span>Inicio</span>
      </RouterLink>

      <RouterLink to="/diccionario">
        <span>Diccionario</span>
      </RouterLink>

      <RouterLink to="/traductor#sugerencias">
        <span>Sugerencias</span>
      </RouterLink>

      <RouterLink
        v-if="userRole === 'ADMIN_SISTEMA'"
        to="/usuarios"
      >
        <span>Usuarios</span>
      </RouterLink>

      <RouterLink
        v-if="['ADMIN_SISTEMA', 'ADMIN_SERVICIOS'].includes(userRole)"
        to="/administrar-diccionario"
      >
        <span>Administrar diccionario</span>
      </RouterLink>
      <RouterLink
        v-if="['ADMIN_SISTEMA', 'ADMIN_SERVICIOS'].includes(userRole)"
        to="/administrar-sugerencias"
      >
        <span>Administrar sugerencias</span>
      </RouterLink>

      <RouterLink v-if="!user" to="/login">
        <span>Iniciar sesión</span>
      </RouterLink>

      <button
        v-else
        class="navlogout"
        type="button"
        @click="salir"
      >
        {{ user.nombre }} · Salir
      </button>
    </nav>
  </header>
</template>

<style scoped>
.topbar {
  position: sticky;
  top: 0;
  z-index: 99999;
  width: 100%;
  min-height: 70px;
  padding: 12px 25px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 15px;
  background: #102F55;
  color: white;
  box-shadow: 0 3px 12px rgba(0, 0, 0, 0.18);
}

.brand {
  display: flex;
  align-items: center;
  gap: 12px;
}

.brandmark {
  width: 48px;
  height: 48px;
  display: block;
  object-fit: contain;
  border-radius: 10px;
  background: white;
  padding: 3px;
}

.brand-text {
  display: flex;
  flex-direction: column;
  gap: 3px;
}

.brand-text strong {
  font-size: 15px;
}

.brand-text small {
  font-size: 11px;
  color: #DCE6F1;
}

.topbar-nav {
  display: flex;
  align-items: center;
  justify-content: center;
  flex-wrap: wrap;
  gap: 8px;
}

.topbar-nav a,
.navlogout {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 10px 12px;
  border: none;
  border-radius: 7px;
  background: transparent;
  color: white;
  font-size: 13px;
  text-decoration: none;
  cursor: pointer;
}

.topbar-nav a:hover,
.topbar-nav a.router-link-active,
.navlogout:hover {
  background: #1760A8;
  color: white;
}

.navlogout {
  background: #D9AC55;
  color: #102F55;
  font-weight: bold;
}

.navlogout:hover {
  background: #E8BD70;
  color: #102F55;
}

@media (max-width: 850px) {
  .topbar {
    justify-content: center;
  }

  .brand {
    width: 100%;
    justify-content: center;
  }

  .topbar-nav {
    width: 100%;
  }
}
</style>
