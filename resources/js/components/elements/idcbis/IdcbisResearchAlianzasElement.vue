<template>
  <div class="research-page" @click.stop="$emit('click', element)">
    <section class="research-hero">
      <img class="research-hero__photo" :src="heroPhoto" alt="" />
      <div class="research-hero__veil" aria-hidden="true"></div>
      <div class="research-hero__content">
        <p class="research-hero__eyebrow">Investigación y Formación · Alianzas</p>
        <h1>Alianzas y Cooperación Estratégica</h1>
        <p>Conectamos la ciencia, la tecnología y la innovación en salud desarrollada en Bogotá con redes académicas, hospitales, centros de investigación, industria y organismos internacionales para acelerar el impacto biomédico en pacientes y ciudadanía.</p>
        <div class="hero-actions">
          <button type="button" class="research-btn research-btn--gold" @click="openAlianza()">Postula una alianza o convenio</button>
          <a class="research-btn research-btn--ghost" href="#red-paises">Explorar red en 9 países</a>
        </div>
      </div>
    </section>

    <section class="stats">
      <article v-for="item in stats" :key="item.label">
        <strong>{{ item.value }}</strong>
        <span>{{ item.label }}</span>
      </article>
    </section>

    <section class="research-section">
      <h2>¿En qué colaboramos?</h2>
      <div class="card-grid">
        <article v-for="card in collaboration" :key="card.title" class="info-card">
          <h3>{{ card.title }}</h3>
          <p>{{ card.text }}</p>
        </article>
      </div>
    </section>

    <section id="red-paises" class="research-section research-section--tint">
      <h2>Mapa Interactivo de Cooperación IDCBIS (9 Países)</h2>
      <p class="research-lead">Seleccione un país en el mapa o en la barra inferior. Los arcos salen desde Bogotá y la ficha muestra el rol, los ejes y las instituciones aliadas.</p>
      <div class="filter-row" role="tablist" aria-label="Filtrar países por región">
        <button
          v-for="filter in regionFilters"
          :key="filter.id"
          type="button"
          class="filter-chip"
          :class="{ 'is-active': region === filter.id }"
          :aria-pressed="region === filter.id"
          @click="setRegion(filter.id)"
        >
          {{ filter.label }}
        </button>
      </div>
      <div class="map-layout">
        <ResearchWorldMap
          :countries="countries"
          :visible-countries="visibleCountries"
          :selected-id="selectedCountry.id"
          v-model:zoom="zoom"
          @select="selectCountryById"
          @reset="resetMap"
        />
        <aside class="country-card" aria-live="polite">
          <p class="research-kicker">{{ selectedCountry.regionLabel }}</p>
          <h3>{{ selectedCountry.name }}</h3>
          <p class="country-card__label">Rol</p>
          <p>{{ selectedCountry.role }}</p>
          <p class="country-card__label">Ejes de colaboración</p>
          <ul>
            <li v-for="axis in selectedCountry.axes" :key="axis">{{ axis }}</li>
          </ul>
          <p class="country-card__label">Instituciones aliadas destacadas</p>
          <ul v-if="selectedCountry.allies.length">
            <li v-for="ally in selectedCountry.allies" :key="ally">{{ ally }}</li>
          </ul>
          <p v-else>La cooperación con este país forma parte de la red de 9 países. Las instituciones se confirman con Gestión de la Investigación.</p>
          <button type="button" class="research-btn" @click="openAlianza(`Alianza con ${selectedCountry.name}`)">
            ¿Quieres construir una alianza con el IDCBIS?
          </button>
        </aside>
      </div>
      <div class="quick-row">
        <button
          v-for="country in visibleCountries"
          :key="`q-${country.id}`"
          type="button"
          class="quick-chip"
          :class="{ 'is-active': selectedCountry.id === country.id }"
          @click="selectCountry(country)"
        >
          {{ country.name }}
        </button>
      </div>
    </section>

    <section class="research-section">
      <p class="research-kicker">Transferencia Tecnológica</p>
      <h2>Del laboratorio al mercado</h2>
      <p class="research-lead">Transferimos tecnologías en salud mediante licencias, codesarrollo y alianzas, asegurando que llegue a quienes lo necesitan.</p>
      <button
        type="button"
        class="research-btn"
        :aria-expanded="catalogOpen"
        aria-controls="catalogo-tecnologias"
        @click="catalogOpen = !catalogOpen"
      >
        Tecnologías disponibles (11)
      </button>
      <div v-if="catalogOpen" id="catalogo-tecnologias" class="catalog">
        <label class="search">
          Buscar tecnología
          <input v-model.trim="query" type="search" placeholder="Ej. CAR-T, hidrogel, tejidos" />
        </label>
        <div class="card-grid">
          <article v-for="tech in filteredTechs" :key="tech.name" class="info-card">
            <h3>{{ tech.name }}</h3>
            <p>{{ tech.text }}</p>
            <button type="button" class="research-btn" @click="openAlianza(`Interés en ${tech.name}`)">Manifestar interés</button>
          </article>
        </div>
        <p v-if="!filteredTechs.length">No hay tecnologías que coincidan con la búsqueda.</p>
      </div>
    </section>

    <section class="research-section research-section--tint">
      <h2>Búsqueda de soluciones a la medida</h2>
      <p class="research-lead">Si busca una solución en terapias avanzadas, tejidos, medicina transfusional o diagnóstico, cuéntenos su necesidad y revisaremos qué desarrollos o capacidades del IDCBIS pueden responderla.</p>
      <div class="hero-actions">
        <button type="button" class="research-btn" @click="openAlianza('Búsqueda de soluciones a la medida')">Cuéntenos su necesidad</button>
        <a class="research-btn research-btn--ghost-dark" href="mailto:gestiondelainvestigacion@idcbis.org.co">Escribir al correo</a>
      </div>
    </section>

    <section class="research-section">
      <h2>Qué transferimos</h2>
      <div class="card-grid">
        <article v-for="card in transferCards" :key="card.title" class="info-card">
          <h3>{{ card.title }}</h3>
          <p>{{ card.text }}</p>
        </article>
      </div>
    </section>

    <section class="route-section">
      <img class="route-section__photo" :src="routePhoto" alt="" />
      <div class="route-section__veil" aria-hidden="true"></div>
      <div class="research-section route-section__content">
        <h2>Nuestra ruta de transferencia</h2>
        <p>Cada tecnología avanza por la ruta que requiere. Así sabemos dónde está, qué le falta y cuándo estará lista para un aliado.</p>
        <div class="progress" role="progressbar" :aria-valuenow="progress" aria-valuemin="0" aria-valuemax="100">
          <span :style="{ width: `${progress}%` }"></span>
        </div>
        <p>Avance: {{ progress }}%</p>
        <p class="path__end">INICIO · LABORATORIO</p>
        <div class="path" role="list">
          <button
            v-for="(phase, index) in phases"
            :key="phase.title"
            type="button"
            class="station"
            :class="{ 'is-active': currentPhase === index, 'is-done': index < currentPhase }"
            :aria-current="currentPhase === index ? 'step' : undefined"
            @click="currentPhase = index"
          >
            <span>{{ String(index + 1).padStart(2, '0') }}</span>
            <small>{{ phase.title }}</small>
          </button>
        </div>
        <p class="path__end">META · ALIADO / MERCADO</p>
        <article class="info-card route-card">
          <h3>Fase {{ String(currentPhase + 1).padStart(2, '0') }} · {{ phases[currentPhase].title }}</h3>
          <p>{{ phases[currentPhase].text }}</p>
        </article>
        <div class="hero-actions">
          <button type="button" class="research-btn research-btn--gold" :disabled="currentPhase === phases.length - 1" @click="currentPhase += 1">
            Avanzar a Fase {{ String(Math.min(currentPhase + 2, 8)).padStart(2, '0') }}
          </button>
          <button type="button" class="research-btn research-btn--ghost" @click="showAllPhases = !showAllPhases">
            {{ showAllPhases ? 'Ocultar lista de fases' : 'Desplegar todas las fases' }}
          </button>
        </div>
        <ol v-if="showAllPhases" class="phase-list">
          <li v-for="(phase, index) in phases" :key="`all-${phase.title}`">
            <button type="button" @click="currentPhase = index">{{ String(index + 1).padStart(2, '0') }} · {{ phase.title }}</button>
            <p>{{ phase.text }}</p>
          </li>
        </ol>
      </div>
    </section>

    <section class="research-section">
      <h2>Formas de participar</h2>
      <p class="research-lead">Buscamos socios que quieran llevar al mercado terapias, tejidos y tecnologías en salud desarrolladas en Bogotá, con respaldo científico y reglas claras.</p>
      <div class="card-grid">
        <button
          v-for="item in modalities"
          :key="item"
          type="button"
          class="info-card modality"
          @click="openAlianza(item)"
        >
          {{ item }}
        </button>
      </div>
      <div class="hero-actions">
        <button type="button" class="research-btn" @click="openAlianza()">Manifestar interés</button>
        <a class="research-btn research-btn--ghost-dark" href="mailto:gestiondelainvestigacion@idcbis.org.co">Escribir al correo</a>
      </div>
      <blockquote class="legal">
        “La información publicada es de carácter general y no constituye una oferta. Cualquier acuerdo con el IDCBIS se rige por su naturaleza jurídica, su política de propiedad intelectual y la normativa colombiana aplicable”.
      </blockquote>
    </section>

    <ResearchContactStrip request-type="alianza" />
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { useResearchRequestModal } from '../../../composables/useResearchRequestModal'
import ResearchContactStrip from '../../research/ResearchContactStrip.vue'
import ResearchWorldMap from '../../research/ResearchWorldMap.vue'
import { countries } from '../../../data/researchWorldMap'
import '../../../../css/research-pages.css'

