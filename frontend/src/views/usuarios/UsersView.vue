<template>
  <div class="container-fluid py-4">
    <div class="row mb-3">
      <div class="col">
        <h2>Gestión de Usuarios</h2>
        <p class="text-muted">Administra los usuarios del sistema, cambia sus estados o crea nuevos registros.</p>
      </div>
    </div>

    <!-- Usando nuestro componente DataGrid reutilizable -->
    <DataGrid :items="usuarios" :columns="columns" title="Listado de Usuarios">
      <!-- Botón superior extra para abrir modal de creación -->
      <template #extra-header-actions>
        <button class="btn btn-primary btn-sm" @click="openCreateModal">
          <i class="bi bi-person-plus me-1"></i> Nuevo Usuario
        </button>
      </template>

      <!-- Slot personalizado para el estado (Activo/Inactivo) -->
      <template #cell-activo="{ row }">
        <span class="badge" :class="row.activo ? 'bg-success' : 'bg-secondary'">
          {{ row.activo ? 'Activo' : 'Inactivo' }}
        </span>
      </template>

      <!-- Slot de acciones (Editar y Cambiar Estado) -->
      <template #actions="{ row }">
        <div class="d-flex justify-content-center gap-1">
          <button class="btn btn-sm btn-outline-primary" @click="openEditModal(row)" title="Editar">
            <i class="bi bi-pencil"></i>
          </button>
          <button
            class="btn btn-sm"
            :class="row.activo ? 'btn-outline-warning' : 'btn-outline-success'"
            @click="toggleStatus(row)"
            :title="row.activo ? 'Desactivar' : 'Activar'"
          >
            <i class="bi" :class="row.activo ? 'bi-lock' : 'bi-unlock'"></i>
          </button>
        </div>
      </template>
    </DataGrid>

    <!-- Modal simple para Crear/Editar Usuario -->
    <div v-if="showModal" class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">{{ isEditing ? 'Editar Usuario' : 'Nuevo Usuario' }}</h5>
            <button type="button" class="btn-close" @click="closeModal"></button>
          </div>
          <form @submit.prevent="saveUser">
            <div class="modal-body">
              <div v-if="errorMessage" class="alert alert-danger py-2">{{ errorMessage }}</div>

              <div class="mb-3">
                <label class="form-label">Nombre</label>
                v-model="form.nombre"
                <input v-model="form.nombre" type="text" class="form-control" required />
              </div>
              <div class="mb-3">
                <label class="form-label">Correo Electrónico</label>
                <input v-model="form.email" type="email" class="form-control" required />
              </div>
              <div class="mb-3" v-if="!isEditing">
                <label class="form-label">Contraseña</label>
                <input v-model="form.password" type="password" class="form-control" required />
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" @click="closeModal">Cancelar</button>
              <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import DataGrid from '@/components/DataGrid.vue'
import { listarUsuarios, crearUsuario, actualizarUsuario, cambiarEstadoUsuario } from '@/services/usersApi'

const usuarios = ref([])
const showModal = ref(false)
const isEditing = ref(false)
const errorMessage = ref('')

const form = ref({
  id: null,
  nombre: '',
  email: '',
  password: ''
})

const columns = [
  { key: 'id', label: 'ID' },
  { key: 'nombre', label: 'Nombre' },
  { key: 'email', label: 'Correo' },
  { key: 'activo', label: 'Estado' }
]

async function fetchUsers() {
  try {
    usuarios.value = await listarUsuarios()
  } catch (error) {
    console.error('Error al cargar usuarios:', error)
  }
}

onMounted(() => {
  fetchUsers()
})

function openCreateModal() {
  isEditing.value = false
  form.value = { id: null, nombre: '', email: '', password: '' }
  errorMessage.value = ''
  showModal.value = true
}

function openEditModal(user) {
  isEditing.value = true
  form.value = { id: user.id, nombre: user.nombre, email: user.email, password: '' }
  errorMessage.value = ''
  showModal.value = true
}

function closeModal() {
  showModal.value = false
}

async function saveUser() {
  try {
    errorMessage.value = ''
    if (isEditing.value) {
      await actualizarUsuario(form.value.id, { nombre: form.value.nombre, email: form.value.email })
    } else {
      await crearUsuario(form.value)
    }
    closeModal()
    fetchUsers()
  } catch (error) {
    errorMessage.value = error.message || 'Ocurrió un error al guardar'
  }
}

async function toggleStatus(user) {
  try {
    const nuevoEstado = user.activo ? 0 : 1
    await cambiarEstadoUsuario(user.id, nuevoEstado)
    fetchUsers()
  } catch (error) {
    console.error('Error al cambiar estado:', error)
  }
}
</script>
