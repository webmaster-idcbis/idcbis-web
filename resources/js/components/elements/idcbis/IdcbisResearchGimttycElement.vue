<template>
  <div class="research-page" @click.stop="$emit('click', element)">
    <section class="research-hero">
      <img class="research-hero__photo" :src="heroPhoto" alt="" />
      <div class="research-hero__veil" aria-hidden="true"></div>
      <div class="research-hero__content">
        <p class="research-hero__eyebrow">Investigación y Formación · GIMTTyC</p>
        <h1>Grupo de Investigación en Medicina Transfusional, Tisular y Celular (GIMTTyC)</h1>
        <p>Desde Gestión de la Investigación acompañamos el ciclo de vida de los proyectos científicos del IDCBIS: desde la formulación y verificación de viabilidad técnica en nuestras unidades especializadas, hasta su evaluación y aval institucional mediante el Comité de Investigación.</p>
        <button type="button" class="research-btn research-btn--gold" @click="openRadicar">Radicar proyecto</button>
      </div>
    </section>

    <section class="research-section">
      <h2>Ficha oficial del grupo</h2>
      <div class="ficha">
        <img
          class="ficha__photo"
          :src="directorPhoto"
          alt="Dr. Gustavo Andrés Salguero López, director del grupo GIMTTyC"
        />
        <div>
          <p class="research-kicker">Director del Grupo</p>
          <h3>Dr. Gustavo Andrés Salguero López</h3>
          <p>MD, PhD, MBA · Medicina Molecular e Inmunoterapia</p>
          <ul class="ficha__meta">
            <li>Categoría A1 · MinCiencias</li>
            <li>Creación: enero de 2009</li>
            <li>8 líneas declaradas ante el SNCTel</li>
          </ul>
          <a class="research-btn" href="/lineas-de-investigacion">Ir a Líneas de investigación</a>
        </div>
      </div>
    </section>

    <section class="research-section research-section--tint">
      <h2>Ruta de Evaluación de Proyectos y Comité de Investigación</h2>
      <ol class="route">
        <li v-for="(step, index) in steps" :key="step.title">
          <button type="button" class="route__step" :class="{ 'is-active': activeStep === index }" @click="activeStep = index">
            <span>{{ String(index + 1).padStart(2, '0') }}</span>
            <strong>{{ step.title }}</strong>
          </button>
        </li>
      </ol>
      <article class="route__detail" aria-live="polite">
        <h3>{{ steps[activeStep].title }}</h3>
        <p>{{ steps[activeStep].text }}</p>
      </article>
    </section>

    <section class="research-section">
      <h2>Articulación con avales éticos externos</h2>
      <p class="research-lead">El IDCBIS no cuenta con un Comité de Ética en Investigación (CEI) propio. Cuando la naturaleza del estudio o la normativa aplicable requieran aval ético, el proyecto se articula con comités de ética externos acreditados o de las instituciones aliadas participantes.</p>
    </section>

    <section class="research-section research-section--tint">
      <div class="schedule-head">
        <h2>Cronograma de Sesiones del Comité de Investigación</h2>
        <button
          type="button"
          class="research-btn"
          :aria-expanded="scheduleOpen"
          aria-controls="gimttyc-cronograma"
          @click="scheduleOpen = !scheduleOpen"
        >
          {{ scheduleOpen ? 'Ocultar cronograma de sesiones' : 'Ver cronograma de sesiones' }}
        </button>
      </div>
      <div v-if="scheduleOpen" id="gimttyc-cronograma" class="schedule">
        <table>
          <caption class="sr-only">Seis sesiones ordinarias anuales del Comité de Investigación</caption>
          <thead>
            <tr>
              <th scope="col">Sesión</th>
              <th scope="col">Mes</th>
              <th scope="col">Fecha de sesión</th>
              <th scope="col">Fecha límite de radicación</th>
              <th scope="col">Acción</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="session in sessions" :key="session.month">
              <th scope="row">Sesión ordinaria</th>
              <td>{{ session.month }}</td>
              <td>Por confirmar</td>
              <td>Por confirmar</td>
              <td>
                <button type="button" class="research-btn" @click="openRadicar">Radicar protocolo</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <ResearchContactStrip />
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useResearchRequestModal } from '../../../composables/useResearchRequestModal'
import ResearchContactStrip from '../../research/ResearchContactStrip.vue'
import '../../../../css/research-pages.css'

defineProps({
  element: { type: Object, required: true },
  preview: { type: Boolean, default: false },
})
defineEmits(['click'])

