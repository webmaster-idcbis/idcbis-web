<template>
  <Teleport to="body">
    <div
      v-if="state.open"
      class="research-modal"
      @keydown.esc="close"
    >
      <div class="research-modal__backdrop" @click="close"></div>
      <div
        ref="dialogRef"
        class="research-modal__dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="research-modal-title"
      >
        <header class="research-modal__header">
          <h2 id="research-modal-title">Solicitud a Gestión de la Investigación</h2>
          <button type="button" class="research-modal__close" aria-label="Cerrar formulario" @click="close">
            ×
          </button>
        </header>

        <p v-if="status === 'success'" class="research-modal__ok" role="status">
          {{ successMessage }}
        </p>
        <p v-else-if="status === 'error'" class="research-modal__err" role="alert">
          {{ errorMessage }}
        </p>

        <form v-if="status !== 'success'" class="research-modal__form" novalidate @submit.prevent="submit">
          <label>
            Tipo de solicitud
            <select v-model="form.tipo" required>
              <option v-for="item in types" :key="item.value" :value="item.value">{{ item.label }}</option>
            </select>
          </label>
          <label>
            Nombre completo *
            <input v-model.trim="form.nombre" type="text" required autocomplete="name" />
          </label>
          <label>
            Institución / Empresa / Universidad
            <input v-model.trim="form.institucion" type="text" autocomplete="organization" />
          </label>
          <label>
            Correo electrónico *
            <input v-model.trim="form.email" type="email" required autocomplete="email" />
          </label>
          <label>
            Teléfono de contacto
            <input v-model.trim="form.telefono" type="tel" autocomplete="tel" />
          </label>
          <label>
            Descripción de la solicitud *
            <textarea v-model.trim="form.mensaje" rows="4" required></textarea>
          </label>
          <label class="research-modal__check">
            <input v-model="form.autorizacion" type="checkbox" />
            <span>Autorizo el tratamiento de mis datos personales de acuerdo con la Ley 1581 de 2012. *</span>
          </label>
          <p v-if="acceptedAt" class="research-modal__stamp">Fecha y hora de aceptación: {{ acceptedAt }}</p>
          <div class="research-modal__actions">
            <button type="submit" class="research-btn research-btn--primary" :disabled="!form.autorizacion || sending">
              {{ sending ? 'Enviando…' : 'Enviar solicitud' }}
            </button>
            <a class="research-btn research-btn--ghost" :href="mailtoHref">Abrir en el cliente de correo</a>
          </div>
        </form>
      </div>
    </div>
  </Teleport>
</template>

<script setup>
import { computed, nextTick, onUnmounted, reactive, ref, watch } from 'vue'
import axios from 'axios'
import { RESEARCH_REQUEST_TYPES, useResearchRequestModal } from '../../composables/useResearchRequestModal'

const { state, closeModal } = useResearchRequestModal()
const types = RESEARCH_REQUEST_TYPES
const dialogRef = ref(null)
const sending = ref(false)
const status = ref('idle')
const errorMessage = ref('')
const successMessage = ref('')
const acceptedAt = ref('')

const form = reactive({
  tipo: 'consulta',
  nombre: '',
  institucion: '',
  email: '',
  telefono: '',
  mensaje: '',
  autorizacion: false,
})

const typeLabel = computed(() => types.find((item) => item.value === form.tipo)?.label || 'Consulta general')

const mailtoHref = computed(() => {
  const body = [
    `Tipo: ${typeLabel.value}`,
    `Nombre: ${form.nombre}`,
    `Institución: ${form.institucion}`,
    `Correo: ${form.email}`,
    `Teléfono: ${form.telefono}`,
    `Autorización Ley 1581: ${form.autorizacion ? 'sí' : 'no'}`,
    acceptedAt.value ? `Fecha y hora de aceptación: ${acceptedAt.value}` : '',
    '',
    form.mensaje,
  ].filter(Boolean).join('\n')

  return `mailto:gestiondelainvestigacion@idcbis.org.co?subject=${encodeURIComponent(typeLabel.value)}&body=${encodeURIComponent(body)}`
})

const stamp = () => new Intl.DateTimeFormat('es-CO', {
  timeZone: 'America/Bogota',
  dateStyle: 'short',
  timeStyle: 'medium',
}).format(new Date())

const resetForm = () => {
  form.tipo = state.requestType || 'consulta'
  form.nombre = ''
  form.institucion = ''
  form.email = ''
  form.telefono = ''
  form.mensaje = state.detail || ''
  form.autorizacion = false
  status.value = 'idle'
  errorMessage.value = ''
  successMessage.value = ''
  acceptedAt.value = ''
}

const close = () => {
  closeModal()
}

watch(() => state.open, async (open) => {
  document.body.style.overflow = open ? 'hidden' : ''
  if (!open) return
  resetForm()
  await nextTick()
  dialogRef.value?.querySelector('select, input, button')?.focus()
})

onUnmounted(() => {
  document.body.style.overflow = ''
})

