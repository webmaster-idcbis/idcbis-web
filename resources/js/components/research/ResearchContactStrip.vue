<template>
  <section class="research-contact">
    <div class="research-contact__inner">
      <div>
        <h2>{{ title }}</h2>
        <p>Gestión de la Investigación · <a :href="`mailto:${email}`">{{ email }}</a></p>
        <p>{{ address }}</p>
      </div>
      <button type="button" class="research-contact__btn" @click="open">
        {{ buttonLabel }}
      </button>
    </div>
  </section>
</template>

<script setup>
import { useResearchRequestModal } from '../../composables/useResearchRequestModal'

const props = defineProps({
  title: { type: String, default: '¿Necesitas orientación sobre proyectos, convenios o formación?' },
  buttonLabel: { type: String, default: 'Escribir a Gestión de la Investigación' },
  requestType: { type: String, default: 'consulta' },
  email: { type: String, default: 'gestiondelainvestigacion@idcbis.org.co' },
  address: { type: String, default: 'Cra. 32 # 12 - 81 · Bogotá D.C., Colombia' },
})

const { openModal } = useResearchRequestModal()
const open = () => openModal({ requestType: props.requestType })
</script>

<style scoped>
.research-contact {
  background: linear-gradient(135deg, #003c5f 0%, #005674 100%);
  color: #fff;
  padding: 2.6rem max(1.5rem, calc((100% - 1180px) / 2));
  font-family: var(--font-idcbis);
}
.research-contact__inner {
  max-width: none;
  margin: 0;
  display: flex;
  flex-wrap: wrap;
  gap: 1.25rem 1.5rem;
  align-items: center;
  justify-content: space-between;
}
.research-contact h2 {
  margin: 0 0 0.55rem;
  font-family: var(--font-idcbis-display);
  font-size: clamp(1.3rem, 2.4vw, 1.7rem);
  line-height: 1.25;
  color: #fff;
}
.research-contact p { margin: 0.2rem 0; line-height: 1.55; }
.research-contact a { color: #fff; text-underline-offset: 3px; }
.research-contact__btn {
  min-height: 44px;
  padding: 0.75rem 1.25rem;
  border: 0;
  border-radius: 999px;
  background: #c4a140;
  color: #003c5f;
  font-weight: 700;
  cursor: pointer;
}
.research-contact__btn:hover { background: #d9b85a; }
.research-contact__btn:focus-visible {
  outline: none;
  box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.45);
}
@media (max-width: 900px) {
  .research-contact { padding: 2.2rem 1.15rem; }
}
</style>
