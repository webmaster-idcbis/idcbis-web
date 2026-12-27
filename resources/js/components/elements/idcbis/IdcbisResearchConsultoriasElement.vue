<template>
  <div class="research-page" @click.stop="$emit('click', element)">
    <section class="research-hero">
      <img class="research-hero__photo" :src="heroPhoto" alt="" />
      <div class="research-hero__veil" aria-hidden="true"></div>
      <div class="research-hero__content">
        <p class="research-hero__eyebrow">Investigación y Formación · Consultorías</p>
        <h1>¿Necesitas asesoría especializada?</h1>
        <p>Si eres una persona natural (profesional, estudiante o investigador) o representas una institución interesada en profundizar en un tema específico o aprender de la experiencia técnica de alguna de nuestras áreas, ponemos a tu disposición nuestro servicio de consultorías a la medida.</p>
        <a class="research-btn research-btn--gold" href="#consultoria-formulario">Solicita tu consultoría a la medida</a>
      </div>
    </section>

    <section class="research-section intro-grid">
      <div>
        <h2>Cuéntanos tu necesidad</h2>
        <p>Cuéntanos tu necesidad y nuestro equipo te contactará para definir el alcance, la intensidad, la duración y el valor de la consultoría.</p>
        <p>Canal directo: <a href="mailto:gestiondelainvestigacion@idcbis.org.co">gestiondelainvestigacion@idcbis.org.co</a></p>
      </div>
      <a
        class="pay-card"
        :href="paymentsUrl"
        target="_blank"
        rel="noopener noreferrer"
      >
        <span>Pagos en Línea · Consultorías</span>
        <strong>Pagos en Línea IDCBIS</strong>
        <em>Abrir micrositio oficial de pagos</em>
      </a>
    </section>

    <section id="consultoria-formulario" class="research-section">
      <h2>Solicita tu consultoría a la medida</h2>
      <p v-if="status === 'success'" class="form-ok" role="status">{{ successMessage }}</p>
      <p v-else-if="status === 'error'" class="form-err" role="alert">{{ errorMessage }}</p>

      <form v-if="status !== 'success'" class="consult-form" novalidate @submit.prevent="submit">
        <label>
          Nombre completo *
          <input v-model.trim="form.nombre" type="text" required autocomplete="name" />
        </label>
        <label>
          Tipo de contacto *
          <select v-model="form.tipo" required>
            <option value="persona">Persona natural</option>
            <option value="institucion">Institución u organización</option>
          </select>
        </label>
        <label v-if="form.tipo === 'institucion'">
          Entidad u organización *
          <input v-model.trim="form.entidad" type="text" required autocomplete="organization" />
        </label>
        <label>
          Correo electrónico *
          <input v-model.trim="form.email" type="email" required autocomplete="email" />
        </label>
        <label>
          Teléfono/WhatsApp
          <input v-model.trim="form.telefono" type="tel" autocomplete="tel" />
        </label>
        <label class="consult-form__full">
          Área o temática de interés *
          <select v-model="form.area" required>
            <option value="" disabled>Seleccione un área</option>
            <option v-for="area in areas" :key="area" :value="area">{{ area }}</option>
          </select>
        </label>
        <label class="consult-form__full">
          Descripción de la necesidad *
          <textarea v-model="form.mensaje" rows="5" maxlength="500" required></textarea>
          <span class="counter">{{ form.mensaje.length }}/500</span>
        </label>
        <label class="check consult-form__full">
          <input v-model="form.autorizacion" type="checkbox" />
          <span>Autorizo el tratamiento de mis datos personales de acuerdo con la Ley 1581 de 2012. *</span>
        </label>
        <p v-if="acceptedAt" class="stamp consult-form__full">Fecha y hora de aceptación: {{ acceptedAt }}</p>
        <div class="actions consult-form__full">
          <button type="submit" class="research-btn" :disabled="!form.autorizacion || sending">
            {{ sending ? 'Enviando…' : 'Enviar solicitud' }}
          </button>
          <a class="research-btn research-btn--ghost-dark" :href="mailtoHref">Abrir en el cliente de correo</a>
        </div>
      </form>
    </section>

    <ResearchContactStrip />
  </div>
</template>

<script setup>
import { computed, reactive, ref, watch } from 'vue'
import axios from 'axios'
import ResearchContactStrip from '../../research/ResearchContactStrip.vue'
import '../../../../css/research-pages.css'

const props = defineProps({
  element: { type: Object, required: true },
  preview: { type: Boolean, default: false },
})
defineEmits(['click'])

const heroPhoto = '/img/Servicios Home/DC-1200x800.png'
const paymentsUrl = computed(() => props.element.paymentsUrl || 'https://micrositios.avalpaycenter.com/idcbis-ma')

const areas = [
  'Terapias avanzadas (terapia celular y génica)',
  'Ingeniería de tejidos y medicina regenerativa',
  'Productos biofarmacéuticos',
  'Hematopoyesis y células progenitoras',
  'Medicina transfusional e inmunohematología avanzada',
  'Apropiación social de la ciencia',
  'Neurociencias',
  'Otra área o temática',
]

const form = reactive({
  nombre: '',
  tipo: 'persona',
  entidad: '',
  email: '',
  telefono: '',
  area: '',
  mensaje: '',
  autorizacion: false,
})

const sending = ref(false)
const status = ref('idle')
const errorMessage = ref('')
const successMessage = ref('')
const acceptedAt = ref('')

