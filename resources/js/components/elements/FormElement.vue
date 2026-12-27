<template>
  <div
    :id="element.anchorId || element.id || undefined"
    class="form-element"
    :class="{ 'form-element--preview': preview, 'form-element--editor': !preview }"
    :style="formStyles"
    @click.stop="!preview && $emit('click', element)"
  >
    <header v-if="element.title || element.description" class="form-header">
      <h3 v-if="element.title" class="form-title">{{ element.title }}</h3>
      <p v-if="element.description" class="form-description">{{ element.description }}</p>
    </header>

    <div
      v-if="status === 'success'"
      class="form-feedback form-feedback--success"
      role="status"
      aria-live="polite"
    >
      <p>{{ successMessage }}</p>
      <a
        v-if="mailtoHref"
        class="form-mailto"
        :href="mailtoHref"
      >
        {{ t('form.openMailClient') }}
      </a>
    </div>

    <div
      v-else-if="status === 'error'"
      class="form-feedback form-feedback--error"
      role="alert"
      aria-live="assertive"
    >
      <p>{{ errorMessage }}</p>
      <a
        v-if="mailtoHref"
        class="form-mailto"
        :href="mailtoHref"
      >
        {{ t('form.openMailClient') }}
      </a>
    </div>

    <form
      v-if="status !== 'success'"
      class="form-content"
      novalidate
      @submit.prevent="handleSubmit"
    >
      <div
        v-for="field in visibleFields"
        :key="field.name"
        class="form-field"
      >
        <label
          v-if="field.type !== 'checkbox'"
          class="form-label"
          :for="fieldId(field.name)"
        >
          {{ field.label }}
          <span v-if="field.required" class="required" aria-hidden="true">*</span>
          <span v-if="field.required" class="sr-only"> {{ t('form.required') }}</span>
        </label>

        <input
          v-if="field.type === 'text' || field.type === 'email' || field.type === 'tel'"
          :id="fieldId(field.name)"
          :type="field.type"
          :name="field.name"
          :value="formValues[field.name] || ''"
          :placeholder="field.placeholder || field.label"
          :required="field.required"
          :disabled="submitting"
          class="form-input"
          :class="{ 'form-input--error': fieldErrors[field.name] }"
          :aria-invalid="fieldErrors[field.name] ? 'true' : undefined"
          :aria-describedby="describedBy(field)"
          @input="onFieldInput(field, $event)"
        />

        <textarea
          v-else-if="field.type === 'textarea'"
          :id="fieldId(field.name)"
          :name="field.name"
          :value="formValues[field.name] || ''"
          :placeholder="field.placeholder || field.label"
          :required="field.required"
          :rows="field.rows || 4"
          :maxlength="field.maxLength || undefined"
          :disabled="submitting"
          class="form-textarea"
          :class="{ 'form-input--error': fieldErrors[field.name] }"
          :aria-invalid="fieldErrors[field.name] ? 'true' : undefined"
          :aria-describedby="describedBy(field)"
          @input="onFieldInput(field, $event)"
        ></textarea>

        <p
          v-if="field.type === 'textarea' && field.maxLength"
          :id="`${fieldId(field.name)}-count`"
          class="form-counter"
        >
          {{ (formValues[field.name] || '').length }} / {{ field.maxLength }}
        </p>

        <select
          v-else-if="field.type === 'select'"
          :id="fieldId(field.name)"
          :name="field.name"
          :value="formValues[field.name] || ''"
          :required="field.required"
          :disabled="submitting"
          class="form-select"
          :class="{ 'form-input--error': fieldErrors[field.name] }"
          :aria-invalid="fieldErrors[field.name] ? 'true' : undefined"
          :aria-describedby="describedBy(field)"
          @change="onFieldInput(field, $event)"
        >
          <option value="">{{ t('form.selectPlaceholder') }}</option>
          <option
            v-for="option in field.options"
            :key="option.value"
            :value="option.value"
          >
            {{ option.label }}
          </option>
        </select>

        <label
          v-else-if="field.type === 'checkbox'"
          class="form-check"
          :for="fieldId(field.name)"
        >
          <input
            :id="fieldId(field.name)"
            type="checkbox"
            :name="field.name"
            value="1"
            :checked="formValues[field.name] === '1'"
            :required="field.required"
            :disabled="submitting"
            class="form-check__input"
            :aria-invalid="fieldErrors[field.name] ? 'true' : undefined"
            :aria-describedby="describedBy(field)"
            @change="onFieldInput(field, $event)"
          />
          <span>
            {{ field.label }}
            <span v-if="field.required" class="required" aria-hidden="true">*</span>
            <span v-if="field.required" class="sr-only"> {{ t('form.required') }}</span>
          </span>
        </label>

        <p
          v-if="fieldErrors[field.name]"
          :id="`${fieldId(field.name)}-error`"
          class="form-field-error"
          role="alert"
        >
          {{ fieldErrors[field.name] }}
        </p>
      </div>

      <div class="form-actions">
        <button
          type="submit"
          class="form-submit"
          :disabled="submitting || submitBlocked"
          :aria-busy="submitting ? 'true' : undefined"
        >
          <span v-if="submitting">{{ t('form.submitting') }}</span>
          <span v-else>{{ element.submitLabel || t('form.submit') }}</span>
        </button>
        <a
          v-if="element.mailtoTo"
          class="form-mailto form-mailto--inline"
          :href="mailtoHref || `mailto:${element.mailtoTo}`"
        >
          {{ t('form.openMailClient') }}
        </a>
      </div>
    </form>
  </div>
