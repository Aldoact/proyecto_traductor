<script setup>
import { ref, computed, onMounted } from 'vue'
import { obtenerPalabras } from '../../services/diccionarioApi'

const palabras = ref([])
const busqueda = ref('')
const cargando = ref(true)
const error = ref('')

const palabrasFiltradas = computed(() => {
  const texto = busqueda.value.trim().toLowerCase()

  return palabras.value.filter((palabra) => {
    const contenido = [
      palabra.palabra_nahuatl,
      palabra.traduccion_espanol,
      palabra.descripcion
    ].join(' ').toLowerCase()

    return contenido.includes(texto)
  })
})

async function cargarPalabras() {
  cargando.value = true
  error.value = ''

  try {
    const resultado = await obtenerPalabras()
    palabras.value = (resultado || []).filter(
      palabra => Number(palabra.activo) === 1
    )
  } catch (e) {
    error.value = e.message || 'No se pudo cargar el diccionario.'
  } finally {
    cargando.value = false
  }
}

onMounted(cargarPalabras)
</script>

<template>
  <main class="diccionario-page">
    <section class="diccionario-container">
      <header class="diccionario-header">
        <span class="etiqueta">LENGUA NÁHUATL</span>
        <h1>Diccionario náhuatl - español</h1>
        <p>Consulta palabras, significados y descripciones.</p>
      </header>

      <div class="buscador">
        <label for="buscar-palabra">Buscar una palabra</label>
        <input
          id="buscar-palabra"
          v-model="busqueda"
          type="search"
          placeholder="Escribe una palabra en náhuatl o español..."
        />
      </div>

      <p v-if="cargando" class="mensaje">
        Cargando diccionario...
      </p>

      <p v-else-if="error" class="mensaje error">
        {{ error }}
      </p>

      <template v-else>
        <p class="contador">
          {{ palabrasFiltradas.length }}
          {{ palabrasFiltradas.length === 1 ? 'palabra encontrada' : 'palabras encontradas' }}
        </p>

        <div v-if="palabrasFiltradas.length" class="palabras-grid">
          <article
            v-for="palabra in palabrasFiltradas"
            :key="palabra.id"
            class="palabra-card"
          >
            <h2>{{ palabra.palabra_nahuatl }}</h2>
            <p class="traduccion">{{ palabra.traduccion_espanol }}</p>
            <p v-if="palabra.descripcion" class="descripcion">
              {{ palabra.descripcion }}
            </p>
          </article>
        </div>

        <p v-else class="mensaje">
          No se encontraron palabras que coincidan con tu búsqueda.
        </p>
      </template>
    </section>
  </main>
</template>

<style scoped>
.diccionario-page {
  min-height: calc(100vh - 75px);
  padding: 36px 20px;
  background: #F1F4F8;
}

.diccionario-container {
  max-width: 1100px;
  margin: 0 auto;
}

.diccionario-header {
  margin-bottom: 28px;
}

.etiqueta {
  color: #D9AC55;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 2px;
}

.diccionario-header h1 {
  margin: 8px 0;
  color: #102F55;
  font-size: clamp(25px, 4vw, 34px);
}

.diccionario-header p {
  color: #64748b;
}

.buscador {
  display: flex;
  flex-direction: column;
  gap: 9px;
  margin-bottom: 20px;
}

.buscador label {
  color: #102F55;
  font-weight: 600;
}

.buscador input {
  width: 100%;
  box-sizing: border-box;
  padding: 13px 15px;
  border: 1px solid #DCE6F1;
  border-radius: 9px;
  background: white;
  color: #102F55;
  font-size: 15px;
}

.buscador input:focus {
  outline: 2px solid #1760A8;
  border-color: #1760A8;
}

.contador {
  margin: 18px 0;
  color: #64748b;
  font-size: 14px;
}

.palabras-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
  gap: 18px;
}

.palabra-card {
  padding: 22px;
  border: 1px solid #DCE6F1;
  border-radius: 12px;
  background: white;
  box-shadow: 0 3px 12px rgba(20, 43, 74, 0.05);
}

.palabra-card h2 {
  margin: 0 0 8px;
  color: #102F55;
  font-size: 21px;
}

.traduccion {
  margin: 0;
  color: #D9AC55;
  font-size: 17px;
  font-weight: 600;
}

.descripcion {
  margin: 13px 0 0;
  color: #64748b;
  line-height: 1.6;
}

.mensaje {
  padding: 25px;
  border-radius: 10px;
  background: white;
  color: #64748b;
  text-align: center;
}

.error {
  color: #b42318;
}

@media (max-width: 600px) {
  .diccionario-page {
    padding: 24px 14px;
  }
}
</style>
