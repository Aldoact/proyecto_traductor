
<template>
  <div
    v-if="visible"
    class="modal-backdrop-custom"
    @click.self="cerrar"
  >
    <div
      class="modal-dialog-custom"
      role="dialog"
      aria-modal="true"
      aria-labelledby="modalTitle"
    >
      <div class="modal-content">
        <div class="modal-header">
          <h5 id="modalTitle" class="modal-title">
            {{ titulo }}
          </h5>

          <button
            type="button"
            class="btn-close"
            aria-label="Cerrar"
            @click="cerrar"
          ></button>
        </div>

        <div class="modal-body">
          <p v-if="request">
            Solicitud:
            <strong>#{{ request.id }}</strong>
          </p>

          <p v-if="request?.servicio || request?.servicio_nombre">
            Servicio:
            <strong>{{ request.servicio || request.servicio_nombre }}</strong>
          </p>

          <div v-if="type === 'SCHEDULE'" class="mb-3">
            <label for="fechaProgramada" class="form-label">
              Fecha y hora programada
            </label>

            <input
              id="fechaProgramada"
              v-model="fechaProgramada"
              type="datetime-local"
              class="form-control"
              :min="fechaMinima"
              required
            />
          </div>

          <div v-if="requiereObservaciones" class="mb-3">
            <label for="observaciones" class="form-label">
              {{ type === 'REJECT' ? 'Motivo del rechazo' : 'Observaciones' }}
              <span v-if="type === 'REJECT'" class="text-danger">*</span>
            </label>

            <textarea
              id="observaciones"
              v-model="observaciones"
              class="form-control"
              rows="4"
              maxlength="1000"
              :required="type === 'REJECT'"
              :placeholder="type === 'REJECT'
                ? 'Escribe el motivo del rechazo...'
                : 'Escribe observaciones (opcional)...'"
            ></textarea>
          </div>

          <div v-if="type === 'AUTHORIZE'" class="alert alert-info">
            ¿Deseas autorizar esta solicitud?
          </div>

          <div v-if="type === 'START'" class="alert alert-info">
            ¿Deseas iniciar el servicio?
          </div>

          <div v-if="type === 'COMPLETE'" class="alert alert-success">
            ¿Confirmas que el servicio ha sido completado?
          </div>

          <div v-if="type === 'CANCEL'" class="alert alert-warning">
            ¿Deseas cancelar esta solicitud?
          </div>
        </div>

        <div class="modal-footer">
          <button
            type="button"
            class="btn btn-secondary"
            @click="cerrar"
            :disabled="loading"
          >
            Cerrar
          </button>

          <button
            type="button"
            class="btn"
            :class="botonClass"
            @click="confirmar"
            :disabled="loading || !formularioValido"
          >
            <span
              v-if="loading"
              class="spinner-border spinner-border-sm me-1"
            ></span>

            {{ loading ? 'Procesando...' : botonTexto }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'

const props = defineProps({
  type: {
    type: String,
    default: ''
  },
  request: {
    type: Object,
    default: null
  },
  visible: {
    type: Boolean,
    default: true
  },
  loading: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['confirm', 'close'])

const fechaProgramada = ref('')
const observaciones = ref('')

const acciones = {
  AUTHORIZE: {
    titulo: 'Autorizar solicitud',
    boton: 'Autorizar',
    clase: 'btn-success'
  },
  REJECT: {
    titulo: 'Rechazar solicitud',
    boton: 'Rechazar',
    clase: 'btn-danger'
  },
  SCHEDULE: {
    titulo: 'Programar servicio',
    boton: 'Programar',
    clase: 'btn-primary'
  },
  START: {
    titulo: 'Iniciar servicio',
    boton: 'Iniciar',
    clase: 'btn-primary'
  },
  COMPLETE: {
    titulo: 'Completar servicio',
    boton: 'Completar',
    clase: 'btn-success'
  },
  CANCEL: {
    titulo: 'Cancelar solicitud',
    boton: 'Cancelar',
    clase: 'btn-danger'
  }
}

const accionActual = computed(() =>
  acciones[props.type] ?? {
    titulo: 'Gestionar solicitud',
    boton: 'Confirmar',
    clase: 'btn-primary'
  }
)

const titulo = computed(() => accionActual.value.titulo)
const botonTexto = computed(() => accionActual.value.boton)
const botonClass = computed(() => accionActual.value.clase)

const requiereObservaciones = computed(() =>
  ['REJECT', 'SCHEDULE', 'COMPLETE', 'CANCEL'].includes(props.type)
)

const fechaMinima = computed(() => {
  const ahora = new Date()
  const local = new Date(
    ahora.getTime() - ahora.getTimezoneOffset() * 60000
  )

  return local.toISOString().slice(0, 16)
})

const formularioValido = computed(() => {
  if (props.type === 'REJECT') {
    return observaciones.value.trim().length > 0
  }

  if (props.type === 'SCHEDULE') {
    if (!fechaProgramada.value) return false

    const fecha = new Date(fechaProgramada.value)
    return Number.isFinite(fecha.getTime()) && fecha > new Date()
  }

  return true
})

watch(
  () => [props.type, props.request, props.visible],
  () => {
    fechaProgramada.value = ''
    observaciones.value = ''
  }
)

function cerrar() {
  emit('close')
}

function confirmar() {
  if (!formularioValido.value || !props.request?.id) return

  emit('confirm', {
    action: props.type,
    id: props.request.id,
    fecha_programada: fechaProgramada.value,
    observaciones: observaciones.value.trim()
  })
}
</script>

<style scoped>
.modal-backdrop-custom {
  position: fixed;
  inset: 0;
  z-index: 1060;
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