</template>

<script setup>
import { computed, reactive, ref } from 'vue'
import axios from 'axios'
import { resolveBackgroundColor } from '../../composables/useElementStyles'
import { useI18n } from '../../i18n'

const CORE_FIELDS = ['nombre', 'email', 'asunto', 'mensaje']

const props = defineProps({
  element: {
    type: Object,
    required: true,
  },
  preview: {
    type: Boolean,
    default: false,
  },
})

const emit = defineEmits(['click', 'submit'])
const { t } = useI18n()

const submitting = ref(false)
const status = ref('idle')
const errorMessage = ref('')
const fieldErrors = ref({})
const successMessage = ref('')
const formValues = reactive({})
const lastPayload = ref(null)

const formStyles = computed(() => ({
  backgroundColor: resolveBackgroundColor(props.element.backgroundColor, '#ffffff'),
  padding: props.element.padding || '2rem',
  borderRadius: props.element.borderRadius || '12px',
  boxShadow: props.preview ? '0 2px 12px rgba(0, 86, 116, 0.08)' : undefined,
  marginBottom: props.preview ? undefined : '16px',
}))

const fieldId = (name) => `form-${props.element.id || 'contact'}-${name}`

const isFieldVisible = (field) => {
  if (!field.showIf?.field) return true
  return String(formValues[field.showIf.field] || '') === String(field.showIf.value)
}

const visibleFields = computed(() => (props.element.fields || []).filter(isFieldVisible))

const submitBlocked = computed(() =>
  (props.element.fields || []).some(
    (field) => field.type === 'checkbox' && field.required && formValues[field.name] !== '1',
  ),
)

const describedBy = (field) => {
  const ids = []
  if (field.type === 'textarea' && field.maxLength) {
    ids.push(`${fieldId(field.name)}-count`)
  }
  if (fieldErrors.value[field.name]) {
    ids.push(`${fieldId(field.name)}-error`)
  }
  return ids.length ? ids.join(' ') : undefined
}

const onFieldInput = (field, event) => {
  if (field.type === 'checkbox') {
    formValues[field.name] = event.target.checked ? '1' : ''
  } else {
    formValues[field.name] = event.target.value
  }

  ;(props.element.fields || []).forEach((other) => {
    if (other.showIf?.field === field.name && !isFieldVisible(other)) {
      formValues[other.name] = ''
    }
  })
}

