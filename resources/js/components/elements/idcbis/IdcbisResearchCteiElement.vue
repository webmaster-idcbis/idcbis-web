<template>
  <div class="research-page" @click.stop="$emit('click', element)">
    <section class="research-hero">
      <img class="research-hero__photo" :src="heroPhoto" alt="" />
      <div class="research-hero__veil" aria-hidden="true"></div>
      <div class="research-hero__content">
        <p class="research-hero__eyebrow">Investigación y Formación · Ecosistema Distrital de CTI en Salud</p>
        <h1>IDCBIS como actor del Ecosistema CTeI</h1>
        <p>El ecosistema de Ciencia, Tecnología e Innovación (CTeI) es la red de personas e instituciones que producen conocimiento, lo convierten en soluciones y lo ponen al servicio de la sociedad. Lo forman universidades, centros de investigación, empresas, hospitales, entidades públicas, financiadores y la ciudadanía.</p>
        <p>El IDCBIS comprende que para lograr innovaciones de impacto en salud requiere articularse con los demás actores del ecosistema: la academia, que forma talento y genera conocimiento; las empresas, que llevan las soluciones al mercado; el Estado, que orienta y financia, y la sociedad, que es la razón de ser de su trabajo. Por eso construye alianzas que permitan que lo que nace en sus laboratorios pueda llegar a la ciudadanía.</p>
      </div>
    </section>

    <section class="research-section">
      <h2>Articulación Cuádruple Hélice</h2>
      <div class="helix-grid">
        <article v-for="item in helix" :key="item.title" class="helix-card">
          <p class="helix-card__index">{{ item.index }}</p>
          <h3>{{ item.title }}</h3>
          <p>{{ item.text }}</p>
        </article>
      </div>
    </section>

    <section class="research-section research-section--tint">
      <h2>En el Ecosistema, aquí está el IDCBIS</h2>
      <p class="research-lead">Seleccione un filtro o un sector de la rueda. El panel muestra el rol del actor y su articulación con el IDCBIS.</p>
      <div class="filter-row" role="tablist" aria-label="Filtrar diagrama del ecosistema">
        <button
          v-for="filter in filters"
          :key="filter.id"
          type="button"
          class="filter-chip"
          :class="{ 'is-active': activeFilter === filter.id }"
          :aria-pressed="activeFilter === filter.id"
          @click="setFilter(filter.id)"
        >
          {{ filter.label }}
        </button>
      </div>
      <div class="diagram-layout">
        <ResearchCteiWheel
          :nodes="nodes"
          :selected-id="selected.id"
          :filter="activeFilter"
          @select="selectById"
        />
        <aside class="diagram-panel" aria-live="polite">
          <p class="diagram-panel__kicker">{{ selected.kicker }}</p>
          <h3>{{ selected.name }}</h3>
          <p class="diagram-panel__label">Rol en el Ecosistema Distrital de CTI</p>
          <p>{{ selected.role }}</p>
          <p class="diagram-panel__label">Articulación con el IDCBIS</p>
          <p>{{ selected.articulation }}</p>
          <button type="button" class="research-btn" @click="openModal({ requestType: 'consulta', detail: `Articulación con ${selected.name}` })">
            Articularse con nosotros
          </button>
        </aside>
      </div>
      <div class="quick-row" aria-label="Acceso rápido a actores del ecosistema">
        <button
          v-for="node in nodes"
          :key="`q-${node.id}`"
          type="button"
          class="quick-chip"
          :class="{ 'is-active': selected.id === node.id }"
          @click="selectNode(node)"
        >
          {{ node.short }}
        </button>
      </div>
    </section>

    <section class="research-section">
      <p class="research-kicker">Centro de Investigación Reconocido · MinCiencias</p>
      <h2>Del conocimiento a la tecnología, y de la tecnología al paciente</h2>
      <p class="research-lead">El IDCBIS está reconocido como centro de investigación y trabaja para conectar los cuatro eslabones, del conocimiento a la tecnología, y de la tecnología al paciente.</p>
      <p class="research-lead">El Instituto Distrital de Ciencia, Biotecnología e Innovación en Salud (IDCBIS) es un centro de investigación reconocido por el Ministerio de Ciencia, Tecnología e Innovación, vinculado al sector salud del Distrito Capital. Integramos en un mismo lugar la investigación, el desarrollo tecnológico y la producción de insumos biológicos con estándares de calidad.</p>
      <p class="research-lead">Esa combinación nos permite hacer algo poco común en la región: llevar una idea desde el laboratorio hasta su uso real en pacientes, con la infraestructura y los equipos que cada etapa exige.</p>
      <ol class="chain">
        <li v-for="(step, index) in chain" :key="step.title">
          <span>{{ String(index + 1).padStart(2, '0') }}</span>
          <h3>{{ step.title }}</h3>
          <p>{{ step.text }}</p>
        </li>
      </ol>
    </section>

    <section class="research-section research-section--tint">
      <h2>Cómo participamos en el ecosistema</h2>
      <div class="photo-grid">
        <article v-for="card in participation" :key="card.title" class="photo-card">
          <img :src="card.image" :alt="card.alt" />
          <h3>{{ card.title }}</h3>
          <p>{{ card.text }}</p>
        </article>
      </div>
    </section>

    <section class="research-cta">
      <h2>¿Tiene un reto en salud, quiere invertir o hacer parte del mundo de la biotecnología?</h2>
      <p>Cuéntenos qué busca y creemos juntos la próxima innovación en salud.</p>
      <div class="research-cta__actions">
        <button type="button" class="research-btn research-btn--gold" @click="openModal({ requestType: 'consulta' })">Cuéntenos qué busca</button>
        <a class="research-btn research-btn--ghost" href="mailto:gestiondelainvestigacion@idcbis.org.co">Escribir al correo</a>
      </div>
    </section>

    <ResearchContactStrip />
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useResearchRequestModal } from '../../../composables/useResearchRequestModal'
import ResearchContactStrip from '../../research/ResearchContactStrip.vue'
import ResearchCteiWheel from '../../research/ResearchCteiWheel.vue'
import '../../../../css/research-pages.css'

