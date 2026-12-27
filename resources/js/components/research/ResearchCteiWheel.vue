<template>
  <div class="wheel-wrap">
    <svg class="wheel" viewBox="0 0 640 640" role="group" aria-label="Rueda interactiva del ecosistema CTeI">
      <circle cx="320" cy="320" r="292" class="wheel__orbit wheel__orbit--outer" />
      <circle cx="320" cy="320" r="214" class="wheel__orbit wheel__orbit--mid" />
      <circle cx="320" cy="320" r="118" class="wheel__orbit wheel__orbit--inner" />

      <g v-for="sector in visibleSectors" :key="sector.id">
        <path
          :d="sector.path"
          class="wheel__sector"
          :class="{ 'is-active': selectedId === sector.id, 'is-dim': isDimmed(sector) }"
          tabindex="0"
          role="button"
          :aria-pressed="selectedId === sector.id"
          :aria-label="sector.name"
          @click="$emit('select', sector.id)"
          @keydown.enter.prevent="$emit('select', sector.id)"
          @keydown.space.prevent="$emit('select', sector.id)"
        />
        <text :x="sector.labelX" :y="sector.labelY" class="wheel__sector-label">{{ sector.short }}</text>
      </g>

      <g
        v-for="node in visibleOrbitNodes"
        :key="node.id"
        class="wheel__node"
        :class="{ 'is-active': selectedId === node.id, 'is-dim': isDimmed(node) }"
        tabindex="0"
        role="button"
        :aria-pressed="selectedId === node.id"
        :aria-label="node.name"
        @click="$emit('select', node.id)"
        @keydown.enter.prevent="$emit('select', node.id)"
        @keydown.space.prevent="$emit('select', node.id)"
      >
        <circle :cx="node.x" :cy="node.y" r="30" />
        <text :x="node.x" :y="node.y + 4">{{ node.short }}</text>
      </g>

      <g
        v-if="showNucleus"
        class="wheel__sds"
        :class="{ 'is-active': selectedId === 'sds' }"
        tabindex="0"
        role="button"
        :aria-pressed="selectedId === 'sds'"
        aria-label="Secretaría Distrital de Salud - FFDS"
        @click="$emit('select', 'sds')"
        @keydown.enter.prevent="$emit('select', 'sds')"
        @keydown.space.prevent="$emit('select', 'sds')"
      >
        <circle cx="418" cy="320" r="26" />
        <text x="418" y="316">SDS</text>
        <text x="418" y="332">FFDS</text>
      </g>

      <g
        class="wheel__core"
        :class="{ 'is-active': selectedId === 'idcbis' }"
        tabindex="0"
        role="button"
        :aria-pressed="selectedId === 'idcbis'"
        aria-label="Aquí está el IDCBIS"
        @click="$emit('select', 'idcbis')"
        @keydown.enter.prevent="$emit('select', 'idcbis')"
        @keydown.space.prevent="$emit('select', 'idcbis')"
      >
        <circle cx="320" cy="320" r="62" />
        <text x="320" y="314">IDCBIS</text>
        <text x="320" y="334" class="wheel__core-sub">Aquí está</text>
      </g>
    </svg>
    <ul class="wheel-legend">
      <li><span class="is-core"></span> Núcleo: IDCBIS y SDS-FFDS</li>
      <li><span class="is-ring"></span> Anillos misionales</li>
      <li><span class="is-outer"></span> Actores externos</li>
    </ul>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  nodes: { type: Array, required: true },
  selectedId: { type: String, required: true },
  filter: { type: String, default: 'all' },
})

defineEmits(['select'])

const polar = (radius, angle) => {
  const rad = ((angle - 90) * Math.PI) / 180
  return {
    x: 320 + radius * Math.cos(rad),
    y: 320 + radius * Math.sin(rad),
  }
}

const donutSlice = (r0, r1, a0, a1) => {
  const start = polar(r1, a0)
  const end = polar(r1, a1)
  const innerEnd = polar(r0, a1)
  const innerStart = polar(r0, a0)
  const large = a1 - a0 > 180 ? 1 : 0
  return `M ${start.x} ${start.y} A ${r1} ${r1} 0 ${large} 1 ${end.x} ${end.y} L ${innerEnd.x} ${innerEnd.y} A ${r0} ${r0} 0 ${large} 0 ${innerStart.x} ${innerStart.y} Z`
}