const collectFormData = (form) => {
  const formData = form ? new FormData(form) : null
  const data = {}

  ;(props.element.fields || []).forEach((field) => {
    if (!isFieldVisible(field)) {
      data[field.name] = ''
      return
    }
    const fromState = String(formValues[field.name] || '').trim()
    const fromDom = formData ? String(formData.get(field.name) || '').trim() : ''
    data[field.name] = fromState || fromDom
  })

  return data
}

const formatAcceptanceStamp = () =>
  new Intl.DateTimeFormat('es-CO', {
    timeZone: 'America/Bogota',
    dateStyle: 'short',
    timeStyle: 'medium',
  }).format(new Date())

const preparePayload = (raw) => {
  const data = { ...raw }
  const extras = []

  ;(props.element.fields || []).forEach((field) => {
    if (CORE_FIELDS.includes(field.name) || !isFieldVisible(field)) return
    const value = data[field.name]
    if (!value) return
    if (field.type === 'checkbox') {
      extras.push(`${field.label}: sí`)
      extras.push(`Fecha y hora de aceptación: ${formatAcceptanceStamp()} (hora Colombia)`)
      return
    }
    const option = (field.options || []).find((item) => item.value === value)
    extras.push(`${field.label}: ${option?.label || value}`)
  })

  if (extras.length) {
    data.mensaje = [extras.join('\n'), data.mensaje].filter(Boolean).join('\n\n')
  }

  return data
}

const mailtoHref = computed(() => {
  if (!props.element.mailtoTo) return ''
  const payload = lastPayload.value
  const subject = encodeURIComponent(payload?.asunto || props.element.title || 'Consulta IDCBIS')
  const body = encodeURIComponent(
    payload
      ? `Nombre: ${payload.nombre}\nCorreo: ${payload.email}\n\n${payload.mensaje}`
      : '',
  )
  return `mailto:${props.element.mailtoTo}?subject=${subject}&body=${body}`
})

const applyServerErrors = (errors) => {
  const mapped = {}
  Object.entries(errors).forEach(([key, messages]) => {
    if (Array.isArray(messages) && messages[0]) {
      mapped[key] = messages[0]
    }
  })
  fieldErrors.value = mapped
}

const validateLocal = (data) => {
  const errors = {}
  visibleFields.value.forEach((field) => {
    if (field.required && !data[field.name]) {
      errors[field.name] = `${field.label} es obligatorio.`
    }
    if (field.maxLength && (data[field.name] || '').length > field.maxLength) {
      errors[field.name] = `${field.label} admite máximo ${field.maxLength} caracteres.`
    }
  })
  fieldErrors.value = errors
  return Object.keys(errors).length === 0
}

const handleSubmit = async (event) => {
  const data = collectFormData(event.target)

  if (!props.preview) {
    event.preventDefault()
    emit('submit', data)
    return
  }

  if (submitBlocked.value) return
  if (!validateLocal(data)) {
    status.value = 'error'
    errorMessage.value = t('form.validationError')
    return
  }

  fieldErrors.value = {}
  errorMessage.value = ''
  submitting.value = true

  const payload = preparePayload(data)
  lastPayload.value = payload

  try {
    const response = await axios.post('/api/contact', payload)
    successMessage.value = response.data?.message || t('form.success')
    status.value = 'success'
    Object.keys(formValues).forEach((key) => {
      formValues[key] = ''
    })
    event.target.reset()
  } catch (error) {
    status.value = 'error'

    if (error.response?.status === 422) {
      applyServerErrors(error.response.data?.errors || {})
      errorMessage.value = t('form.validationError')
    } else {
      errorMessage.value =
        error.response?.data?.message ||
        t('form.sendError')
    }
  } finally {
    submitting.value = false
  }
}
</script>

<style scoped>
.form-element {
  font-family: var(--font-idcbis);
  scroll-margin-top: 6rem;
}

