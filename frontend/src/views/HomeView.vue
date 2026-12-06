
<script setup>
import { ref, onMounted } from 'vue'
import { obtenerPalabras } from '../services/diccionarioApi'
import { enviarSugerencia } from '../services/sugerenciasApi'

const entrada = ref('')
const salida = ref('')
const modo = ref('nahuatl')
const mensaje = ref('')
const historial = ref([])
const palabraNahuatl = ref('')
const traduccionEspanol = ref('')
const descripcionSugerencia = ref('')
const diccionario = ref([])
const cargando = ref(false)
const enviando = ref(false)

onMounted(() => {
  cargarDiccionario()
})

async function cargarDiccionario() {
  cargando.value = true

  try {
    const respuesta = await obtenerPalabras()

    const palabras = Array.isArray(respuesta)
      ? respuesta
      : respuesta?.data || []

    diccionario.value = palabras.filter(
      palabra => Number(palabra.activo) === 1
    )
  } catch (error) {
    console.error('Error al cargar el diccionario:', error)
    mensaje.value = 'No se pudo cargar el diccionario.'
  } finally {
    cargando.value = false
  }
}

async function traducir() {
  const texto = entrada.value.trim()

  if (!texto) {
    salida.value = ''
    mensaje.value = 'Escribe una palabra para traducir.'
    return
  }

  await cargarDiccionario()

  const textoBuscado = texto.toLocaleLowerCase('es').trim()

  let resultado = ''

  if (modo.value === 'nahuatl') {
    const palabra = diccionario.value.find(item =>
      item.palabra_nahuatl?.toLocaleLowerCase('es').trim() === textoBuscado
    )

    resultado = palabra?.traduccion_espanol || ''
  } else {
    const palabra = diccionario.value.find(item =>
      item.traduccion_espanol?.toLocaleLowerCase('es').trim() === textoBuscado
    )

    resultado = palabra?.palabra_nahuatl || ''
  }

  if (resultado) {
    salida.value = resultado
    mensaje.value = 'Traducción encontrada.'

    historial.value.unshift({
      entrada: texto,
      salida: resultado,
      modo: modo.value
    })

    historial.value = historial.value.slice(0, 10)
  } else {
    salida.value = ''
    mensaje.value = 'La palabra no se encuentra en el diccionario.'
  }
}

function intercambiar() {
  const anterior = entrada.value
  entrada.value = salida.value
  salida.value = anterior
  modo.value = modo.value === 'nahuatl' ? 'espanol' : 'nahuatl'
  mensaje.value = ''
}

async function enviar() {
  const palabra = palabraNahuatl.value.trim()
  const traduccion = traduccionEspanol.value.trim()
  const descripcion = descripcionSugerencia.value.trim()

  if (!palabra || !traduccion) {
    mensaje.value = 'Escribe la palabra en Náhuatl y su traducción al español.'
    return
  }

  if (palabra.length > 150 || traduccion.length > 255) {
    mensaje.value = 'La palabra admite 150 caracteres y la traducción 255.'
    return
  }

  enviando.value = true
  mensaje.value = ''

  try {
    const datos = {
      palabra_nahuatl: palabra,
      traduccion_espanol: traduccion,
      descripcion,
      tipo: 'NUEVA_PALABRA'
    }

    const respuesta = await enviarSugerencia(datos)

    mensaje.value =
      respuesta.message || 'Sugerencia enviada correctamente.'

    palabraNahuatl.value = ''
    traduccionEspanol.value = ''
    descripcionSugerencia.value = ''
  } catch (error) {
    console.error('Error al enviar sugerencia:', error)
    mensaje.value = error.message || 'No se pudo enviar la sugerencia.'
  } finally {
    enviando.value = false
  }
}
</script>

