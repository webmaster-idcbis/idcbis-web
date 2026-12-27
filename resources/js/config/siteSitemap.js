/**
 * Estructura del mapa del sitio IDCBIS.
 * Cada `slug` genera la ruta `/{slug}` (excepto inicio y contacto).
 */
export const SITE_SITEMAP = [
  {
    title: 'Inicio',
    slug: 'inicio',
    icon: '/img/Iconos/IDCBIS.svg',
    description: 'Página principal del IDCBIS',
  },
  {
    title: 'Quiénes Somos',
    slug: 'quienes-somos',
    icon: '/img/Iconos/IDCBIS.svg',
    description: 'Historia, misión y equipo del instituto',
  },
  {
    title: 'Servicios',
    slug: 'servicios',
    icon: '/img/Iconos/compromiso social.svg',
    description: 'Bancos de sangre, tejidos, OmiMed y servicios institucionales',
    children: [
      {
        title: 'Donaciones',
        slug: 'donaciones',
        icon: '/img/Iconos/compromiso social.svg',
        description: 'Donación de sangre y de tejidos',
        children: [
          { title: 'Banco de sangre', slug: 'banco-de-sangre', icon: '/img/Iconos/banco de sangre.svg' },
        ],
      },
      { title: 'Banco Distrital de Sangre', slug: 'servicios/banco-de-sangre', icon: '/img/Iconos/banco de sangre.svg' },
      { title: 'Banco Distrital de Tejidos', slug: 'banco-distrital-de-tejidos', icon: '🧬' },
      { title: 'Terapias Avanzadas', slug: 'unidad-de-terapias-avanzadas', icon: '🔬' },
      { title: 'OmiMed', slug: 'omimed', icon: '🧬' },
      { title: 'Registro Nacional de Donantes de Células Progenitoras Hematopoyéticas - Darcelulas', slug: 'darcelulas', icon: '🧫' },
      { title: 'Servicios Institucionales', slug: 'servicios-institucionales', icon: '🏥' },
    ],
  },
  {
    title: 'Investigación y Formación',
    slug: 'investigacion',
    icon: '🔬',
    description: 'Ciencia, innovación, formación y alianzas',
    children: [
      { title: 'IDCBIS como actor CTeI', slug: 'idcbis-como-actor-ctei' },
      { title: 'Grupo de Investigación en Medicina Transfusional, Tisular y Celular (GIMTTyC)', slug: 'gimttyc' },
      {
        title: 'Líneas de investigación',
        slug: 'lineas-de-investigacion',
        children: [
          { title: 'Innovación biofarmacéutica', slug: 'innovacion-biofarmaceutica' },
          { title: 'Innovación en tejidos humanos', slug: 'innovacion-en-tejidos-humanos' },
          { title: 'Investigación clínica y asuntos regulatorios', slug: 'investigacion-clinica-asuntos-regulatorios' },
        ],
      },
      { title: 'Formación y entrenamiento', slug: 'formacion-y-entrenamiento' },
      { title: 'Consultorías', slug: 'consultorias' },
      { title: 'Alianzas y transferencia tecnológica', slug: 'alianzas-y-transferencia-tecnologica' },
      { title: 'Investigación Científica', slug: 'investigacion-cientifica' },
      {
        title: 'Unidad de Terapias Avanzadas',
        slug: 'investigacion-terapias-avanzadas',
        children: [
          {
            title: 'Neurociencias',
            slug: 'investigacion-neurociencias',
            children: [
              { title: 'Trauma raquimedular', slug: 'investigacion-neurociencias-trauma-raquimedular' },
              { title: 'Cannabis terapéutico', slug: 'investigacion-neurociencias-cannabis-terapeutico' },
              { title: 'Biomarcadores en Alzheimer', slug: 'investigacion-neurociencias-biomarcadores-alzheimer' },
              { title: 'Progenitores neurales', slug: 'investigacion-neurociencias-progenitores-neurales' },
              { title: 'Bioensambles en Parkinson', slug: 'investigacion-neurociencias-bioensambles-parkinson' },
              { title: 'Isquemia cerebral', slug: 'investigacion-neurociencias-isquemia-cerebral' },
              { title: 'Injerto nervioso acelular', slug: 'investigacion-neurociencias-injerto-nervioso-acelular' },
            ],
          },
          {
            title: 'Ingeniería tisular',
            slug: 'investigacion-ingenieria-tisular',
            children: [
              {
                title: 'Hueso',
                slug: 'investigacion-ingenieria-tisular-hueso',
                children: [
                  { title: '3D QUYNE', slug: 'investigacion-ingenieria-tisular-3d-quyne' },
                ],
              },
              {
                title: 'Piel',
                slug: 'investigacion-ingenieria-tisular-piel',
                children: [
                  { title: 'MatriAcel', slug: 'investigacion-ingenieria-tisular-matriacel' },
                  { title: 'PCEM-TGPiel', slug: 'investigacion-ingenieria-tisular-pcem-tgpiel' },
                  { title: 'Fibroglic', slug: 'investigacion-ingenieria-tisular-fibroglic' },
                  { title: 'Hyalovite', slug: 'investigacion-ingenieria-tisular-hyalovite' },
                ],
              },
              {
                title: 'Cartílago',
                slug: 'investigacion-ingenieria-tisular-cartilago',
                children: [
                  { title: 'Dispositivos osteocondrales', slug: 'investigacion-ingenieria-tisular-dispositivos-osteocondrales' },
                  { title: 'PCL con hidrogel de PVA/LP', slug: 'investigacion-ingenieria-tisular-pcl-pva' },
                ],
              },
              {
                title: 'Otras líneas de investigación',
                slug: 'investigacion-ingenieria-tisular-otras',
                children: [
                  { title: 'Vesículas extracelulares', slug: 'investigacion-ingenieria-tisular-vesiculas-extracelulares' },
                  { title: 'Progenitores hematopoyéticos', slug: 'investigacion-ingenieria-tisular-progenitores-hematopoyeticos' },
                  { title: 'Tejido vascular', slug: 'investigacion-ingenieria-tisular-tejido-vascular' },
                ],
              },
            ],
          },
          { title: 'Innovación y producción', slug: 'investigacion-innovacion-produccion' },
          {
            title: 'Inmunoterapia',
            slug: 'investigacion-inmunoterapia',
            children: [
              { title: 'TIL en melanoma', slug: 'investigacion-inmunoterapia-til-melanoma' },
              { title: 'TCR-T y VPH', slug: 'investigacion-inmunoterapia-tcr-vph' },
              { title: 'Mama triple negativo', slug: 'investigacion-inmunoterapia-mama-triple-negativo' },
            ],
          },
        ],
      },
      { title: 'Banco de Sangre de Cordón Umbilical', slug: 'banco-publico-sangre-cordon-umbilical', icon: '👶' },
      { title: 'Investigación en Células Progenitoras Hematopoyéticas', slug: 'investigacion-celulas-progenitoras-hematopoyeticas' },
      { title: 'Investigación en medicina transfusional e inmunohematología avanzada', slug: 'investigacion-medicina-transfusional' },
      { title: 'Publicaciones Científicas', slug: 'publicaciones-cientificas' },
    ],
  },
  {
    title: 'Transparencia',
    slug: 'transparencia',
    icon: '/img/Iconos/transparencia.svg',
    description: 'Información pública, normativa y datos abiertos',
    children: [
      { title: 'Información de la entidad', slug: 'informacion-de-la-entidad' },
      { title: 'Normativa', slug: 'normativa' },
      { title: 'Contratación', slug: 'contratacion' },
      { title: 'Planeación, presupuesto e informes', slug: 'planeacion-presupuesto-e-informes' },
      { title: 'Trámites', slug: 'tramites' },
      { title: 'Participa', slug: 'participa' },
      { title: 'Datos Abiertos', slug: 'datos-abiertos' },
      { title: 'Información específica para grupos de interés', slug: 'informacion-grupos-de-interes' },
      { title: 'Obligación de reporte de información', slug: 'obligacion-reporte-informacion' },
      { title: 'Información tributaria en entidades territoriales locales', slug: 'informacion-tributaria-entidades-territoriales' },
      { title: 'Gestión de activos fijos y almacén', slug: 'gestion-de-activos-fijos-y-almacen' },
    ],
  },
];