defineProps({
  element: { type: Object, required: true },
  preview: { type: Boolean, default: false },
})
defineEmits(['click'])

const { openModal } = useResearchRequestModal()
const openAlianza = (detail = '') => openModal({ requestType: 'alianza', detail })
const heroPhoto = '/img/Servicios Home/BT-1200x800.png'
const routePhoto = '/img/Servicios Home/TE-AV-1200x800.png'

const stats = [
  { value: '9', label: 'Países — Con cooperación activa e histórica (América y Europa)' },
  { value: '+130', label: 'Acuerdos y alianzas gestionadas' },
  { value: '+50', label: 'Instituciones aliadas (academia, hospitales, ciencia e industria)' },
  { value: '4', label: 'Ejes estratégicos de articulación' },
]

const collaboration = [
  { title: 'Investigación, Desarrollo e Innovación (I+D+i)', text: 'Desarrollamos proyectos conjuntos en medicina regenerativa, terapias celulares avanzadas (como CAR-T y células mesenquimales), ingeniería tisular, genómica y vigilancia en salud pública junto a centros científicos y hospitales de alta complejidad.' },
  { title: 'Docencia-Servicio y Formación', text: 'Abrimos nuestros laboratorios y bancos biológicos como escenarios de práctica y rotación para estudiantes de pregrado, posgrado y estancias posdoctorales, formando a la próxima generación de científicos y profesionales de la salud.' },
  { title: 'Donación, Bancos y Trasplantes', text: 'Sumamos capacidades logísticas, técnicas y sociales con aerolíneas, fundaciones, clínicas y registros internacionales para promover la donación voluntaria de sangre, tejidos y células, facilitando el acceso oportuno a pacientes en todo el país.' },
  { title: 'Apropiación Social del Conocimiento', text: 'Trabajamos con museos de ciencia, observatorios y redes de periodismo científico para acercar el conocimiento biomédico a la ciudadanía, fomentar hábitos de vida saludable y construir cultura científica.' },
]