<template>
  <main class="home-container">

    <section class="hero">
      <div class="hero-content">
        <span class="hero-tag">Lengua, cultura y tradición</span>
        <h1>Traductor Náhuatl - Español</h1>
        <p>
          Una herramienta para consultar, aprender y preservar
          las palabras de la lengua náhuatl.
        </p>
      </div>
    </section>

    <section class="translator">
      <div class="section-heading">
        <span class="section-icon">✦</span>
        <div>
          <h2>Traductor</h2>
          <p>Consulta palabras entre Náhuatl y Español</p>
        </div>
      </div>

      <div class="language-labels">
        <span>{{ modo === 'nahuatl' ? 'Náhuatl' : 'Español' }}</span>

        <button
          type="button"
          class="swap-button"
          @click="intercambiar"
          title="Intercambiar idiomas"
        >
          ⇄
        </button>

        <span>{{ modo === 'nahuatl' ? 'Español' : 'Náhuatl' }}</span>
      </div>

      <div class="translator-fields">
        <div class="field">
          <label for="entrada">Texto de entrada</label>
          <textarea
            id="entrada"
            v-model="entrada"
            placeholder="Escribe una palabra..."
            rows="4"
            @keyup.enter.exact.prevent="traducir"
          ></textarea>
        </div>

        <div class="field">
          <label for="salida">Traducción</label>
          <textarea
            id="salida"
            v-model="salida"
            placeholder="Aquí aparecerá la traducción..."
            rows="4"
            readonly
          ></textarea>
        </div>
      </div>

      <button
        type="button"
        class="primary-button"
        @click="traducir"
        :disabled="cargando"
      >
        {{ cargando ? 'Consultando...' : 'Traducir' }}
      </button>

      <p v-if="mensaje" class="message">
        {{ mensaje }}
      </p>

      <p v-if="cargando" class="loading">
        Cargando diccionario...
      </p>
    </section>

    <section class="below about">
      <img
        class="section-image"
        src="/images/icono-diccionario.png"
        alt="Icono de diccionario"
      />

      <div>
        <h2>Acerca del proyecto</h2>
        <p>
          Este proyecto permite consultar traducciones entre Náhuatl
          y Español mediante un diccionario de palabras registradas.
          Su propósito es contribuir a la difusión y preservación
          de esta lengua.
        </p>
      </div>
    </section>

    <section class="below history">
      <div class="section-heading">
        <img
          class="section-image"
          src="/images/icono-historial.png"
          alt="Historial"
        />
        <div>
          <h2>Historial de traducciones</h2>
          <p>Tus últimas consultas durante esta sesión</p>
        </div>
      </div>

      <p v-if="historial.length === 0">
        Todavía no hay traducciones realizadas.
      </p>

      <ul v-else>
        <li
          v-for="(item, index) in historial"
          :key="index"
        >
          <strong>{{ item.entrada }}</strong>
          →
          {{ item.salida }}
        </li>
      </ul>
    </section>

    <section class="below suggestion" id="sugerencias">
      <div class="section-heading">
        <img
          class="section-image"
          src="/images/icono-sugerencias.png"
          alt="Sugerencias"
        />
        <div>
          <h2>Ayúdanos a mejorar el diccionario</h2>
          <p>Tu colaboración ayuda a enriquecer el vocabulario.</p>
        </div>
      </div>

      <p>
        Escribe una palabra o corrección que quieras proponer.
        Tu sugerencia será enviada para revisión.
      </p>

      <div class="field">
        <label for="palabraNahuatl">Palabra en Náhuatl</label>
        <input
          id="palabraNahuatl"
          v-model="palabraNahuatl"
          type="text"
          placeholder="Escribe la palabra en Náhuatl..."
          maxlength="150"
          :disabled="enviando"
        />
      </div>

      <div class="field">
        <label for="traduccionEspanol">Traducción al español</label>
        <input
          id="traduccionEspanol"
          v-model="traduccionEspanol"
          type="text"
          placeholder="Escribe su traducción..."
          maxlength="255"
          :disabled="enviando"
        />
      </div>

      <div class="field">
        <label for="descripcionSugerencia">Descripción o motivo (opcional)</label>
        <textarea
          id="descripcionSugerencia"
          v-model="descripcionSugerencia"
          placeholder="Agrega algún comentario sobre tu sugerencia..."
          rows="3"
          :disabled="enviando"
        ></textarea>
      </div>

      <button
        type="button"
        class="primary-button"
        @click="enviar"
        :disabled="enviando"
      >
        {{ enviando ? 'Enviando...' : 'Enviar sugerencia' }}
      </button>

      <p v-if="mensaje" class="message">
        {{ mensaje }}
      </p>
    </section>

    <footer class="footer">
      <p class="footer-title">Traductor Náhuatl - Español</p>
      <p>Sistema de traducción para la preservación de la lengua náhuatl.</p>

      <div class="social-icons">
        <img src="/images/icono-github.png" alt="GitHub" />
        <img src="/images/icono-youtube.png" alt="YouTube" />
        <img src="/images/icono-web.png" alt="Sitio web" />
      </div>

      <p class="footer-note">Prototipo funcional para una prueba piloto.</p>
    </footer>

  </main>
</template>

<style scoped>
.home-container {
  width: 100%;
  max-width: 1100px;
  margin: 0 auto;
  padding: 30px 20px;
  color: #102F55;
}

.hero {
  position: relative;
  min-height: 290px;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  text-align: center;
  padding: 45px 25px;
  margin-bottom: 30px;
  border-radius: 18px;
  background:
    linear-gradient(rgba(9, 29, 48, 0.55), rgba(9, 29, 48, 0.65)),
    url('/images/paisaje-axtla.jpg') center 50% / cover no-repeat;
  box-shadow: 0 8px 24px rgba(16, 47, 85, 0.18);
}

.hero-content {
  max-width: 760px;
  position: relative;
  z-index: 1;
}

.hero-tag {
  display: inline-block;
  margin-bottom: 16px;
  padding: 7px 15px;
  border: 1px solid rgba(255, 255, 255, 0.65);
  border-radius: 30px;
  color: #fff;
  font-size: 0.85rem;
  letter-spacing: 1px;
  text-transform: uppercase;
}

