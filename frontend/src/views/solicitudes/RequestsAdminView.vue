
<script setup>
import { ref, onMounted } from 'vue'

import DataGrid from '../../components/DataGrid.vue'
import RequestStatusBadge from '../../components/RequestStatusBadge.vue'
import RequestActionModal from '../../components/RequestActionModal.vue'

import {
  listarSolicitudes,
  autorizarSolicitud,
  rechazarSolicitud,
  programarSolicitud,
  iniciarSolicitud,
  completarSolicitud,
  cancelarSolicitud,
  obtenerHistorial
} from '../../services/requestsApi'

const solicitudes = ref([])
const cargando = ref(false)
const error = ref('')

const modalVisible = ref(false)
const procesando = ref(false)
const tipoAccion = ref('')
const solicitudSeleccionada = ref(null)

const historialVisible = ref(false)
const historial = ref([])
const cargandoHistorial = ref(false)

const columns = [
  { key: 'id', label: 'Folio' },
  { key: 'cliente', label: 'Cliente' },
  { key: 'servicio', label: 'Servicio' },
  { key: 'precio_contratado', label: 'Precio' },
  { key: 'fecha_solicitud', label: 'Fecha de solicitud' },
  { key: 'fecha_programada', label: 'Fecha programada' },
  { key: 'estado', label: 'Estado' }
]

// Cargar solicitudes
async function cargarSolicitudes() {
  cargando.value = true
  error.value = ''

  try {
    const data = await listarSolicitudes()

    solicitudes.value = Array.isArray(data) ? data : []

  } catch (err) {
    solicitudes.value = []
    error.value = err.message || 'No se pudieron cargar las solicitudes.'
  } finally {
    cargando.value = false
  }
}

// Abrir modal de acción
function abrirAccion(tipo, solicitud) {
  tipoAccion.value = tipo
  solicitudSeleccionada.value = solicitud
  modalVisible.value = true
}

// Cerrar modal
function cerrarModal() {
  modalVisible.value = false
  solicitudSeleccionada.value = null
  tipoAccion.value = ''
}

// Procesar acciones
async function procesar(payload) {
  if (procesando.value) return
  procesando.value = true
  try {
    switch (payload.action) {
      case 'AUTHORIZE':
        await autorizarSolicitud(payload.id)
        break

      case 'REJECT':
        await rechazarSolicitud(
          payload.id,
          payload.observaciones
        )
        break

      case 'SCHEDULE':
        await programarSolicitud(payload.id, {
          fecha_programada: payload.fecha_programada,
          observaciones: payload.observaciones
        })
        break

      case 'START':
        await iniciarSolicitud(payload.id)
        break

      case 'COMPLETE':
        await completarSolicitud(
          payload.id,
          payload.observaciones
        )
        break

      case 'CANCEL':
        await cancelarSolicitud(
          payload.id,
          payload.observaciones
        )
        break

      default:
        throw new Error('Acción no reconocida.')
    }

    cerrarModal()
    await cargarSolicitudes()

  } catch (err) {
    alert(err.message || 'No se pudo procesar la solicitud.')
  } finally {
    procesando.value = false
  }
}

// Consultar historial
async function verHistorial(solicitud) {
  historialVisible.value = true
  cargandoHistorial.value = true
  historial.value = []

  try {
    const data = await obtenerHistorial(solicitud.id)

    historial.value = Array.isArray(data) ? data : []

  } catch (err) {
    alert(err.message || 'No se pudo cargar el historial.')
    historialVisible.value = false
  } finally {
    cargandoHistorial.value = false
  }
}

// Cerrar historial
function cerrarHistorial() {
  historialVisible.value = false
  historial.value = []
}

// Formatear fecha
function formatoFecha(fecha) {
  if (!fecha) return '—'

  const valor = new Date(fecha)

  if (Number.isNaN(valor.getTime())) return fecha

  return valor.toLocaleString('es-MX')
}

onMounted(cargarSolicitudes)
</script>