.form-element--editor {
  cursor: pointer;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.form-element--editor:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
}

.form-header {
  margin-bottom: 1.5rem;
}

.form-title {
  font-family: var(--font-idcbis-display);
  font-size: 1.5rem;
  font-weight: 700;
  color: #0b4f6c;
  margin: 0 0 0.5rem;
}

.form-description {
  margin: 0;
  color: #607d8b;
  font-size: 1rem;
  line-height: 1.65;
}

.form-field {
  margin-bottom: 1.25rem;
}

.form-label {
  display: block;
  font-size: 0.9375rem;
  font-weight: 600;
  color: #1a1a1a;
  margin-bottom: 0.5rem;
}

.required {
  color: #d32f2f;
  margin-left: 0.25rem;
}

.sr-only {
  position: absolute;
  width: 1px;
  height: 1px;
  padding: 0;
  margin: -1px;
  overflow: hidden;
  clip: rect(0, 0, 0, 0);
  white-space: nowrap;
  border: 0;
}

.form-input,
.form-textarea,
.form-select {
  width: 100%;
  padding: 0.75rem 1rem;
  border: 1px solid #cfd8dc;
  border-radius: 8px;
  font-size: 1rem;
  font-family: inherit;
  color: #1a1a1a;
  background: #fff;
  transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.form-input:focus-visible,
.form-textarea:focus-visible,
.form-select:focus-visible,
.form-check__input:focus-visible {
  outline: none;
  border-color: #005674;
  box-shadow: 0 0 0 3px rgba(0, 86, 116, 0.2);
}

.form-input--error {
  border-color: #d32f2f;
}

.form-textarea {
  resize: vertical;
  min-height: 120px;
}

.form-counter {
  margin: 0.375rem 0 0;
  font-size: 0.875rem;
  color: #607d8b;
}

.form-check {
  display: flex;
  align-items: flex-start;
  gap: 0.75rem;
  min-height: 44px;
  font-size: 0.9375rem;
  line-height: 1.5;
  color: #1a1a1a;
  cursor: pointer;
}

.form-check__input {
  width: 1.25rem;
  height: 1.25rem;
  margin-top: 0.2rem;
  flex-shrink: 0;
  accent-color: #005674;
}

.form-field-error {
  margin: 0.375rem 0 0;
  font-size: 0.875rem;
  color: #d32f2f;
}

.form-actions {
  margin-top: 1.5rem;
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 1rem;
}

.form-submit {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 44px;
  min-width: 140px;
  padding: 0.75rem 1.5rem;
  background-color: #005674;
  color: #fff;
  border: none;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 600;
  font-family: inherit;
  cursor: pointer;
  transition: background-color 0.15s ease;
}

.form-submit:hover:not(:disabled) {
  background-color: #003c5f;
}

.form-submit:focus-visible {
  outline: none;
  box-shadow: 0 0 0 3px rgba(0, 86, 116, 0.35);
}

.form-submit:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.form-mailto {
  color: #005674;
  font-weight: 600;
  text-decoration: underline;
}

.form-mailto:focus-visible {
  outline: none;
  box-shadow: 0 0 0 3px rgba(0, 86, 116, 0.35);
  border-radius: 4px;
}

.form-feedback {
  padding: 1rem 1.25rem;
  border-radius: 8px;
  font-size: 1rem;
  line-height: 1.6;
}

.form-feedback p {
  margin: 0 0 0.75rem;
}

.form-feedback--success {
  background: #e8f5e9;
  color: #1b5e20;
  border: 1px solid #a5d6a7;
}

.form-feedback--error {
  background: #ffebee;
  color: #b71c1c;
  border: 1px solid #ef9a9a;
  margin-bottom: 1rem;
}

@media (prefers-reduced-motion: reduce) {
  .form-element--editor {
    transition: none;
  }

  .form-element--editor:hover {
    transform: none;
  }
}
</style>