/** Enlaces independientes agrupados para lectura rápida */
export const SITEMAP_QUICK_LINKS = [
  {
    group: 'Participación y atención',
    icon: '/img/Iconos/compromiso social.svg',
    items: [
      { title: 'Participa', slug: 'participa' },
      { title: 'Atención a Usuarios', slug: 'atencion-a-usuarios' },
      { title: 'Contáctenos', slug: 'contacto', icon: '/img/Iconos/correo.svg' },
    ],
  },
  {
    group: 'Transparencia y gestión',
    icon: '/img/Iconos/gestion.svg',
    items: [
      { title: 'Programa de Transparencia y Ética Pública', slug: 'programa-transparencia-etica-publica' },
      { title: 'Plan anticorrupción y atención al ciudadano', slug: 'plan-anticorrupcion' },
      { title: 'Estados financieros', slug: 'estados-financieros' },
      { title: 'Ejecución presupuestal', slug: 'ejecucion-presupuestal' },
      { title: 'Contratación bienes y servicios', slug: 'contratacion-bienes-servicios' },
      { title: 'Rendición de Cuentas', slug: 'rendicion-de-cuentas' },
    ],
  },
  {
    group: 'Comunidad y proveedores',
    icon: '📰',
    items: [
      { title: 'Trabaje con nosotros', slug: 'trabaje-con-nosotros' },
      { title: 'Apoyo financiero', slug: 'apoyo-financiero' },
      { title: 'Noticias', slug: 'noticias' },
      { title: 'Información a proveedores', slug: 'informacion-a-proveedores' },
    ],
  },
];

