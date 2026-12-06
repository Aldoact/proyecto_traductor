<template>
  <main class="container py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
      <div>
        <h2 class="mb-1">Servicios disponibles</h2>
        <p class="text-muted mb-0">
          Consulta los servicios y solicita el que necesites.
        </p>
      </div>

      <button
        class="btn btn-outline-secondary"
        type="button"
        @click="cargarServicios"
        :disabled="cargando"
      >
        <i class="bi bi-arrow-clockwise me-1"></i>
        Actualizar
      </button>
    </div>

    <div v-if="mensaje" class="alert alert-success" role="alert">
      {{ mensaje }}
    </div>

    <div v-if="error" class="alert alert-danger" role="alert">
      {{ error }}
    </div>

    <div v-if="cargando" class="text-center py-5">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Cargando...</span>
      </div>
      <p class="text-muted mt-2">Cargando servicios...</p>
    </div>

    <div
      v-else-if="servicios.length === 0"
      class="alert alert-info"
    >
      No hay servicios activos disponibles.
    </div>

    <div v-else class="row g-4">
      <div
        v-for="servicio in servicios"
        :key="servicio.id"
        class="col-12 col-md-6 col-lg-4"
      >
        <ServiceCard
          :servicio="servicio"
          :can-request="puedeSolicitar"
          @request="abrirModalSolicitud"
          @seleccionar="verServicio"
        />
      </div>
    </div>

    <!-- Modal para crear solicitud -->
    <div
      v-if="mostrarModal"
      class="modal-backdrop-custom"
      @click.self="cerrarModal"
    >
      <div
        class="modal-dialog-custom"
        role="dialog"
        aria-modal="true"
        aria-labelledby="tituloModal"
      >
        <div class="modal-content">
          <div class="modal-header">
            <h5 id="tituloModal" class="modal-title">
              Solicitar servicio
            </h5>

            <button
              type="button"
              class="btn-close"
              aria-label="Cerrar"
              @click="cerrarModal"
            ></button>
          </div>

          <div class="modal-body">
            <p>
              Servicio:
              <strong>{{ servicioSeleccionado?.nombre }}</strong>
            </p>

            <p>
              Precio:
              <strong>{{ formatoPrecio(servicioSeleccionado?.precio) }}</strong>
            </p>

            <label for="observaciones" class="form-label">
              Observaciones (opcional)
            </label>

            <textarea
              id="observaciones"
              v-model="observaciones"
              class="form-control"
              rows="4"
              maxlength="1000"
              placeholder="Escribe algún detalle de tu solicitud..."
            ></textarea>
          </div>

          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-secondary"
              @click="cerrarModal"
              :disabled="enviando"
            >
              Cancelar
            </button>

            <button
              type="button"
              class="btn btn-primary"
              @click="enviarSolicitud"
              :disabled="enviando"
            >
              <span
                v-if="enviando"
                class="spinner-border spinner-border-sm me-1"
              ></span>
              {{ enviando ? 'Enviando...' : 'Enviar solicitud' }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </main>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import ServiceCard from '../components/ServiceCard.vue'
import { listarServicios } from '../services/servicesApi'
import { crearSolicitud } from '../services/requestsApi'
import { useAuth } from '../services/auth'

const { userRole } = useAuth()

const servicios = ref([])
const cargando = ref(false)
const enviando = ref(false)
const error = ref('')
const mensaje = ref('')

const mostrarModal = ref(false)
const servicioSeleccionado = ref(null)
const observaciones = ref('')

// Si quieres permitir la prueba independientemente del rol, cambia por: computed(() => true)
const puedeSolicitar = computed(() =>
  userRole.value === 'CLIENTE'
)

async function cargarServicios() {
  cargando.value = true
  error.value = ''
  mensaje.value = ''

  try {
    const resultado = await listarServicios(1)

    servicios.value = Array.isArray(resultado)
      ? resultado
      : resultado?.data ?? []
  } catch (err) {
    error.value = err.message || 'No se pudieron cargar los servicios.'
    servicios.value = []
  } finally {
    cargando.value = false
  }
}

function abrirModalSolicitud(servicio) {
  console.log('Intento de solicitud:', servicio)
  console.log('Rol actual:', userRole.value)
  console.log('¿Puede solicitar?:', puedeSolicitar.value)

  if (!puedeSolicitar.value) {
    error.value = `Solo los clientes pueden solicitar servicios. (Tu rol actual es: ${userRole.value || 'no definido'})`
    return
  }

  servicioSeleccionado.value = servicio
  observaciones.value = ''
  error.value = ''
  mensaje.value = ''
  mostrarModal.value = true
}

function cerrarModal() {
  if (enviando.value) return

  mostrarModal.value = false
  servicioSeleccionado.value = null
  observaciones.value = ''
}

async function enviarSolicitud() {
  if (!servicioSeleccionado.value?.id) {
    error.value = 'No se ha seleccionado un servicio válido.'
    return
  }

  enviando.value = true
  error.value = ''

  try {
    await crearSolicitud({
      servicio_id: servicioSeleccionado.value.id,
      observaciones: observaciones.value.trim()
    })

    cerrarModal()
    mensaje.value = 'La solicitud se registró correctamente.'
  } catch (err) {
    error.value = err.message || 'No se pudo registrar la solicitud.'
  } finally {
    enviando.value = false
  }
}

function verServicio(servicio) {
  servicioSeleccionado.value = servicio
  mensaje.value = `Servicio seleccionado: ${servicio.nombre}`
}

function formatoPrecio(precio) {
  const cantidad = Number(precio)

  if (!Number.isFinite(cantidad)) {
    return 'No disponible'
  }

  return new Intl.NumberFormat('es-MX', {
    style: 'currency',
    currency: 'MXN'
  }).format(cantidad)
}

onMounted(cargarServicios)
</script>

<style scoped>
.modal-backdrop-custom {
  position: fixed;
  inset: 0;
  z-index: 1050;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 1rem;
  background: rgba(0, 0, 0, 0.5);
}

.modal-dialog-custom {
  width: 100%;
  max-width: 520px;
}

.modal-content {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.2);
}

.modal-header,
.modal-footer {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1rem;
  border-bottom: 1px solid #DCE6F1;
}

.modal-footer {
  justify-content: flex-end;
  gap: 0.5rem;
  border-top: 1px solid #DCE6F1;
  border-bottom: 0;
}

.modal-body {
  padding: 1rem;
}
</style>
