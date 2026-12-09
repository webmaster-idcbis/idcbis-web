/**
 * Submenú de Investigación y Formación en la navegación principal.
 * El contenido de cada ruta se definirá al revisar las páginas.
 */
export const RESEARCH_MENU = [
  {
    id: 'ctei',
    titleKey: 'header.researchMenu.ctei',
    href: '/idcbis-como-actor-ctei',
  },
  {
    id: 'gimttyc',
    titleKey: 'header.researchMenu.gimttyc',
    href: '/gimttyc',
  },
  {
    id: 'lines',
    titleKey: 'header.researchMenu.lines',
    href: '/lineas-de-investigacion',
  },
  {
    id: 'training',
    titleKey: 'header.researchMenu.training',
    href: '/formacion-y-entrenamiento',
  },
  {
    id: 'consulting',
    titleKey: 'header.researchMenu.consulting',
    href: '/consultorias',
  },
  {
    id: 'alliances',
    titleKey: 'header.researchMenu.alliances',
    href: '/alianzas-y-transferencia-tecnologica',
  },
]

/** Detecta el ítem "Investigación y Formación" del menú principal */
export function isResearchMenuItem(item) {
  if (!item) return false
  const href = String(item.href || '').replace(/\/$/, '') || '/'
  if (href === '/investigacion' || href === '/investigacion-y-formacion') return true
  const name = String(item.name || '')
    .toLowerCase()
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
  return name === 'investigacion'
    || name === 'research'
    || name.startsWith('investigacion y formacion')
    || name.startsWith('research and training')
}
