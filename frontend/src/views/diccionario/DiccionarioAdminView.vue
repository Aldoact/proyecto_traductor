
<script setup>
import { ref, onMounted } from 'vue'
import {
  obtenerPalabras,
  agregarPalabra,
  editarPalabra,
  cambiarEstadoPalabra
} from '../../services/diccionarioApi'

const palabras = ref([])
const cargando = ref(false)
const error = ref('')
const mensaje = ref('')
const modal = ref(false)
const editando = ref(false)
const guardando = ref(false)

const formulario = ref({
  id: null,
  palabra_nahuatl: '',
  traduccion_espanol: '',
  descripcion: ''
})

async function cargarPalabras() {
  cargando.value = true
  error.value = ''

  try {
    const resultado = await obtenerPalabras()
    palabras.value = Array.isArray(resultado) ? resultado : []
  } catch (e) {
    error.value = e.message || 'No se pudieron cargar las palabras'
  } finally {
    cargando.value = false
  }
}

function abrirNueva() {
  editando.value = false
  error.value = ''

  formulario.value = {
    id: null,
    palabra_nahuatl: '',
    traduccion_espanol: '',
    descripcion: ''
  }

  modal.value = true
}

function abrirEditar(palabra) {
  editando.value = true
  error.value = ''

  formulario.value = {
    id: palabra.id,
    palabra_nahuatl: palabra.palabra_nahuatl,
    traduccion_espanol: palabra.traduccion_espanol,
    descripcion: palabra.descripcion || ''
  }

  modal.value = true
}

function cerrarModal() {
  if (!guardando.value) {
    modal.value = false
  }
}

async function guardar() {
  error.value = ''

  if (!formulario.value.palabra_nahuatl.trim() ||
      !formulario.value.traduccion_espanol.trim()) {
    error.value = 'Completa la palabra y su traducción.'
    return
  }

  guardando.value = true

  try {
    const datos = { ...formulario.value }

    if (editando.value) {
      await editarPalabra(datos)
    } else {
      await agregarPalabra(datos)
    }

    modal.value = false
    mensaje.value = editando.value
      ? 'Palabra actualizada correctamente'
      : 'Palabra agregada correctamente'

    await cargarPalabras()
  } catch (e) {
    error.value = e.message || 'No se pudo guardar la palabra'
  } finally {
    guardando.value = false
  }
}

async function toggleEstado(palabra) {
  error.value = ''
  mensaje.value = ''

  try {
    const nuevoEstado = Number(palabra.activo) === 1 ? 0 : 1

    await cambiarEstadoPalabra(palabra.id, nuevoEstado)

    mensaje.value = nuevoEstado === 1
      ? 'Palabra activada correctamente'
      : 'Palabra desactivada correctamente'

    await cargarPalabras()
  } catch (e) {
    error.value = e.message || 'No se pudo cambiar el estado'
  }
}

onMounted(cargarPalabras)
</script>