const { openModal } = useResearchRequestModal()
const heroPhoto = '/img/Servicios Home/TE-AV-1200x800.png'
const directorPhoto = '/img/Lideres/Dr-Gustavo-Salguero-Director-IDCBIS-600x800.jpg'
const activeStep = ref(0)
const scheduleOpen = ref(false)

const openRadicar = () => openModal({ requestType: 'radicacion' })

const steps = [
  { title: 'Radicación de protocolo y carta de intención', text: 'Envío de la propuesta de investigación, resumen ejecutivo y soportes ante Gestión de la Investigación respetando las fechas límite del calendario de sesiones.' },
  { title: 'Viabilidad técnica y Comité de Investigación', text: 'Revisión de viabilidad operativa con la unidad o laboratorio correspondiente y evaluación científica y metodológica por el Comité de Investigación del IDCBIS.' },
  { title: 'Formalización de inicio y seguimiento', text: 'Emisión de concepto institucional, suscripción de acuerdo o convenio cuando aplique, acta de inicio y seguimiento periódico a hitos y productos CTI.' },
]

const sessions = [
  { month: 'Febrero' },
  { month: 'Abril' },
  { month: 'Junio' },
  { month: 'Agosto' },
  { month: 'Octubre' },
  { month: 'Diciembre' },
]
</script>

<style scoped>
.ficha { display: grid; grid-template-columns: 180px 1fr; gap: 1.6rem; align-items: center; background: #fff; border-radius: 22px; padding: 1.5rem 1.6rem; border: 1px solid rgba(11,79,108,.12); box-shadow: 0 8px 24px rgba(0,60,95,.04); }
.ficha__photo { width: 180px; height: 180px; object-fit: cover; border-radius: 50%; border: 4px solid #c4a140; }
.ficha h3 { margin: 0.25rem 0 0.35rem; color: #0b4f6c; font-size: 1.35rem; }
.ficha p { margin: 0 0 0.85rem; line-height: 1.6; }
.ficha__meta { display: flex; flex-wrap: wrap; gap: 0.5rem; padding: 0; margin: 0 0 1rem; list-style: none; }
.ficha__meta li { background: #e7f3f6; color: #005674; border-radius: 999px; padding: 0.4rem 0.8rem; font-weight: 700; }
.route { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem; list-style: none; padding: 0; margin: 0; }
.route__step { display: flex; flex-direction: column; align-items: flex-start; gap: 0.55rem; width: 100%; min-height: 108px; text-align: left; border: 1px solid #005674; background: #fff; border-radius: 16px; padding: 1rem 1.05rem; cursor: pointer; transition: background-color 0.18s ease, color 0.18s ease; }
.route__step:hover { background: #e7f3f6; }
.route__step span { display: inline-flex; width: 36px; height: 36px; align-items: center; justify-content: center; border-radius: 999px; background: #005674; color: #fff; font-weight: 800; }
.route__step strong { line-height: 1.35; }
.route__step.is-active { background: #005674; color: #fff; }
.route__step.is-active:hover { background: #003c5f; }
.route__step.is-active span { background: #c4a140; color: #003c5f; }
.route__detail { margin-top: 1.1rem; background: #fff; border-radius: 18px; padding: 1.25rem 1.35rem; border: 1px solid rgba(11,79,108,.12); }
.route__detail h3 { margin: 0 0 0.45rem; }
.route__detail p { margin: 0; line-height: 1.65; }
.schedule-head { display: flex; flex-wrap: wrap; gap: 1rem; align-items: center; justify-content: space-between; }
.schedule-head h2 { margin-bottom: 0; }
.schedule { overflow-x: auto; margin-top: 1.1rem; background: #fff; border-radius: 18px; border: 1px solid rgba(11,79,108,.12); }
table { width: 100%; border-collapse: collapse; }
th, td { padding: 0.9rem 1rem; text-align: left; border-bottom: 1px solid #d7e3e8; vertical-align: middle; }
thead th { background: #eef5f7; color: #003c5f; font-size: 0.92rem; }
tbody tr:last-child th, tbody tr:last-child td { border-bottom: 0; }
.research-btn:focus-visible, .route__step:focus-visible { outline: none; box-shadow: 0 0 0 3px rgba(0,86,116,.28); }
.sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0,0,0,0); }
@media (max-width: 800px) {
  .ficha, .route { grid-template-columns: 1fr; }
  .ficha__photo { margin: 0 auto; }
}
@media (prefers-reduced-motion: reduce) {
  .route__step { transition: none; }
}
</style>