const stamp = () => new Intl.DateTimeFormat('es-CO', {
  timeZone: 'America/Bogota',
  dateStyle: 'short',
  timeStyle: 'medium',
}).format(new Date())

watch(() => form.autorizacion, (checked) => {
  acceptedAt.value = checked ? `${stamp()} (hora Colombia)` : ''
})

watch(() => form.mensaje, (value) => {
  if (value.length > 500) form.mensaje = value.slice(0, 500)
})

const mailtoHref = computed(() => {
  const body = [
    'Solicitud de consultoría a la medida',
    `Nombre: ${form.nombre}`,
    `Tipo de contacto: ${form.tipo === 'institucion' ? 'Institución u organización' : 'Persona natural'}`,
    form.entidad ? `Entidad: ${form.entidad}` : '',
    `Correo: ${form.email}`,
    form.telefono ? `Teléfono/WhatsApp: ${form.telefono}` : '',
    `Área: ${form.area}`,
    `Autorización Ley 1581: ${form.autorizacion ? 'sí' : 'no'}`,
    acceptedAt.value ? `Fecha y hora de aceptación: ${acceptedAt.value}` : '',
    '',
    form.mensaje,
  ].filter(Boolean).join('\n')

  return `mailto:gestiondelainvestigacion@idcbis.org.co?subject=${encodeURIComponent('Consultoría a la medida')}&body=${encodeURIComponent(body)}`
})

const submit = async () => {
  if (!form.autorizacion) return
  if (!form.nombre || !form.email || !form.area || !form.mensaje || (form.tipo === 'institucion' && !form.entidad)) {
    status.value = 'error'
    errorMessage.value = 'Complete los campos obligatorios de la consultoría.'
    return
  }

  sending.value = true
  status.value = 'idle'

  try {
    const response = await axios.post('/api/contact', {
      nombre: form.nombre,
      email: form.email,
      asunto: `Consultoría: ${form.area}`,
      mensaje: [
        `Tipo de contacto: ${form.tipo === 'institucion' ? 'Institución u organización' : 'Persona natural'}`,
        form.entidad ? `Entidad: ${form.entidad}` : '',
        form.telefono ? `Teléfono/WhatsApp: ${form.telefono}` : '',
        `Área o temática: ${form.area}`,
        'Autorización Ley 1581: sí',
        `Fecha y hora de aceptación: ${acceptedAt.value}`,
        '',
        form.mensaje,
      ].filter(Boolean).join('\n'),
    })
    successMessage.value = response.data?.message || 'Su solicitud de consultoría fue enviada correctamente.'
    status.value = 'success'
  } catch (error) {
    status.value = 'error'
    errorMessage.value = error.response?.data?.message || 'No fue posible enviar la solicitud. Puede abrirla en el cliente de correo.'
  } finally {
    sending.value = false
  }
}
</script>

<style scoped>
.intro-grid { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 1.4rem; align-items: stretch; }
.intro-grid p { line-height: 1.7; }
.pay-card { display: grid; gap: 0.45rem; align-content: center; min-height: 188px; padding: 1.6rem; border-radius: 20px; background: linear-gradient(135deg, #003c5f, #005674 55%, #008996); color: #fff; text-decoration: none; box-shadow: 0 10px 28px rgba(0, 60, 95, 0.16); }
.pay-card:hover { filter: brightness(1.05); }
.pay-card span { color: #c4a140; font-weight: 700; letter-spacing: 0.03em; }
.pay-card strong { font-size: 1.45rem; }
.pay-card em { font-style: normal; opacity: 0.92; }
.consult-form { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem 1.1rem; background: #fff; padding: 1.5rem; border-radius: 20px; border: 1px solid rgba(11,79,108,.12); box-shadow: 0 8px 24px rgba(0,60,95,.04); max-width: 920px; min-width: 0; }
.consult-form label { display: grid; gap: 0.4rem; font-weight: 600; min-width: 0; }
.consult-form__full { grid-column: 1 / -1; }
.consult-form input, .consult-form select, .consult-form textarea { width: 100%; min-width: 0; min-height: 44px; padding: 0.7rem 0.9rem; border: 1px solid #c5d0d6; border-radius: 10px; font: inherit; background: #fff; box-sizing: border-box; }
.consult-form textarea { min-height: 132px; resize: vertical; }
.check { display: flex !important; align-items: flex-start; gap: 0.7rem; font-weight: 500 !important; }
.check input { width: 1.2rem; min-height: 1.2rem; margin-top: 0.2rem; accent-color: #005674; }
.counter, .stamp { color: #546e7a; font-weight: 500; }
.counter { justify-self: end; }
.actions { display: flex; flex-wrap: wrap; gap: 0.75rem; }
.research-btn:focus-visible, .pay-card:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible { outline: none; box-shadow: 0 0 0 3px rgba(0,86,116,.28); }
.form-ok, .form-err { padding: 0.9rem 1rem; border-radius: 10px; max-width: 920px; }
.form-ok { background: #e8f5e9; color: #1b5e20; }
.form-err { background: #ffebee; color: #b71c1c; }
.research-section a { color: #005674; }
#consultoria-formulario { scroll-margin-top: 1.5rem; }
@media (max-width: 800px) {
  .intro-grid, .consult-form { grid-template-columns: 1fr; }
}
</style>
