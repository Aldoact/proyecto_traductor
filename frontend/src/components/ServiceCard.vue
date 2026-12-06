<template>
  <article class="card service-card h-100">
    <div class="card-body d-flex flex-column">
      <h5 class="card-title">
        {{ servicio.nombre }}
      </h5>

      <p class="card-text text-muted">
        {{ servicio.descripcion || 'Sin descripción disponible.' }}
      </p>

      <div class="mt-auto">
        <p class="service-price fw-bold mb-3">
          Precio: {{ formatoPrecio(servicio.precio) }}
        </p>

        <button
          v-if="canRequest"
          type="button"
          class="btn btn-primary w-100"
          @click="manejarSolicitud"
        >
          Solicitar servicio
        </button>

        <button
          v-else
          type="button"
          class="btn btn-outline-primary w-100"
          @click="manejarSeleccion"
        >
          Ver servicio
        </button>
      </div>
    </div>
  </article>
</template>

<script setup>
const props = defineProps({
  servicio: {
    type: Object,
    required: true
  },
  canRequest: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['request', 'seleccionar'])

function manejarSolicitud() {
  console.log('Emitiendo evento request desde ServiceCard con:', props.servicio)
  emit('request', props.servicio)
}

function manejarSeleccion() {
  emit('seleccionar', props.servicio)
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
</script>

<style scoped>
.service-card {
  border: 1px solid #DCE6F1;
  border-radius: 12px;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.service-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.08);
}

.service-price {
  color: #16A36A;
  font-size: 1.1rem;
}
</style>