const regionFilters = [
  { id: 'all', label: 'Todos (9)' },
  { id: 'america', label: 'América (5)' },
  { id: 'europa', label: 'Europa (4)' },
]

const region = ref('all')
const zoom = ref(1)
const selectedCountry = ref(countries[0])
const visibleCountries = computed(() => region.value === 'all' ? countries : countries.filter((item) => item.region === region.value))

const selectCountry = (country) => {
  selectedCountry.value = country
}
const selectCountryById = (id) => {
  const country = countries.find((item) => item.id === id)
  if (country) selectCountry(country)
}
const setRegion = (nextRegion) => {
  region.value = nextRegion
  const visible = nextRegion === 'all' ? countries : countries.filter((item) => item.region === nextRegion)
  if (!visible.some((item) => item.id === selectedCountry.value.id)) {
    selectedCountry.value = visible[0]
  }
}
const resetMap = () => {
  zoom.value = 1
  selectedCountry.value = countries[0]
  region.value = 'all'
}

const catalogOpen = ref(false)
const query = ref('')
const technologies = [
  { name: 'Terapia CAR-T', text: 'Tratamiento para algunos tipos de cáncer de la sangre. Toma las defensas del propio paciente y las entrena para reconocer y atacar las células cancerígenas.' },
  { name: 'PCAT: apósito para heridas difíciles', text: 'Lámina muy delgada, parecida a una gasa, que se aplica sobre heridas que no sanan por su complejidad y ayuda a la piel a regenerarse de manera adecuada.' },
  { name: '3D Quyne: soporte para reparar hueso', text: 'Estructura hecha con impresión 3D que reemplaza pérdidas extensas de hueso. Mientras el cuerpo forma hueso nuevo, ella sirve de guía.' },
  { name: 'Hidrogeles de PVA', text: 'Materiales blandos que retienen agua, con una textura parecida a la de los tejidos del cuerpo. Sirven para curaciones y para otros usos médicos.' },
  { name: 'Hidrohyzca: liberación gradual de medicamentos', text: 'Gel con partículas diminutas que van liberando un medicamento gradualmente. Así el tratamiento dura más y se aplica menos veces.' },
  { name: 'Lisado plaquetario humano', text: 'Concentrado de factores naturales que se obtienen de las plaquetas de la sangre y ayudan a reparar tejidos. Se puede usar en cultivo de células, ortopedia y salud visual.' },
  { name: 'InmunoCEM: células para la regeneración', text: 'Células obtenidas del cordón umbilical que ayudan a calmar la inflamación y a reparar tejidos. Una de sus aplicaciones en estudio son las enfermedades de las articulaciones, como la artrosis de rodilla.' },
  { name: 'MatriAcel: matriz de tejido natural', text: 'Tejido humano limpio de células que conserva su estructura natural. Sirve de base para que el cuerpo regenere zonas dañadas, por ejemplo en úlceras crónicas.' },
  { name: 'POÏEMÏ: prueba de calidad para células madre', text: 'Prueba de laboratorio que mide la calidad de las células madre de la sangre antes de usarlas en un trasplante.' },
  { name: 'Unidad de Inmunohematología Avanzada', text: 'Hace pruebas genéticas de la sangre para encontrar donantes más compatibles. Esto protege especialmente a los pacientes que necesitan transfusiones frecuentes.' },
  { name: 'Vesículas extracelulares', text: 'Partículas que las células usan para comunicarse entre sí. Estudiamos cómo aprovecharlas en diferentes aplicaciones y futuras terapias.' },
]
const filteredTechs = computed(() => {
  const term = query.value.toLowerCase()
  if (!term) return technologies
  return technologies.filter((item) => `${item.name} ${item.text}`.toLowerCase().includes(term))
})