watch(() => form.autorizacion, (checked) => {
  acceptedAt.value = checked ? `${stamp()} (hora Colombia)` : ''
})

const submit = async () => {
  if (!form.autorizacion) return
  if (!form.nombre || !form.email || !form.mensaje) {
    status.value = 'error'
    errorMessage.value = 'Complete nombre, correo y descripción de la solicitud.'
    return
  }

  sending.value = true
  status.value = 'idle'

  const payload = {
    nombre: form.nombre,
    email: form.email,
    asunto: typeLabel.value,
    mensaje: [
      `Tipo de solicitud: ${typeLabel.value}`,
      form.institucion ? `Institución: ${form.institucion}` : '',
      form.telefono ? `Teléfono: ${form.telefono}` : '',
      `Autorización Ley 1581: sí`,
      `Fecha y hora de aceptación: ${acceptedAt.value}`,
      '',
      form.mensaje,
    ].filter(Boolean).join('\n'),
  }

  try {
    const response = await axios.post('/api/contact', payload)
    successMessage.value = response.data?.message || 'Su mensaje fue enviado correctamente.'
    status.value = 'success'
  } catch (error) {
    status.value = 'error'
    errorMessage.value = error.response?.data?.message || 'No fue posible enviar su mensaje. Puede abrirlo en el cliente de correo.'
  } finally {
    sending.value = false
  }
}
</script>

<style scoped>
.research-modal {
  position: fixed;
  inset: 0;
  z-index: 80;
  display: grid;
  place-items: center;
  padding: 1rem;
}
.research-modal__backdrop {
  position: absolute;
  inset: 0;
  background: rgba(0, 40, 56, 0.55);
}
.research-modal__dialog {
  position: relative;
  width: min(680px, 100%);
  max-height: 90vh;
  overflow: auto;
  background: #fff;
  border-radius: 20px;
  padding: 1.5rem 1.55rem 1.6rem;
  box-shadow: 0 20px 50px rgba(0, 60, 95, 0.25);
  font-family: var(--font-idcbis);
}
.research-modal__header {
  display: flex;
  justify-content: space-between;
  gap: 1rem;
  align-items: flex-start;
  margin-bottom: 1rem;
}
.research-modal__header h2 {
  margin: 0;
  color: #0b4f6c;
  font-family: var(--font-idcbis-display);
  font-size: 1.35rem;
}
.research-modal__close {
  width: 44px;
  height: 44px;
  border: 0;
  background: #e1f0f5;
  color: #005674;
  border-radius: 999px;
  font-size: 1.5rem;
  cursor: pointer;
}
.research-modal__form {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 0.95rem 1rem;
}
.research-modal__form label:nth-child(1),
.research-modal__form label:nth-child(6),
.research-modal__check,
.research-modal__stamp,
.research-modal__actions {
  grid-column: 1 / -1;
}
.research-modal__form label {
  display: grid;
  gap: 0.35rem;
  font-weight: 600;
  color: #1a1a1a;
  min-width: 0;
}
.research-modal__form input,
.research-modal__form select,
.research-modal__form textarea {
  width: 100%;
  min-width: 0;
  min-height: 44px;
  padding: 0.7rem 0.9rem;
  border: 1px solid #cfd8dc;
  border-radius: 10px;
  font: inherit;
  box-sizing: border-box;
}
.research-modal__form input:focus-visible,
.research-modal__form select:focus-visible,
.research-modal__form textarea:focus-visible,
.research-modal__close:focus-visible,
.research-btn:focus-visible {
  outline: none;
  box-shadow: 0 0 0 3px rgba(0, 86, 116, 0.28);
}
.research-modal__check {
  display: flex !important;
  align-items: flex-start;
  gap: 0.7rem;
  font-weight: 500 !important;
}
.research-modal__check input {
  width: 1.2rem;
  min-height: 1.2rem;
  margin-top: 0.2rem;
  accent-color: #005674;
}
.research-modal__stamp {
  margin: 0;
  color: #607d8b;
}
.research-modal__actions {
  display: flex;
  flex-wrap: wrap;
  gap: 0.75rem;
}
.research-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 44px;
  padding: 0.7rem 1.15rem;
  border-radius: 999px;
  font-weight: 700;
  text-decoration: none;
  cursor: pointer;
}
@media (max-width: 640px) {
  .research-modal__form { grid-template-columns: 1fr; }
}
.research-btn--primary {
  border: 0;
  background: #005674;
  color: #fff;
}
.research-btn--primary:disabled {
  opacity: 0.55;
  cursor: not-allowed;
}
.research-btn--ghost {
  border: 2px solid #005674;
  color: #005674;
  background: #fff;
}
.research-modal__ok,
.research-modal__err {
  padding: 0.9rem 1rem;
  border-radius: 10px;
}
.research-modal__ok { background: #e8f5e9; color: #1b5e20; }
.research-modal__err { background: #ffebee; color: #b71c1c; }
</style>