/**
 * Slugs con contenido diseñado y listo (no placeholder).
 * Actualizar al publicar nuevas páginas en el CMS.
 */
export const PUBLISHED_SITEMAP_SLUGS = new Set([
  // Principales
  'inicio',
  'mapa-del-sitio',
  'quienes-somos',
  'contacto',
  'noticias',
  'atencion-a-usuarios',
  'participa',
  // Servicios
  'donaciones',
  'banco-de-sangre',
  'servicios/banco-de-sangre',
  'banco-distrital-de-tejidos',
  'darcelulas',
  'unidad-de-terapias-avanzadas',
  'omimed',
  // Investigación
  'investigacion',
  'lineas-de-investigacion',
  'innovacion-biofarmaceutica',
  'innovacion-en-tejidos-humanos',
  'investigacion-clinica-asuntos-regulatorios',
  'banco-publico-sangre-cordon-umbilical',
  'investigacion-terapias-avanzadas',
  'investigacion-neurociencias',
  'investigacion-neurociencias-trauma-raquimedular',
  'investigacion-neurociencias-cannabis-terapeutico',
  'investigacion-neurociencias-biomarcadores-alzheimer',
  'investigacion-neurociencias-progenitores-neurales',
  'investigacion-neurociencias-bioensambles-parkinson',
  'investigacion-neurociencias-isquemia-cerebral',
  'investigacion-neurociencias-injerto-nervioso-acelular',
  'investigacion-ingenieria-tisular',
  'investigacion-ingenieria-tisular-hueso',
  'investigacion-ingenieria-tisular-piel',
  'investigacion-ingenieria-tisular-cartilago',
  'investigacion-ingenieria-tisular-otras',
  'investigacion-ingenieria-tisular-3d-quyne',
  'investigacion-ingenieria-tisular-matriacel',
  'investigacion-ingenieria-tisular-pcem-tgpiel',
  'investigacion-ingenieria-tisular-fibroglic',
  'investigacion-ingenieria-tisular-hyalovite',
  'investigacion-ingenieria-tisular-dispositivos-osteocondrales',
  'investigacion-ingenieria-tisular-pcl-pva',
  'investigacion-ingenieria-tisular-vesiculas-extracelulares',
  'investigacion-ingenieria-tisular-progenitores-hematopoyeticos',
  'investigacion-ingenieria-tisular-tejido-vascular',
  'investigacion-innovacion-produccion',
  'investigacion-inmunoterapia',
  'investigacion-inmunoterapia-til-melanoma',
  'investigacion-inmunoterapia-tcr-vph',
  'investigacion-inmunoterapia-mama-triple-negativo',
  'investigacion-celulas-progenitoras-hematopoyeticas',
  'investigacion-medicina-transfusional',
  // Transparencia y gestión
  'transparencia',
  'informacion-de-la-entidad',
  'normativa',
  'contratacion',
  'planeacion-presupuesto-e-informes',
  'tramites',
  'datos-abiertos',
  'informacion-grupos-de-interes',
  'obligacion-reporte-informacion',
  'informacion-tributaria-entidades-territoriales',
  'gestion-de-activos-fijos-y-almacen',
  'programa-transparencia-etica-publica',
  'plan-anticorrupcion',
  'estados-financieros',
  'ejecucion-presupuestal',
  'contratacion-bienes-servicios',
  'rendicion-de-cuentas',
]);

