
<script setup>
import { computed } from 'vue'
import { useAuth } from '../services/auth'

const { user, userRole } = useAuth()

const esCliente = computed(() => userRole.value === 'CLIENTE')

const esAdministrador = computed(() =>
  ['ADMIN_SISTEMA', 'ADMIN_SERVICIOS'].includes(userRole.value)
)

const esAdminSistema = computed(() =>
  userRole.value === 'ADMIN_SISTEMA'
)
</script>

<template>
  <section class="dashboard">
    <div class="dashboard-hero">
      <div>
        <span class="badge">
          Panel principal
        </span>

        <h1>
          Bienvenido, {{ user?.nombre }}
        </h1>

        <p>
          Desde este espacio puedes consultar los módulos disponibles de la aplicación.
        </p>
      </div>

      <div class="hero-icon">
        🚀
      </div>
    </div>

    <div class="dashboard-grid">
      <article class="dashboard-card card-blue">
        <span class="card-icon">🧩</span>
        <h2>Servicios</h2>
        <p>Consulta los servicios disponibles.</p>

        <RouterLink to="/servicios" class="card-link">
          Consultar servicios →
        </RouterLink>
      </article>

      <article class="dashboard-card card-green">
        <span class="card-icon">👤</span>
        <h2>Usuario</h2>
        <p>{{ user?.usuario }}</p>
        <strong>{{ userRole }}</strong>
      </article>

      <article
        v-if="esCliente"
        class="dashboard-card card-orange"
      >
        <span class="card-icon">📋</span>
        <h2>Mis solicitudes</h2>
        <p>Consulta tus propias solicitudes.</p>

        <RouterLink to="/mis-solicitudes" class="card-link">
          Ver mis solicitudes →
        </RouterLink>
      </article>

      <article
        v-if="esAdministrador"
        class="dashboard-card card-orange"
      >
        <span class="card-icon">🔐</span>
        <h2>Administrar solicitudes</h2>
        <p>Gestiona las solicitudes de los clientes.</p>

        <RouterLink to="/solicitudes" class="card-link">
          Administrar solicitudes →
        </RouterLink>
      </article>

      <article
        v-if="esAdminSistema"
        class="dashboard-card card-orange"
      >
        <span class="card-icon">👥</span>
        <h2>Administrar usuarios</h2>
        <p>Gestiona los usuarios del sistema.</p>

        <RouterLink to="/usuarios" class="card-link">
          Administrar usuarios →
        </RouterLink>
      </article>
    </div>
  </section>
</template>