defineProps({
  element: { type: Object, required: true },
  preview: { type: Boolean, default: false },
})
defineEmits(['click'])

const { openModal } = useResearchRequestModal()
const heroPhoto = '/img/Servicios Home/Bienestar-Charlas-Investigacion-1200x800.png'

const helix = [
  { index: '01', title: 'Academia', text: 'Talento y conocimiento' },
  { index: '02', title: 'Empresas', text: 'Soluciones al mercado' },
  { index: '03', title: 'Estado', text: 'Orienta y financia' },
  { index: '04', title: 'Sociedad', text: 'Razón de ser' },
]

const filters = [
  { id: 'all', label: 'Todo el esquema' },
  { id: 'nucleo', label: 'Núcleo Distrital' },
  { id: 'externos', label: 'Actores Externos' },
  { id: 'anillos', label: 'Anillos Misionales' },
]

const nodes = [
  { id: 'idcbis', group: 'nucleo', short: 'IDCBIS', name: 'Aquí está el IDCBIS', kicker: 'Núcleo Distrital', role: 'Centro de investigación del Distrito que integra investigación, desarrollo tecnológico y producción de insumos biológicos.', articulation: 'Es el actor desde el cual se articulan proyectos, formación, transferencia y servicios científicos.' },
  { id: 'sds', group: 'nucleo', short: 'SDS-FFDS', name: 'Secretaría Distrital de Salud - FFDS', kicker: 'Nodo central', role: 'Orienta la política de salud del Distrito y articula el ecosistema de CTI en salud.', articulation: 'Define prioridades sanitarias y acompaña la investigación traslacional del IDCBIS.' },
  { id: 'gob', group: 'anillos', short: 'Gobernanza', name: 'Gobernanza en CTI', kicker: 'Anillo misional', role: 'Ordena reglas, prioridades y coordinación entre actores del ecosistema.', articulation: 'El IDCBIS alinea su gestión de investigación con la gobernanza distrital de CTI.' },
  { id: 'con', group: 'anillos', short: 'Conocimiento', name: 'Generación de conocimiento', kicker: 'Anillo misional', role: 'Produce evidencia científica para resolver problemas de salud.', articulation: 'El GIMTTyC desarrolla investigación básica y aplicada en medicina transfusional, tisular y celular.' },
  { id: 'inn', group: 'anillos', short: 'Innovación', name: 'Innovación y desarrollo tecnológico', kicker: 'Anillo misional', role: 'Convierte resultados en prototipos, productos y servicios.', articulation: 'El IDCBIS escala desarrollos en terapias avanzadas, tejidos y diagnóstico.' },
  { id: 'cap', group: 'anillos', short: 'Capacidades', name: 'Fortalecimiento de capacidades', kicker: 'Anillo misional', role: 'Forma talento y fortalece infraestructura científica.', articulation: 'El Instituto abre laboratorios y bancos como escenarios de formación e investigación.' },
  { id: 'asc', group: 'anillos', short: 'Apropiación', name: 'Apropiación Social del Conocimiento', kicker: 'Anillo misional', role: 'Acerca el conocimiento biomédico a la ciudadanía.', articulation: 'El IDCBIS divulga ciencia y construye cultura científica con aliados sociales.' },
  { id: 'ud', group: 'externos', short: 'U. Distrital', name: 'Universidad Distrital Francisco José de Caldas', kicker: 'Actor externo', role: 'Institución de educación superior del Distrito que forma talento y desarrolla investigación.', articulation: 'Integra la Red Pública Distrital de Investigación en Salud junto al IDCBIS.' },
  { id: 'norte', group: 'externos', short: 'Subred Norte', name: 'Subred Integrada de Servicios de Salud Norte E.S.E.', kicker: 'Actor externo', role: 'Prestador público que acerca la investigación a escenarios asistenciales del norte de Bogotá.', articulation: 'El IDCBIS estableció agendas de trabajo con las Subredes para investigación traslacional e innovación.' },
  { id: 'sur', group: 'externos', short: 'Subred Sur', name: 'Subred Integrada de Servicios de Salud Sur E.S.E.', kicker: 'Actor externo', role: 'Prestador público del sur de Bogotá, integrante de la red distrital de investigación.', articulation: 'Articula necesidades clínicas y el uso de componentes sanguíneos, tejidos y terapias.' },
  { id: 'centro', group: 'externos', short: 'Subred C.O.', name: 'Subred Integrada de Servicios de Salud Centro Oriente E.S.E.', kicker: 'Actor externo', role: 'Prestador público del centro-oriente de la ciudad.', articulation: 'Conecta la atención hospitalaria con proyectos e innovación del IDCBIS.' },
  { id: 'surocc', group: 'externos', short: 'Subred S.O.', name: 'Subred Integrada de Servicios de Salud Sur Occidente E.S.E.', kicker: 'Actor externo', role: 'Prestador público del sur-occidente de Bogotá.', articulation: 'Hace parte de la Red Pública Distrital de Investigación en Salud y de las agendas de trabajo con el IDCBIS.' },
  { id: 'ssp', group: 'externos', short: 'Salud Pública', name: 'Subsecretaría de Salud Pública', kicker: 'Actor externo', role: 'Orienta la vigilancia y la salud pública del Distrito.', articulation: 'El IDCBIS articula investigación y vigilancia con la Subsecretaría y el Laboratorio de Salud Pública.' },
  { id: 'cdeis', group: 'externos', short: 'CDEIS', name: 'Centro de Educación e Investigación en Salud (CDEIS)', kicker: 'Actor externo', role: 'Centro de la Secretaría Distrital de Salud para educación e investigación en salud.', articulation: 'Participó con el IDCBIS en la ruta de fortalecimiento de capacidades de investigación, desarrollo e innovación en salud.' },
]

