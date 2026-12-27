<template>
  <iframe
    class="portafolio-banco"
    title="Portafolio del Banco Distrital de Sangre"
    src="/landings/portafolio-banco-sangre/index.html"
  />
</template>

<script setup>
import { onMounted } from 'vue'
import { applyDocumentMeta } from '../composables/useDocumentMeta'

onMounted(() => {
  applyDocumentMeta({
    title: 'Portafolio Banco Distrital de Sangre | IDCBIS',
    description: 'Portafolio de hemocomponentes y servicios del Banco Distrital de Sangre del IDCBIS para hospitales, clínicas e IPS.',
    canonical: '/servicios/banco-de-sangre',
    fallbackPath: '/servicios/banco-de-sangre',
  })
})
</script>

<style scoped>
.portafolio-banco {
  position: fixed;
  inset: 0;
  z-index: 40;
  width: 100%;
  height: 100%;
  border: 0;
  background: #fff;
}
</style>
