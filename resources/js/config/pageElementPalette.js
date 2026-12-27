/**
 * Paleta del editor: nombres en español y agrupados por uso.
 */
export const paletteCategories = [
  {
    id: 'basic',
    label: 'Contenido básico',
    items: [
      { type: 'heading', icon: 'H', iconClass: 'text-blue-600', label: 'Título', description: 'Encabezado grande' },
      { type: 'text', icon: '¶', iconClass: 'text-slate-600', label: 'Párrafo', description: 'Texto normal' },
      { type: 'image', icon: '🖼', iconClass: 'text-green-600', label: 'Imagen', description: 'Foto o gráfico (URL)' },
      { type: 'button', icon: '▶', iconClass: 'text-indigo-600', label: 'Botón', description: 'Enlace o acción' },
      { type: 'html', icon: '</>', iconClass: 'text-amber-700', label: 'Código HTML', description: 'Incrustar HTML personalizado' },
    ],
  },
  {
    id: 'layout',
    label: 'Diseño y secciones',
    items: [
      { type: 'hero', icon: '★', iconClass: 'text-[#005674]', label: 'Banner destacado', description: 'Título, texto y botón' },
      { type: 'container', icon: '📦', iconClass: 'text-gray-700', label: 'Sección', description: 'Agrupa varios elementos' },
      { type: 'card', icon: '📋', iconClass: 'text-indigo-500', label: 'Tarjeta', description: 'Bloque con borde' },
      { type: 'carousel', icon: '🎠', iconClass: 'text-purple-600', label: 'Carrusel', description: 'Hero o galería en slides' },
      { type: 'stats-grid', icon: '#', iconClass: 'text-red-600', label: 'Cifras en tarjetas', description: 'Números con icono' },
      { type: 'process-timeline', icon: '↻', iconClass: 'text-indigo-600', label: 'Proceso paso a paso', description: 'Línea de tiempo' },
      { type: 'accordion', icon: '?', iconClass: 'text-amber-600', label: 'Acordeón FAQ', description: 'Preguntas expandibles' },
      { type: 'dual-panel', icon: '▥', iconClass: 'text-blue-700', label: 'Dos paneles', description: 'Listas lado a lado' },
      { type: 'cta-banner', icon: '▶', iconClass: 'text-red-700', label: 'Llamado a la acción', description: 'Banner con botones' },
      { type: 'video', icon: '▶', iconClass: 'text-red-500', label: 'Video', description: 'YouTube o enlace' },
      { type: 'spacer', icon: '↕', iconClass: 'text-gray-400', label: 'Espacio', description: 'Separación vertical' },
      { type: 'divider', icon: '—', iconClass: 'text-gray-500', label: 'Línea', description: 'Separador horizontal' },
      { type: 'sitemap', icon: '🗺', iconClass: 'text-[#005674]', label: 'Mapa del sitio', description: 'Índice de secciones' },
    ],
  },
  {
    id: 'extra',
    label: 'Más contenido',
    items: [
      { type: 'list', icon: '•', iconClass: 'text-teal-600', label: 'Lista', description: 'Viñetas o numerada' },
      { type: 'quote', icon: '❝', iconClass: 'text-slate-500', label: 'Cita', description: 'Texto destacado' },
      { type: 'alert', icon: 'ℹ', iconClass: 'text-yellow-600', label: 'Aviso', description: 'Mensaje informativo' },
      { type: 'badge', icon: '🏷', iconClass: 'text-pink-500', label: 'Etiqueta', description: 'Texto pequeño' },
      { type: 'form', icon: '📝', iconClass: 'text-teal-500', label: 'Formulario', description: 'Contacto' },
    ],
  },
  {
    id: 'idcbis',
    label: 'Bloques IDCBIS',
    items: [
      { type: 'idcbis-donations-hub', icon: '♥', iconClass: 'text-[#C4A140]', label: 'Portal de donaciones', description: 'Elige sangre o tejidos' },
      { type: 'idcbis-research-ctei', icon: '◎', iconClass: 'text-[#005674]', label: 'Actor CTeI', description: 'Diagrama interactivo del ecosistema' },
      { type: 'idcbis-research-gimttyc', icon: '🔬', iconClass: 'text-[#0B4F6C]', label: 'GIMTTyC', description: 'Ficha, ruta y cronograma del grupo' },
      { type: 'idcbis-research-consultorias', icon: '✉', iconClass: 'text-[#008996]', label: 'Consultorías', description: 'Formulario de consultoría a la medida' },
      { type: 'idcbis-research-alianzas', icon: '🌎', iconClass: 'text-[#C4A140]', label: 'Alianzas y transferencia', description: 'Mapa, catálogo y ruta de transferencia' },
      { type: 'idcbis-hero', icon: '★', iconClass: 'text-[#0B4F6C]', label: 'Hero donación', description: 'Título, botones e imagen' },
      { type: 'idcbis-hero-carousel', icon: '⇄', iconClass: 'text-[#2C8C99]', label: 'Hero carrusel', description: 'Hero en slides' },
      { type: 'idcbis-checklist', icon: '☑', iconClass: 'text-[#C4A140]', label: 'Requisitos', description: 'Lista con CTA de donación' },
      { type: 'idcbis-card-grid', icon: '▦', iconClass: 'text-[#005674]', label: 'Tipos de donación', description: 'Tarjetas con duración y frecuencia' },
      { type: 'idcbis-info-grid', icon: 'ℹ', iconClass: 'text-[#0B4F6C]', label: 'Datos prácticos', description: 'Horario, dirección y contacto' },
      { type: 'idcbis-services', icon: '▦', iconClass: 'text-[#2C8C99]', label: 'Grid servicios', description: 'Tarjetas con imagen' },
      { type: 'idcbis-service-detail', icon: '📄', iconClass: 'text-indigo-600', label: 'Detalle servicio', description: 'Página de servicio' },
      { type: 'idcbis-stats', icon: '#', iconClass: 'text-amber-500', label: 'Cifras IDCBIS', description: 'Números destacados' },
      { type: 'idcbis-audiences', icon: '☺', iconClass: 'text-[#005674]', label: 'Perfiles', description: 'Accesos según el público' },
      { type: 'idcbis-bubbles', icon: '○', iconClass: 'text-[#0B4F6C]', label: 'Investigación', description: 'Tarjetas de programas' },
      { type: 'idcbis-about', icon: 'ℹ', iconClass: 'text-indigo-600', label: 'Sobre nosotros', description: 'Texto + imagen' },
      { type: 'idcbis-contact', icon: '✉', iconClass: 'text-[#0B4F6C]', label: 'Contacto', description: 'Sede, teléfono, mail' },
      { type: 'idcbis-faq', icon: '?', iconClass: 'text-amber-600', label: 'FAQ IDCBIS', description: 'Preguntas frecuentes' },
      { type: 'idcbis-links', icon: '🔗', iconClass: 'text-blue-600', label: 'Grid enlaces', description: 'Enlaces destacados' },
      { type: 'idcbis-highlights', icon: '✦', iconClass: 'text-purple-600', label: 'Diferenciales', description: 'Puntos destacados' },
      { type: 'idcbis-quienes-somos', icon: '🏛️', iconClass: 'text-[#0B4F6C]', label: 'Quiénes Somos (página)', description: 'Página institucional completa' },
      { type: 'idcbis-documents-page', icon: '📁', iconClass: 'text-[#0B4F6C]', label: 'Página de documentos', description: 'Página completa con hero y listado' },
      { type: 'idcbis-documents-list', icon: '📄', iconClass: 'text-[#0B4F6C]', label: 'Listado de documentos', description: 'Secciones y documentos descargables' },
      { type: 'idcbis-team-grid', icon: '👥', iconClass: 'text-[#0B4F6C]', label: 'Equipo con fotos', description: 'Tarjetas de miembros del equipo' },
      { type: 'idcbis-expanding-cards', icon: '▭', iconClass: 'text-[#005674]', label: 'Tarjetas expansibles', description: 'Líneas que se amplían al pasar el cursor' },
      { type: 'idcbis-anchor-nav', icon: '≡', iconClass: 'text-[#C4A140]', label: 'Navegación por anclas', description: 'Barra de secciones de una ficha' },
      { type: 'idcbis-tissue-catalog', icon: '🦴', iconClass: 'text-[#0B4F6C]', label: 'Portafolio de tejidos', description: 'Catálogo visual filtrable de tejidos' },
      { type: 'idcbis-news-list', icon: '📰', iconClass: 'text-[#0B4F6C]', label: 'Listado de noticias', description: 'Grid con filtros y categorías' },
      { type: 'idcbis-news-press', icon: '📰', iconClass: 'text-[#005674]', label: 'Noticias y prensa', description: 'Notas, podcast y aliados' },
      { type: 'idcbis-news-carousel', icon: '⇄', iconClass: 'text-[#2C8C99]', label: 'Carrusel de noticias', description: 'Noticias recientes con desplazamiento lateral' },
    ],
  },
  {
    id: 'advanced',
    label: 'Avanzado',
    items: [
      { type: 'table', icon: '📊', iconClass: 'text-orange-500', label: 'Tabla', description: 'Datos en filas' },
      { type: 'navbar', icon: '🧭', iconClass: 'text-cyan-600', label: 'Menú', description: 'Barra de navegación' },
      { type: 'modal', icon: '📱', iconClass: 'text-gray-600', label: 'Ventana emergente', description: 'Modal' },
    ],
  },
]

export const paletteTypeLabels = Object.fromEntries(
  paletteCategories.flatMap((c) => c.items.map((i) => [i.type, i.label]))
)