const sectors = computed(() => {
  const rings = props.nodes.filter((node) => node.group === 'anillos')
  const step = 360 / rings.length
  return rings.map((node, index) => {
    const a0 = index * step + 4
    const a1 = (index + 1) * step - 4
    const mid = (a0 + a1) / 2
    const label = polar(166, mid)
    return {
      ...node,
      path: donutSlice(124, 208, a0, a1),
      labelX: label.x,
      labelY: label.y,
    }
  })
})

const orbitNodes = computed(() => {
  const actors = props.nodes.filter((node) => node.group === 'externos')
  const step = 360 / actors.length
  return actors.map((node, index) => {
    const point = polar(262, index * step)
    return { ...node, ...point }
  })
})

const isVisible = (node) => {
  if (props.filter === 'all') return true
  if (node.id === 'idcbis') return true
  return node.group === props.filter
}

const visibleSectors = computed(() => sectors.value.filter((node) => isVisible(node) || props.filter === 'all'))
const visibleOrbitNodes = computed(() => orbitNodes.value.filter((node) => isVisible(node) || props.filter === 'all'))
const showNucleus = computed(() => props.filter === 'all' || props.filter === 'nucleo')

const isDimmed = (node) => props.filter !== 'all' && !isVisible(node)
</script>

<style scoped>
.wheel-wrap { display: grid; gap: 0.9rem; }
.wheel { width: 100%; height: auto; background: radial-gradient(circle at center, #fff 0 18%, #e7f3f6 19% 100%); border-radius: 24px; border: 1px solid rgba(11, 79, 108, 0.1); }
.wheel__orbit { fill: none; stroke: rgba(0, 86, 116, 0.18); stroke-width: 1.5; }
.wheel__sector { fill: #008996; stroke: #fff; stroke-width: 3; cursor: pointer; transition: fill 0.18s ease; }
.wheel__sector:hover { fill: #005674; }
.wheel__sector.is-active { fill: #c4a140; }
.wheel__sector.is-dim, .wheel__node.is-dim { opacity: 0.22; }
.wheel__sector-label { fill: #fff; font-size: 13px; font-weight: 700; text-anchor: middle; pointer-events: none; }
.wheel__node circle, .wheel__sds circle { fill: #0b4f6c; cursor: pointer; transition: fill 0.18s ease; }
.wheel__node:hover circle, .wheel__sds:hover circle, .wheel__core:hover circle { fill: #005674; }
.wheel__node text, .wheel__sds text { fill: #fff; font-size: 11px; font-weight: 700; text-anchor: middle; pointer-events: none; }
.wheel__node.is-active circle, .wheel__sds.is-active circle, .wheel__core.is-active circle { fill: #c4a140; }
.wheel__node.is-active text, .wheel__sds.is-active text, .wheel__core.is-active text { fill: #003c5f; }
.wheel__core circle { fill: #005674; cursor: pointer; }
.wheel__core text { fill: #fff; font-size: 16px; font-weight: 800; text-anchor: middle; pointer-events: none; }
.wheel__core-sub { font-size: 11px; font-weight: 700; }
.wheel__sector:focus-visible, .wheel__node:focus-visible, .wheel__sds:focus-visible, .wheel__core:focus-visible { outline: none; }
.wheel__sector:focus-visible { stroke: #003c5f; stroke-width: 5; }
.wheel__node:focus-visible circle, .wheel__sds:focus-visible circle, .wheel__core:focus-visible circle { stroke: #c4a140; stroke-width: 3; }
.wheel-legend { display: flex; flex-wrap: wrap; gap: 0.7rem 1.2rem; list-style: none; padding: 0 0.2rem; margin: 0; color: #003c5f; font-weight: 700; font-size: 0.92rem; }
.wheel-legend span { display: inline-block; width: 0.85rem; height: 0.85rem; border-radius: 999px; margin-right: 0.35rem; vertical-align: -1px; }
.wheel-legend .is-core { background: #005674; }
.wheel-legend .is-ring { background: #008996; }
.wheel-legend .is-outer { background: #0b4f6c; }
@media (prefers-reduced-motion: reduce) {
  .wheel__sector, .wheel__node circle, .wheel__sds circle { transition: none; }
}
</style>