<template>
  <section class="requests-admin">

    <div class="page-header">
      <div>
        <h1>Administración de solicitudes</h1>
        <p>Gestiona las solicitudes de los clientes.</p>
      </div>

      <button
        type="button"
        class="btn-primary"
        @click="cargarSolicitudes"
        :disabled="cargando"
      >
        {{ cargando ? 'Cargando...' : 'Actualizar' }}
      </button>
    </div>

    <p v-if="error" class="error-message">
      {{ error }}
    </p>

    <div v-if="cargando" class="loading">
      Cargando solicitudes...
    </div>

    <DataGrid
      v-else
      :columns="columns"
      :items="solicitudes"
      title="Solicitudes registradas"
    >

      <template #cell-estado="{ row }">
        <RequestStatusBadge :status="row.estado" />
      </template>

      <template #actions="{ row }">
        <div class="action-buttons">

          <template v-if="row.estado === 'SOLICITADA'">
            <button
              class="btn-success"
              @click="abrirAccion('AUTHORIZE', row)"
            >
              Autorizar
            </button>

            <button
              class="btn-danger"
              @click="abrirAccion('REJECT', row)"
            >
              Rechazar
            </button>
          </template>

          <template v-else-if="row.estado === 'AUTORIZADA'">
            <button
              class="btn-primary"
              @click="abrirAccion('SCHEDULE', row)"
            >
              Programar
            </button>

            <button
              class="btn-danger"
              @click="abrirAccion('CANCEL', row)"
            >
              Cancelar
            </button>
          </template>

          <template v-else-if="row.estado === 'PROGRAMADA'">
            <button
              class="btn-success"
              @click="abrirAccion('START', row)"
            >
              Iniciar
            </button>

            <button
              class="btn-danger"
              @click="abrirAccion('CANCEL', row)"
            >
              Cancelar
            </button>
          </template>

          <template v-else-if="row.estado === 'EN_PROCESO'">
            <button
              class="btn-success"
              @click="abrirAccion('COMPLETE', row)"
            >
              Completar
            </button>
          </template>

          <button
            type="button"
            class="btn-secondary"
            @click="verHistorial(row)"
          >
            Historial
          </button>

        </div>
      </template>

    </DataGrid>

    <RequestActionModal
      :visible="modalVisible"
      :type="tipoAccion"
      :request="solicitudSeleccionada"
      :loading="procesando"
      @confirm="procesar"
      @close="cerrarModal"
    />

    <!-- Modal de historial -->
    <div
      v-if="historialVisible"
      class="modal-overlay"
      @click.self="cerrarHistorial"
    >
      <div class="history-modal">

        <div class="history-header">
          <h2>Historial de solicitud</h2>

          <button
            type="button"
            class="close-button"
            @click="cerrarHistorial"
          >
            &times;
          </button>
        </div>

        <p v-if="cargandoHistorial">
          Cargando historial...
        </p>

        <p v-else-if="historial.length === 0">
          No hay movimientos registrados.
        </p>

        <div v-else class="timeline">

          <div
            v-for="(item, index) in historial"
            :key="item.id || index"
            class="timeline-item"
          >
            <strong>
              {{ item.estado_anterior || 'Inicio' }}
              →
              {{ item.estado_nuevo }}
            </strong>

            <p v-if="item.comentario">
              {{ item.comentario }}
            </p>

            <small>
              {{ formatoFecha(item.fecha) }}

              <span v-if="item.usuario">
                · {{ item.usuario }}
              </span>
            </small>
          </div>

        </div>
      </div>
    </div>

  </section>
</template>

<style scoped>
.requests-admin {
  padding: 1.5rem;
}

.page-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  margin-bottom: 1.5rem;
}

.page-header h1 {
  margin-bottom: 0.3rem;
}

.page-header p {
  color: #64748B;
}

.action-buttons {
  display: flex;
  flex-wrap: wrap;
  gap: 0.4rem;
}

.btn-primary,
.btn-success,
.btn-danger,
.btn-secondary {
  padding: 0.5rem 0.75rem;
  border: none;
  border-radius: 6px;
  font-weight: 600;
  cursor: pointer;
}

.btn-primary {
  color: white;
  background: #1760A8;
}

.btn-success {
  color: white;
  background: #16A36A;
}

.btn-danger {
  color: white;
  background: #dc2626;
}

.btn-secondary {
  color: #102F55;
  background: #DCE6F1;
}

button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.error-message {
  padding: 0.8rem;
  color: #991b1b;
  background: #fee2e2;
  border-radius: 6px;
}

.loading {
  padding: 2rem;
  text-align: center;
}

.modal-overlay {
  position: fixed;
  inset: 0;
  z-index: 1100;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 1rem;
  background: rgba(0, 0, 0, 0.55);
}

.history-modal {
  width: 100%;
  max-width: 550px;
  max-height: 80vh;
  overflow-y: auto;
  padding: 1.5rem;
  background: white;
  border-radius: 12px;
}

.history-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 1.5rem;
}

.history-header h2 {
  margin: 0;
}

.close-button {
  border: none;
  background: none;
  font-size: 1.8rem;
  cursor: pointer;
}

.timeline-item {
  position: relative;
  margin: 0 0 1rem 0.7rem;
  padding: 0 0 1rem 1.5rem;
  border-left: 2px solid #DCE6F1;
}

.timeline-item::before {
  position: absolute;
  top: 4px;
  left: -7px;
  width: 12px;
  height: 12px;
  content: '';
  background: #1760A8;
  border-radius: 50%;
}

.timeline-item p {
  margin: 0.4rem 0;
}

.timeline-item small {
  color: #64748B;
}

@media (max-width: 600px) {
  .page-header {
    align-items: flex-start;
    flex-direction: column;
  }
}
</style>