const transferCards = [
  { title: 'Tecnologías protegidas', text: 'Invenciones con solicitud o registro de propiedad intelectual, listas para licenciar.' },
  { title: 'Know-how y protocolos', text: 'Procesos de manufactura, cultivo celular y control de calidad validados en nuestras unidades.' },
  { title: 'Desarrollo a la medida', text: 'Investigación por contrato y codesarrollo de productos con empresas.' },
  { title: 'Servicios científicos especializados', text: 'Pruebas, caracterización y validación con infraestructura certificada. Certificaciones vigentes: ISO 30401:2018 en gestión del conocimiento; Buenas Prácticas INVIMA del Banco Distrital de Tejidos; certificación Fundación CAT del Banco Distrital de Sangre.' },
]

const phases = [
  { title: 'Generación e identificación', text: 'Detectamos resultados de investigación con potencial de uso o de mercado.' },
  { title: 'Evaluación y priorización', text: 'Medimos su nivel de madurez tecnológica (TRL), su novedad y su potencial comercial.' },
  { title: 'Protección', text: 'Definimos la mejor forma de proteger el conocimiento: patente, secreto empresarial, registro u otra figura.' },
  { title: 'Validación y desarrollo', text: 'Llevamos la tecnología a pruebas que reducen el riesgo para un futuro socio.' },
  { title: 'Estrategia de transferencia', text: 'Elegimos el camino: licencia, codesarrollo, spin-off o alianza.' },
  { title: 'Negociación y cierre', text: 'Acordamos con el socio las condiciones técnicas, legales y económicas.' },
  { title: 'Implementación y acompañamiento', text: 'Apoyamos la puesta en marcha con nuestro equipo científico.' },
  { title: 'Seguimiento y retroalimentación', text: 'Medimos resultados e impacto, y aprendemos para la siguiente tecnología.' },
]
const currentPhase = ref(0)
const showAllPhases = ref(false)
const progress = computed(() => Math.round(((currentPhase.value + 1) / phases.length) * 100))

const modalities = [
  'Licenciar una tecnología y producirla o comercializarla.',
  'Codesarrollar un producto con nuestro equipo científico.',
  'Cofinanciar el escalamiento de una tecnología hasta su llegada al mercado.',
  'Participar en una spin-off de base tecnológica.',
  'Patrocinar o donar a una línea de investigación de su interés.',
  'Desarrollo de capacidades tecnológicas.',
  'Servicios de producción.',
]
</script>

