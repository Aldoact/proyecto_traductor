
<template>
  <span class="badge" :class="statusClass">
    {{ estadoTexto }}
  </span>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  status: {
    type: String,
    default: ''
  }
})

const estados = {
  SOLICITADA: {
    texto: 'Solicitada',
    clase: 'bg-primary'
  },
  AUTORIZADA: {
    texto: 'Autorizada',
    clase: 'bg-info text-dark'
  },
  RECHAZADA: {
    texto: 'Rechazada',
    clase: 'bg-danger'
  },
  PROGRAMADA: {
    texto: 'Programada',
    clase: 'bg-warning text-dark'
  },
  EN_PROCESO: {
    texto: 'En proceso',
    clase: 'bg-primary'
  },
  COMPLETADA: {
    texto: 'Completada',
    clase: 'bg-success'
  },
  CANCELADA: {
    texto: 'Cancelada',
    clase: 'bg-secondary'
  }
}

const estadoActual = computed(() =>
  estados[String(props.status).toUpperCase()] ?? {
    texto: props.status || 'Desconocido',
    clase: 'bg-dark'
  }
)

const estadoTexto = computed(() => estadoActual.value.texto)
const statusClass = computed(() => estadoActual.value.clase)
</script>

<style scoped>
.badge {
  padding: 0.5rem 0.7rem;
  font-size: 0.75rem;
  font-weight: 600;
  border-radius: 20px;
  white-space: nowrap;
}
</style>