const selected = ref(nodes[0])
const activeFilter = ref('all')

const selectNode = (node) => {
  selected.value = node
  if (activeFilter.value !== 'all' && node.group !== activeFilter.value && node.id !== 'idcbis') {
    activeFilter.value = 'all'
  }
}

const selectById = (id) => {
  const node = nodes.find((item) => item.id === id)
  if (node) selectNode(node)
}

const setFilter = (filterId) => {
  activeFilter.value = filterId
  if (filterId === 'all') return
  if (selected.value.group !== filterId && selected.value.id !== 'idcbis') {
    selected.value = nodes.find((node) => node.group === filterId) || nodes[0]
  }
}

const chain = [
  { title: 'Generación de Conocimiento', text: 'Investigación básica y aplicada en salud.' },
  { title: 'Desarrollo Tecnológico', text: 'Prototipos, escalamiento y validación.' },
  { title: 'Producción de Insumos Biológicos', text: 'Infraestructura regulada con estándares de calidad.' },
  { title: 'Uso Real en Pacientes y Ciudadanía', text: 'Impacto directo en la salud pública de Bogotá y el país.' },
]

const participation = [
  { title: 'Generamos conocimiento', text: 'Proyectos de investigación propios y en cooperación.', image: '/img/Servicios Home/Bienestar-Charlas-Investigacion-1200x800.png', alt: 'Espacio de investigación y divulgación científica del IDCBIS' },
  { title: 'Desarrollamos tecnología', text: 'Prototipos y productos validados en entorno real.', image: '/img/Servicios Home/TE-AV-1200x800.png', alt: 'Unidad de terapias avanzadas del IDCBIS' },
  { title: 'Formamos talento', text: 'Prácticas formativas, pasantías, estancias de investigación, dirección de tesis de pregrado, maestría y doctorado.', image: '/img/Servicios Home/DC-1200x800.png', alt: 'Escenario de formación científica del IDCBIS' },
  { title: 'Transferimos a la sociedad y al mercado', text: 'Licencias, codesarrollo y servicios científicos.', image: '/img/Servicios Home/BT-1200x800.png', alt: 'Banco Distrital de Tejidos del IDCBIS' },
]
</script>