.hero h1 {
  color: #fff;
  font-size: clamp(2rem, 5vw, 3.1rem);
  margin: 0 0 15px;
  text-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
}

.hero p {
  max-width: 650px;
  margin: 0 auto;
  color: #fff;
  font-size: 1.1rem;
  line-height: 1.7;
}

.translator,
.below {
  background: #fff;
  padding: 28px;
  margin-bottom: 25px;
  border: 1px solid #DCE6F1;
  border-radius: 15px;
  box-shadow: 0 5px 18px rgba(16, 47, 85, 0.07);
}

.translator {
  border-top: 5px solid #D9AC55;
}

.translator h2,
.below h2 {
  color: #102F55;
  margin: 0 0 8px;
}

.section-heading {
  display: flex;
  align-items: center;
  gap: 16px;
  margin-bottom: 22px;
}

.section-heading p {
  margin: 5px 0 0;
  color: #64748B;
}

.section-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 48px;
  height: 48px;
  flex-shrink: 0;
  border-radius: 12px;
  background: #EAF1F8;
  color: #D9AC55;
  font-size: 28px;
}

.language-labels {
  display: flex;
  justify-content: space-around;
  align-items: center;
  gap: 15px;
  margin: 20px 0;
  font-weight: bold;
  color: #102F55;
}

.swap-button {
  border: 1px solid #DCE6F1;
  border-radius: 50%;
  width: 44px;
  height: 44px;
  font-size: 25px;
  cursor: pointer;
  background: #EAF1F8;
  color: #102F55;
  transition: 0.2s;
}

.swap-button:hover {
  background: #D9AC55;
  transform: rotate(180deg);
}

.translator-fields {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
}

.field {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.field label {
  font-weight: bold;
  color: #102F55;
}

textarea {
  width: 100%;
  padding: 14px;
  border: 1px solid #DCE6F1;
  border-radius: 9px;
  resize: vertical;
  font: inherit;
  box-sizing: border-box;
  color: #102F55;
  background: #FAFCFE;
  transition: border-color 0.2s, box-shadow 0.2s;
}

textarea:focus {
  outline: none;
  border-color: #1760A8;
  box-shadow: 0 0 0 3px rgba(23, 96, 168, 0.12);
}

.primary-button {
  margin-top: 18px;
  padding: 13px 27px;
  border: none;
  border-radius: 9px;
  background: #1760A8;
  color: white;
  font-weight: bold;
  cursor: pointer;
  transition: background 0.2s, transform 0.2s;
}

.primary-button:hover {
  background: #102F55;
  transform: translateY(-1px);
}

.primary-button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
  transform: none;
}

.message {
  margin-top: 15px;
  color: #102F55;
  font-weight: 600;
}

.loading {
  color: #64748B;
}

.about {
  display: flex;
  align-items: center;
  gap: 22px;
  background: #F8FAFC;
}

.section-image {
  width: 76px;
  height: 76px;
  flex-shrink: 0;
  object-fit: contain;
}

.history ul {
  padding-left: 22px;
}

.history li {
  margin-bottom: 10px;
  padding: 10px;
  border-bottom: 1px solid #EAF1F8;
}

.suggestion {
  border-left: 5px solid #D9AC55;
}

.suggestion textarea {
  margin-top: 10px;
}

.footer {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 12px;
  margin-top: 35px;
  padding: 35px 20px;
  border-radius: 12px;
  background: #102F55;
  color: #FFFFFF;
  text-align: center;
}

.footer p {
  margin: 4px 0;
  color: #FFFFFF;
}

.footer-title {
  color: #D9AC55 !important;
  font-size: 1.2rem;
  font-weight: 800;
}

.social-icons {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 24px;
  margin: 15px 0;
}

.social-icons img {
  width: 38px;
  height: 38px;
  object-fit: contain;
  filter: brightness(0) invert(1);
  transition: transform 0.2s;
}

.social-icons img:hover {
  transform: translateY(-4px);
}

.footer-note {
  color: #FFFFFF !important;
  font-size: 0.9rem;
}

.footer-title {
  color: #102F55;
  font-size: 1.1rem;
  font-weight: bold;
}

.social-icons {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 20px;
  margin: 20px 0;
}

.social-icons img {
  width: 38px;
  height: 38px;
  object-fit: contain;
  transition: transform 0.2s;
}

.social-icons img:hover {
  transform: translateY(-4px);
}

.footer-note {
  font-size: 0.9rem;
}

@media (max-width: 700px) {
  .home-container {
    padding: 15px;
  }

  .hero {
    min-height: 250px;
    padding: 35px 18px;
  }

  .translator-fields {
    grid-template-columns: 1fr;
  }

  .translator,
  .below {
    padding: 20px;
  }

  .about {
    align-items: flex-start;
  }

  .section-image {
    width: 58px;
    height: 58px;
  }
}

@media (max-width: 420px) {
  .about {
    flex-direction: column;
  }

  .language-labels {
    gap: 8px;
    font-size: 0.9rem;
  }
}
</style>
