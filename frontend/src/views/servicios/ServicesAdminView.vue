<template>
  <div class="container-fluid py-4">
    <div class="row mb-3">
      <div class="col">
        <h2>Gestión de Servicios</h2>
        <p class="text-muted">Administra los servicios ofrecidos, modifica sus precios o cambia su disponibilidad.</p>
      </div>
    </div>

    <!-- Usando nuestro componente DataGrid reutilizable -->
    <DataGrid :items="servicios" :columns="columns" title="Listado de Servicios">
      <!-- Botón superior extra para abrir modal de creación -->
      <template #extra-header-actions>
        <button class="btn btn-success btn-sm" @click="openCreateModal">
          <i class="bi bi-plus-circle me-1"></i> Nuevo Servicio
        </button>
      </template>

      <!-- Slot personalizado para formatear el precio -->
      <template #cell-precio="{ value }">
        ${{ Number(value).toFixed(2) }}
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

    <!-- Modal simple para Crear/Editar Servicio -->
    <div v-if="showModal" class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">{{ isEditing ? 'Editar Servicio' : 'Nuevo Servicio' }}</h5>
            <button type="button" class="btn-close" @click="closeModal"></button>
          </div>
          <form @submit.prevent="saveService">
            <div class="modal-body">
              <div v-if="errorMessage" class="alert alert-danger py-2">{{ errorMessage }}</div>

              <div class="mb-3">
                <label class="form-label">Nombre del Servicio</label>
                <input v-model="form.nombre" type="text" class="form-control" required />
              </div>
              <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea v-model="form.descripcion" class="form-control" rows="3"></textarea>
              </div>
              <div class="mb-3">
                <label class="form-label">Precio ($)</label>
                <input v-model.number="form.precio" type="number" step="0.01" class="form-control" required />
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" @click="closeModal">Cancelar</button>
              <button type="submit" class="btn btn-success">Guardar</button>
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
import { listarServicios, crearServicio, actualizarServicio, cambiarEstadoServicio } from '@/services/servicesApi'

const servicios = ref([])
const showModal = ref(false)
const isEditing = ref(false)
const errorMessage = ref('')

const form = ref({
  id: null,
  nombre: '',
  descripcion: '',
  precio: 0
})

const columns = [
  { key: 'id', label: 'ID' },
  { key: 'nombre', label: 'Nombre' },
  { key: 'descripcion', label: 'Descripción' },
  { key: 'precio', label: 'Precio' },
  { key: 'activo', label: 'Estado' }
]

async function fetchServices() {
  try {
    servicios.value = await listarServicios()
  } catch (error) {
    console.error('Error al cargar servicios:', error)
  }
}

onMounted(() => {
  fetchServices()
})

function openCreateModal() {
  isEditing.value = false
  form.value = { id: null, nombre: '', descripcion: '', precio: 0 }
  errorMessage.value = ''
  showModal.value = true
}

function openEditModal(service) {
  isEditing.value = true
  form.value = { id: service.id, nombre: service.nombre, descripcion: service.descripcion, precio: service.precio }
  errorMessage.value = ''
  showModal.value = true
}

function closeModal() {
  showModal.value = false
}

async function saveService() {
  try {
    errorMessage.value = ''
    if (isEditing.value) {
      await actualizarServicio(form.value.id, {
        nombre: form.value.nombre,
        descripcion: form.value.descripcion,
        precio: form.value.precio
      })
    } else {
      await crearServicio(form.value)
    }
    closeModal()
    fetchServices()
  } catch (error) {
    errorMessage.value = error.message || 'Ocurrió un error al guardar el servicio'
  }
}

async function toggleStatus(service) {
  try {
    const nuevoEstado = service.activo ? 0 : 1
    await cambiarEstadoServicio(service.id, nuevoEstado)
    fetchServices()
  } catch (error) {
    console.error('Error al cambiar estado del servicio:', error)
  }
}
</script>