export function sitemapItemUrl(slug) {
  if (!slug || slug === 'inicio') return '/';
  return `/${slug}`;
}

export function isSitemapPublished(slug) {
  return PUBLISHED_SITEMAP_SLUGS.has(slug);
}

export function flattenSitemap(items = SITE_SITEMAP) {
  const flat = [];

  const walk = (list) => {
    list.forEach((item) => {
      flat.push(item);
      if (item.children?.length) walk(item.children);
    });
  };

  walk(items);
  SITEMAP_QUICK_LINKS.forEach((g) => g.items.forEach((item) => flat.push(item)));

  return flat;
}

export function countSitemapPages() {
  return flattenSitemap().length;
}

export function countPublishedPages() {
  return flattenSitemap().filter((item) => isSitemapPublished(item.slug)).length;
}

export function findSitemapItemBySlug(slug, items = SITE_SITEMAP) {
  for (const item of items) {
    if (item.slug === slug) return item;
    if (item.children?.length) {
      const found = findSitemapItemBySlug(slug, item.children);
      if (found) return found;
    }
  }

  for (const group of SITEMAP_QUICK_LINKS) {
    const found = group.items.find((item) => item.slug === slug);
    if (found) return found;
  }

  return null;
}

/**
 * Devuelve la cadena de ancestros + ítem actual para un slug.
 * Recorre el árbol principal y, si no hay match, los enlaces rápidos.
 */
export function findSitemapPath(slug, items = SITE_SITEMAP) {
  if (!slug || slug === 'inicio') {
    return [];
  }

  const matches = [];

  const walk = (list, ancestors) => {
    for (const item of list) {
      const path = [...ancestors, item];
      if (item.slug === slug) {
        matches.push(path);
      }
      if (item.children?.length) {
        walk(item.children, path);
      }
    }
  };

  walk(items, []);

  if (!matches.length) {
    for (const group of SITEMAP_QUICK_LINKS) {
      const found = group.items.find((item) => item.slug === slug);
      if (found) {
        return [found];
      }
    }
    return [];
  }

  matches.sort((a, b) => {
    const publishedA = a.slice(0, -1).filter((item) => isSitemapPublished(item.slug)).length;
    const publishedB = b.slice(0, -1).filter((item) => isSitemapPublished(item.slug)).length;
    return publishedB - publishedA;
  });

  return matches[0];
}

export function normalizeSearchText(value) {
  return (value || '')
    .toLowerCase()
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '');
}

export function itemMatchesQuery(item, query) {
  if (!query) return true;
  const haystack = normalizeSearchText(
    [item.title, item.description, item.slug].filter(Boolean).join(' '),
  );
  return haystack.includes(normalizeSearchText(query));
}

/** Directorio unificado: secciones principales + grupos complementarios. */
export function getSitemapDirectory() {
  return [
    ...SITE_SITEMAP,
    ...SITEMAP_QUICK_LINKS.map((group) => ({
      title: group.group,
      slug: '',
      icon: group.icon,
      isGroup: true,
      children: group.items,
    })),
  ];
}

export function filterSitemapTree(query) {
  const directory = getSitemapDirectory();
  const q = normalizeSearchText(query.trim());
  if (!q) return { sections: directory, quickLinks: [] };

  const sections = directory.map((section) => {
    const children = (section.children || []).filter((child) => itemMatchesQuery(child, q));
    const sectionMatch = itemMatchesQuery(section, q);
    if (sectionMatch || children.length) {
      return { ...section, children: sectionMatch ? (section.children || []) : children };
    }
    return null;
  }).filter(Boolean);

  return { sections, quickLinks: [] };
}
