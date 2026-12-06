<script setup>
import { ref, onMounted } from 'vue'
import DataGrid from '../../components/DataGrid.vue'
import RequestStatusBadge from '../../components/RequestStatusBadge.vue'

import {
  listarMisSolicitudes,
  cancelarSolicitud,
  obtenerHistorial
} from '../../services/requestsApi'

const solicitudes = ref([])
const cargando = ref(false)
const error = ref('')

const historial = ref([])
const mostrarHistorial = ref(false)
const cargandoHistorial = ref(false)

const columns = [
  { key: 'id', label: 'Folio' },
  { key: 'servicio', label: 'Servicio' },
  { key: 'precio_contratado', label: 'Precio' },
  { key: 'fecha_solicitud', label: 'Fecha de solicitud' },
  { key: 'fecha_programada', label: 'Fecha programada' },
  { key: 'estado', label: 'Estado' }
]

// Cargar solicitudes del cliente
async function cargarSolicitudes() {
  cargando.value = true
  error.value = ''

  try {
    const data = await listarMisSolicitudes()
    solicitudes.value = Array.isArray(data) ? data : []
  } catch (e) {
    error.value = e.message || 'No fue posible cargar las solicitudes'
    solicitudes.value = []
  } finally {
    cargando.value = false
  }
}

// Cancelar solicitud
async function cancelar(id) {
  if (!confirm('¿Estás seguro de cancelar esta solicitud?')) {
    return
  }

  try {
    await cancelarSolicitud(id)
    alert('Solicitud cancelada correctamente')
    await cargarSolicitudes()
  } catch (e) {
    alert(e.message || 'No fue posible cancelar la solicitud')
  }
}

// Consultar historial
async function verHistorial(id) {
  mostrarHistorial.value = true
  cargandoHistorial.value = true
  historial.value = []

  try {
    const data = await obtenerHistorial(id)
    historial.value = Array.isArray(data) ? data : []
  } catch (e) {
    alert(e.message || 'No fue posible cargar el historial')
    mostrarHistorial.value = false
  } finally {
    cargandoHistorial.value = false
  }
}

// Cerrar historial
function cerrarHistorial() {
  mostrarHistorial.value = false
  historial.value = []
}

onMounted(cargarSolicitudes)
</script>

<template>
  <section class="requests-view">

    <h1>Mis solicitudes</h1>

    <p v-if="cargando">
      Cargando solicitudes...
    </p>

    <p v-if="error" class="error">
      {{ error }}
    </p>

    <DataGrid
      v-if="!cargando && !error && solicitudes"
      :columns="columns"
      :items="solicitudes"
      title="Mis solicitudes"
    >
      <!-- Mostrar estado -->
      <template #cell-estado="{ value }">
        <RequestStatusBadge :status="value" />
      </template>

      <!-- Acciones del cliente -->
      <template #actions="{ row }">

        <button
          type="button"
          @click="verHistorial(row.id)"
        >
          Historial
        </button>

        <button
          v-if="['SOLICITADA', 'AUTORIZADA'].includes(row.estado)"
          type="button"
          @click="cancelar(row.id)"
        >
          Cancelar
        </button>

      </template>
    </DataGrid>

    <p
      v-if="!cargando && !error && solicitudes.length === 0"
      class="empty-message"
    >
      Todavía no tienes solicitudes registradas.
    </p>

    <!-- Modal del historial -->
    <div
      v-if="mostrarHistorial"
      class="history-modal"
      @click.self="cerrarHistorial"
    >
      <div class="history-content">

        <h2>Historial de solicitud</h2>

        <p v-if="cargandoHistorial">
          Cargando historial...
        </p>

        <p
          v-else-if="historial.length === 0"
          class="empty-message"
        >
          No hay movimientos registrados.
        </p>

        <div
          v-for="item in historial"
          :key="item.id"
          class="timeline-item"
        >
          <strong>
            {{ item.estado_nuevo }}
          </strong>

          <p>
            {{ item.comentario || 'Sin comentarios' }}
          </p>

          <small>
            {{ item.fecha }} — {{ item.usuario }}
          </small>
        </div>

        <button
          type="button"
          @click="cerrarHistorial"
        >
          Cerrar
        </button>

      </div>
    </div>

  </section>
</template>

<style scoped>
.requests-view {
  padding: 1rem;
}

.error {
  color: #dc2626;
  margin: 1rem 0;
}

.empty-message {
  color: #64748b;
  margin: 1rem 0;
}

.history-modal {
  position: fixed;
  inset: 0;
  z-index: 1000;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 1rem;
  background: rgb(0 0 0 / 50%);
}

.history-content {
  width: 100%;
  max-width: 600px;
  max-height: 80vh;
  overflow-y: auto;
  padding: 1.5rem;
  border-radius: 12px;
  background: white;
  color: #102F55;
}

.timeline-item {
  position: relative;
  margin: 0 0 1rem 0.7rem;
  padding: 0 0 1rem 1.5rem;
  border-left: 2px solid #DCE6F1;
}

.timeline-item::before {
  content: '';
  position: absolute;
  left: -7px;
  top: 4px;
  width: 12px;
  height: 12px;
  border-radius: 50%;
  background: #1760A8;
}
</style>