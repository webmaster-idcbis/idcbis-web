<template>
  <div class="map-wrap">
    <div class="map-controls">
      <button type="button" aria-label="Acercar mapa" @click="zoomBy(0.25)">+</button>
      <button type="button" aria-label="Alejar mapa" @click="zoomBy(-0.25)">−</button>
      <button type="button" @click="$emit('reset')">Centrar</button>
    </div>
    <svg class="world-map" :viewBox="viewBox" role="img" aria-label="Mapa mundi de cooperación del IDCBIS">
      <rect width="1000" height="520" fill="#d7ebf1" />
      <g class="graticule" aria-hidden="true">
        <line v-for="x in [200, 400, 600, 800]" :key="`v-${x}`" :x1="x" y1="0" :x2="x" y2="520" />
        <line v-for="y in [130, 260, 390]" :key="`h-${y}`" x1="0" :y1="y" x2="1000" :y2="y" />
      </g>
      <g :transform="mapTransform">
        <path v-for="continent in continents" :key="continent.id" :d="continent.d" class="continent" />
        <path
          v-for="country in visibleCountries"
          :key="`shape-${country.id}`"
          :d="country.d"
          class="country-shape"
          :class="{ 'is-active': selectedId === country.id }"
          tabindex="0"
          role="button"
          :aria-label="country.name"
          @click="$emit('select', country.id)"
          @keydown.enter.prevent="$emit('select', country.id)"
        />
        <path
          v-for="country in visibleCountries.filter((item) => item.id !== 'co')"
          :key="`arc-${country.id}`"
          class="arc"
          :d="arcPath(country)"
        />
        <g v-for="country in visibleCountries" :key="`pin-${country.id}`">
          <circle
            :cx="country.x"
            :cy="country.y"
            r="14"
            class="pin-hit"
            @click="$emit('select', country.id)"
          />
          <circle
            :cx="country.x"
            :cy="country.y"
            r="5.5"
            class="pin"
            :class="{ 'is-active': selectedId === country.id }"
          />
        </g>
        <g v-if="selectedCountry" class="map-label-group">
          <rect
            :x="selectedCountry.x + 10"
            :y="selectedCountry.y - 28"
            :width="Math.max(78, selectedCountry.name.length * 8.2)"
            height="22"
            rx="8"
          />
          <text :x="selectedCountry.x + 18" :y="selectedCountry.y - 13">{{ selectedCountry.name }}</text>
        </g>
      </g>
    </svg>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { BOGOTA, MAP_VIEWBOX, continents } from '../../data/researchWorldMap'

const props = defineProps({
  countries: { type: Array, required: true },
  visibleCountries: { type: Array, required: true },
  selectedId: { type: String, required: true },
  zoom: { type: Number, default: 1 },
})

const emit = defineEmits(['select', 'reset', 'update:zoom'])

const viewBox = MAP_VIEWBOX
const selectedCountry = computed(() => props.countries.find((item) => item.id === props.selectedId) || props.countries[0])

const mapTransform = computed(() => {
  if (props.zoom <= 1) return 'translate(0 0) scale(1)'
  const cx = selectedCountry.value?.x || 500
  const cy = selectedCountry.value?.y || 260
  return `translate(${500 - cx * props.zoom} ${260 - cy * props.zoom}) scale(${props.zoom})`
})

const zoomBy = (delta) => {
  const next = Math.min(2.6, Math.max(1, Number((props.zoom + delta).toFixed(2))))
  emit('update:zoom', next)
}

const arcPath = (country) => {
  const mx = (BOGOTA.x + country.x) / 2
  const my = Math.min(BOGOTA.y, country.y) - 36
  return `M${BOGOTA.x} ${BOGOTA.y} Q ${mx} ${my} ${country.x} ${country.y}`
}
</script>

<style scoped>
.map-wrap { position: relative; background: #fff; border-radius: 20px; overflow: hidden; border: 1px solid rgba(11, 79, 108, 0.12); box-shadow: 0 8px 24px rgba(0, 60, 95, 0.04); }
.map-controls { display: flex; gap: 0.45rem; padding: 0.85rem 0.95rem 0.35rem; }
.map-controls button { min-width: 44px; min-height: 44px; border-radius: 999px; border: 1px solid #005674; background: #fff; color: #005674; font-weight: 700; cursor: pointer; }
.map-controls button:hover { background: #e7f3f6; }
.world-map { width: 100%; height: auto; display: block; }
.graticule line { stroke: rgba(0, 86, 116, 0.1); stroke-width: 1; }
.continent { fill: #c5dde6; stroke: #7aa3b3; stroke-width: 0.8; }
.country-shape { fill: #5f9aab; stroke: #005674; stroke-width: 1.1; cursor: pointer; transition: fill 0.18s ease; }
.country-shape:hover { fill: #008996; }
.country-shape.is-active { fill: #c4a140; }
.arc { fill: none; stroke: #008996; stroke-width: 1.7; }
.pin-hit { fill: transparent; cursor: pointer; }
.pin { fill: #005674; pointer-events: none; }
.pin.is-active { fill: #003c5f; }
.map-label-group rect { fill: #fff; stroke: #005674; }
.map-label-group text { fill: #003c5f; font-size: 13px; font-weight: 700; }
.country-shape:focus-visible { outline: none; stroke: #003c5f; stroke-width: 2.4; }
.map-controls button:focus-visible { outline: none; box-shadow: 0 0 0 3px rgba(0, 86, 116, 0.28); }
@media (prefers-reduced-motion: reduce) {
  .country-shape { transition: none; }
}
</style>