<style scoped>
.stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1rem; max-width: none; margin: -1.6rem 0 0; padding: 0 max(1.5rem, calc((100% - 1180px) / 2)); position: relative; z-index: 2; }
.stats article { background: #fff; border: 1px solid rgba(11,79,108,.12); border-radius: 18px; padding: 1.15rem 1.2rem; box-shadow: 0 10px 28px rgba(0,60,95,.08); }
.stats strong { display: block; color: #003c5f; font-size: 2rem; line-height: 1.1; }
.stats span { display: block; margin-top: 0.4rem; color: #24343a; line-height: 1.45; }
.stats article::before { content: ''; display: block; width: 2.2rem; height: 3px; background: #c4a140; margin-bottom: 0.7rem; border-radius: 999px; }
.map-layout { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(280px, 0.75fr); gap: 1.2rem; margin-top: 0.2rem; align-items: start; }
.country-card { position: sticky; top: 1.25rem; }
.country-card h3 { margin: 0 0 0.7rem; font-size: 1.35rem; }
.country-card__label { color: #005674; font-weight: 700; margin: 0.85rem 0 0.3rem; }
.country-card ul { margin: 0 0 0.4rem; padding-left: 1.15rem; }
.country-card li { margin: 0.2rem 0; line-height: 1.5; }
.country-card .research-btn { margin-top: 0.7rem; }
.catalog { margin-top: 1.15rem; }
.catalog .research-btn { margin-top: 0.35rem; }
.search { display: grid; gap: 0.4rem; margin-bottom: 1.1rem; font-weight: 700; max-width: 420px; }
.search input { width: 100%; min-width: 0; min-height: 44px; padding: 0.7rem 0.9rem; border: 1px solid #c5d0d6; border-radius: 10px; box-sizing: border-box; }
.route-section { position: relative; overflow: hidden; color: #fff; }
.route-section__photo { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
.route-section__veil { position: absolute; inset: 0; background: linear-gradient(180deg, rgba(11,79,108,.92), rgba(0,86,116,.94)); }
.route-section__content { position: relative; z-index: 1; }
.route-section h2, .route-section > .research-section > p { color: #fff; }
.progress { height: 10px; background: rgba(255,255,255,.25); border-radius: 999px; overflow: hidden; margin: 0.4rem 0 0.55rem; }
.progress span { display: block; height: 100%; background: #c4a140; }
.path { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 0.7rem; align-items: stretch; margin: 1.2rem 0; }
.path__track { display: none; }
.path__end { font-weight: 800; color: #c4a140; margin: 0.2rem 0 0.7rem; letter-spacing: 0.04em; font-size: 0.82rem; }
.station { min-height: 88px; border-radius: 14px; border: 1px solid rgba(255,255,255,.7); background: rgba(255,255,255,.12); color: #fff; padding: 0.75rem 0.8rem; cursor: pointer; text-align: left; }
.station:hover { background: rgba(255,255,255,.22); }
.station span { display: block; font-weight: 800; margin-bottom: 0.3rem; }
.station small { display: block; font-size: 0.86rem; line-height: 1.35; }
.station.is-active, .station.is-done { background: #c4a140; color: #003c5f; border-color: #c4a140; }
.route-card { margin-top: 0.4rem; }
.route-card h3, .route-card p { color: #0b4f6c; }
.phase-list { padding-left: 0; list-style: none; margin: 1rem 0 0; display: grid; gap: 0.7rem; }
.phase-list li { background: rgba(255,255,255,.1); border-radius: 12px; padding: 0.7rem 0.9rem; }
.phase-list button { background: none; border: 0; color: #fff; font-weight: 700; cursor: pointer; min-height: 44px; text-align: left; }
.phase-list p { color: #fff; margin: 0; }
.modality { text-align: left; cursor: pointer; font: inherit; min-height: 88px; }
.modality:hover { border-color: #005674; background: #f4fafb; }
.legal { margin-top: 1.6rem; padding: 1.1rem 1.2rem; border-left: 4px solid #c4a140; background: #fff; line-height: 1.65; }
.search input:focus-visible, .station:focus-visible, .modality:focus-visible { outline: none; box-shadow: 0 0 0 3px rgba(0,86,116,.28); }
#red-paises { scroll-margin-top: 1.25rem; }
@media (max-width: 900px) {
  .stats, .map-layout { grid-template-columns: 1fr; }
  .stats { margin-top: 1rem; }
  .country-card { position: static; }
  .path { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
</style>