<style scoped>
.helix-card { min-height: 148px; }
.helix-card__index { color: #005674; font-weight: 800; margin: 0 0 0.35rem; letter-spacing: 0.04em; }
.diagram-layout { display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(280px, 0.85fr); gap: 1.4rem; align-items: start; }
.diagram-panel { position: sticky; top: 1.25rem; }
.diagram-panel__kicker { color: #005674; font-weight: 700; margin: 0 0 0.4rem; letter-spacing: 0.04em; text-transform: uppercase; font-size: 0.78rem; }
.diagram-panel__label { color: #005674; font-weight: 700; margin: 0.85rem 0 0.3rem; }
.diagram-panel .research-btn { margin-top: 0.4rem; }
.chain { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1rem; list-style: none; padding: 0; margin: 1.4rem 0 0; }
.chain li { background: #fff; border-radius: 18px; padding: 1.15rem; border: 1px solid rgba(11, 79, 108, 0.12); border-top: 4px solid #008996; min-height: 168px; }
.chain span { color: #005674; font-weight: 800; }
.chain h3 { margin: 0.35rem 0 0.4rem; }
.chain p { margin: 0; line-height: 1.6; }
.photo-card { padding: 0.85rem 0.85rem 1.15rem; }
.photo-card img { width: 100%; height: 168px; object-fit: cover; border-radius: 14px; margin-bottom: 0.9rem; }
.photo-card h3, .photo-card p { padding: 0 0.35rem; }
@media (max-width: 900px) {
  .diagram-layout, .chain { grid-template-columns: 1fr; }
  .diagram-panel { position: static; }
}
</style>