<template>
  <main class="diccionario-admin">

    <header class="encabezado">
      <div>
        <h1>Administración del diccionario</h1>
        <p>Gestiona las palabras y traducciones de Náhuatl a Español.</p>
      </div>

      <button
        type="button"
        class="btn-agregar"
        @click="abrirNueva"
      >
        + Agregar palabra
      </button>
    </header>

    <div v-if="error && !modal" class="alerta error">
      {{ error }}
    </div>

    <div v-if="mensaje" class="alerta exito">
      {{ mensaje }}
    </div>

    <div class="tabla-contenedor">
      <p v-if="cargando" class="estado">
        Cargando diccionario...
      </p>

      <table v-else>
        <thead>
          <tr>
            <th>Náhuatl</th>
            <th>Español</th>
            <th>Descripción</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="palabra in palabras" :key="palabra.id">
            <td>{{ palabra.palabra_nahuatl }}</td>
            <td>{{ palabra.traduccion_espanol }}</td>
            <td>{{ palabra.descripcion || '—' }}</td>

            <td>
              <span
                :class="Number(palabra.activo) === 1
                  ? 'estado-activo'
                  : 'estado-inactivo'"
              >
                {{ Number(palabra.activo) === 1 ? 'Activo' : 'Inactivo' }}
              </span>
            </td>

            <td class="acciones">
              <button
                type="button"
                class="btn-editar"
                @click="abrirEditar(palabra)"
              >
                Editar
              </button>

              <button
                type="button"
                :class="Number(palabra.activo) === 1
                  ? 'btn-desactivar'
                  : 'btn-activar'"
                @click="toggleEstado(palabra)"
              >
                {{ Number(palabra.activo) === 1
                  ? 'Desactivar'
                  : 'Activar' }}
              </button>
            </td>
          </tr>

          <tr v-if="palabras.length === 0 && !cargando">
            <td colspan="5" class="estado">
              No hay palabras registradas.
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- FORMULARIO MODAL -->
    <div
      v-if="modal"
      class="modal-overlay"
      @click.self="cerrarModal"
    >
      <section class="modal-card">

        <h2>
          {{ editando ? 'Editar palabra' : 'Agregar palabra' }}
        </h2>

        <form @submit.prevent="guardar">

          <label for="palabra-nahuatl">
            Palabra en Náhuatl
          </label>

          <input
            id="palabra-nahuatl"
            v-model.trim="formulario.palabra_nahuatl"
            type="text"
            maxlength="150"
            placeholder="Ej. Atl"
            required
          />

          <label for="traduccion-espanol">
            Traducción al Español
          </label>

          <input
            id="traduccion-espanol"
            v-model.trim="formulario.traduccion_espanol"
            type="text"
            maxlength="255"
            placeholder="Ej. Agua"
            required
          />

          <label for="descripcion">
            Descripción (opcional)
          </label>

          <textarea
            id="descripcion"
            v-model.trim="formulario.descripcion"
            rows="3"
            placeholder="Escribe una descripción..."
          ></textarea>

          <div v-if="error" class="alerta error">
            {{ error }}
          </div>

          <div class="modal-acciones">
            <button
              type="button"
              class="btn-cancelar"
              @click="cerrarModal"
              :disabled="guardando"
            >
              Cancelar
            </button>

            <button
              type="submit"
              class="btn-agregar"
              :disabled="guardando"
            >
              {{
                guardando
                  ? 'Guardando...'
                  : editando
                    ? 'Guardar cambios'
                    : 'Guardar palabra'
              }}
            </button>
          </div>

        </form>
      </section>
    </div>

  </main>
</template>

<style scoped>
.diccionario-admin {
  max-width: 1200px;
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
  color: #64748b;
  margin: 0;
}

.diccionario-admin button {
  border: none;
  border-radius: 8px;
  padding: 10px 15px;
  cursor: pointer;
  font-weight: 600;
}

.diccionario-admin button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.btn-agregar {
  background: #102F55;
  color: white;
}

.btn-editar {
  background: #1760A8;
  color: white;
}

.btn-desactivar {
  background: #dc2626;
  color: white;
}

.btn-activar {
  background: #16A36A;
  color: white;
}

.btn-cancelar {
  background: #DCE6F1;
  color: #102F55;
}

.alerta {
  padding: 12px;
  border-radius: 8px;
  margin-bottom: 15px;
}

.error {
  background: #fee2e2;
  color: #991b1b;
}

.exito {
  background: #dcfce7;
  color: #102F55;
}

.tabla-contenedor {
  overflow-x: auto;
  background: white;
  border-radius: 12px;
  box-shadow: 0 2px 10px #00000012;
}

.diccionario-admin table {
  width: 100%;
  border-collapse: collapse;
}

.diccionario-admin th,
.diccionario-admin td {
  padding: 14px;
  border-bottom: 1px solid #DCE6F1;
  text-align: left;
}

.diccionario-admin th {
  background: #F1F4F8;
}

.acciones {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
}

.estado {
  text-align: center;
  padding: 25px;
  color: #64748b;
}

.estado-activo {
  color: #16A36A;
  font-weight: bold;
}

.estado-inactivo {
  color: #dc2626;
  font-weight: bold;
}

/* Fondo oscuro */
.modal-overlay {
  position: fixed;
  inset: 0;
  z-index: 999999;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  background: rgba(0, 0, 0, 0.75);
}

/* Ventana del formulario */
.modal-card {
  display: block;
  position: relative;
  width: 500px;
  max-width: 100%;
  max-height: 90vh;
  overflow-y: auto;
  padding: 28px;
  background: #ffffff;
  color: #102F55;
  border-radius: 14px;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
}

.modal-card h2 {
  margin: 0 0 22px;
  color: #102F55;
  font-size: 24px;
}

.modal-card form {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.modal-card label {
  display: block;
  color: #102F55;
  font-weight: 600;
}

.modal-card input,
.modal-card textarea {
  display: block;
  width: 100%;
  padding: 11px;
  margin-bottom: 8px;
  border: 1px solid #DCE6F1;
  border-radius: 8px;
  background: #ffffff;
  color: #102F55;
  font: inherit;
}

.modal-card textarea {
  resize: vertical;
}

.modal-acciones {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  flex-wrap: wrap;
  margin-top: 15px;
}

@media (max-width: 600px) {
  .diccionario-admin {
    padding: 12px;
  }

  .modal-card {
    padding: 18px;
  }
}
</style>
