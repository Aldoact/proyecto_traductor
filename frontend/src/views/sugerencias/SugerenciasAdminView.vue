<script setup>
import { ref, onMounted } from 'vue'
import DataGrid from '../../components/DataGrid.vue'
import { listarSugerencias, revisarSugerencia } from '../../services/sugerenciasApi'

const sugerencias = ref([])
const cargando = ref(false)
const error = ref('')

const columns = [
  { key: 'id', label: 'Folio' },
  { key: 'usuario', label: 'Usuario' },
  { key: 'usuario_email', label: 'Correo' },
  { key: 'palabra_nahuatl', label: 'Palabra en Náhuatl' },
  { key: 'traduccion_espanol', label: 'Traducción al español' },
  { key: 'descripcion', label: 'Descripción' },
  { key: 'tipo', label: 'Tipo' },
  { key: 'estado', label: 'Estado' },
  { key: 'created_at', label: 'Fecha de envío' }
]

async function cargarSugerencias() {
  cargando.value = true
  error.value = ''

  try {
    const data = await listarSugerencias()
    sugerencias.value = Array.isArray(data) ? data : []
  } catch (err) {
    sugerencias.value = []
    error.value = err.message || 'No se pudieron cargar las sugerencias.'
  } finally {
    cargando.value = false
  }
}


const procesandoId = ref(null)
const mensaje = ref('')

async function procesarSugerencia(row, accion) {
  if (accion === 'RECHAZAR') {
    if (!window.confirm('¿Deseas rechazar esta sugerencia?')) {
      return
    }
  }

  procesandoId.value = row.id
  error.value = ''
  mensaje.value = ''

  try {
    const response = await revisarSugerencia(row.id, accion)
    mensaje.value = response.message || 'Operacion realizada correctamente.'
    await cargarSugerencias()
  } catch (err) {
    error.value = err.message || 'No se pudo procesar la sugerencia.'
  } finally {
    procesandoId.value = null
  }
}
onMounted(cargarSugerencias)
</script>

<template>
  <main class="sugerencias-admin">
    <header class="encabezado">
      <div>
        <h1>Administración de sugerencias</h1>
        <p>Consulta las sugerencias enviadas por los usuarios.</p>
      </div>

      <button
        type="button"
        class="btn-actualizar"
        @click="cargarSugerencias"
        :disabled="cargando"
      >
        {{ cargando ? 'Cargando...' : 'Actualizar' }}
      </button>
    </header>

    <div v-if="error" class="alerta error">
      {{ error }}
    </div>

    <p v-if="cargando" class="estado">
      Cargando sugerencias...
    </p>

    <div v-if="mensaje" class="alerta exito">
      {{ mensaje }}
    </div>

    <DataGrid
      v-if="!cargando"
      :columns="columns"
      :items="sugerencias"
      title="Sugerencias de usuarios"
    >
      <template #actions="{ row }">
        <div v-if="row.estado === 'PENDIENTE'" class="acciones">
          <button
            type="button"
            class="btn-accion btn-aprobar"
            title="Aprobar sugerencia"
            aria-label="Aprobar sugerencia"
            :disabled="procesandoId === row.id"
            @click="procesarSugerencia(row, 'APROBAR')"
          >
            &#10003;
          </button>

          <button
            type="button"
            class="btn-accion btn-rechazar"
            title="Rechazar sugerencia"
            aria-label="Rechazar sugerencia"
            :disabled="procesandoId === row.id"
            @click="procesarSugerencia(row, 'RECHAZAR')"
          >
            &#10005;
          </button>
        </div>
        <span v-else class="sin-acciones">&#8212;</span>
      </template>
    </DataGrid>
  </main>
</template>

<style scoped>
.sugerencias-admin {
  max-width: 1400px;
  margin: 30px auto;
  padding: 20px;
  color: #102F55;
}

.encabezado {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 15px;
  flex-wrap: wrap;
  margin-bottom: 25px;
}

.encabezado h1 {
  margin: 0 0 8px;
}

.encabezado p {
  margin: 0;
  color: #64748b;
}

.btn-actualizar {
  padding: 10px 15px;
  border: none;
  border-radius: 8px;
  background: #1760A8;
  color: white;
  font-weight: 600;
  cursor: pointer;
}

.btn-actualizar:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.alerta {
  padding: 12px;
  margin-bottom: 15px;
  border-radius: 8px;
}

.error {
  background: #fee2e2;
  color: #991b1b;
}

.estado {
  padding: 25px;
  text-align: center;
  color: #64748b;
}


.alerta.exito {
  background: #dcfce7;
  color: #166534;
}

.acciones {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 6px;
}

.btn-accion {
  width: 27px;
  height: 27px;
  padding: 0;
  border: none;
  border-radius: 5px;
  font-size: 15px;
  font-weight: 700;
  cursor: pointer;
}

.btn-aprobar {
  background: #dcfce7;
  color: #15803d;
}

.btn-rechazar {
  background: #fee2e2;
  color: #b91c1c;
}

.btn-accion:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.sin-acciones {
  color: #94a3b8;
}
@media (max-width: 600px) {
  .sugerencias-admin {
    padding: 12px;
  }
}
</style>