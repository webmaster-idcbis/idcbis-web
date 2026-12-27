import { reactive } from 'vue'

const state = reactive({
  open: false,
  requestType: 'consulta',
  detail: '',
})

export const RESEARCH_REQUEST_TYPES = [
  { value: 'radicacion', label: 'Radicación de proyecto de investigación' },
  { value: 'formacion', label: 'Postulación a pasantía / estancia / práctica' },
  { value: 'alianza', label: 'Propuesta de alianza / convenio / transferencia tecnológica' },
  { value: 'consulta', label: 'Consulta general' },
]

export function useResearchRequestModal() {
  const openModal = ({ requestType = 'consulta', detail = '' } = {}) => {
    state.requestType = requestType
    state.detail = detail
    state.open = true
  }

  const closeModal = () => {
    state.open = false
  }

  return {
    state,
    openModal,
    closeModal,
  }
}
