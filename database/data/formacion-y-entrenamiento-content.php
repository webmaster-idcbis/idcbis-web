<?php

/**
 * /formacion-y-entrenamiento
 * Contenido de la especificación de Gestión de la Investigación, apartado Formación.
 * Las fotografías quedan reservadas: se usa el mismo espacio visual en cada bloque.
 */

$imagen = '/img/formacion/espacio.svg?v=2';
$correo = 'mailto:gestiondelainvestigacion@idcbis.org.co';
$pagos = 'https://micrositios.avalpaycenter.com/idcbis-ma';

$escenario = static function (string $id, string $title) use ($imagen): array {
    return [
        'id' => $id,
        'label' => $title,
        'description' => 'Espacio reservado para la descripción completa, los perfiles admitidos y la duración sugerida.',
        'image' => $imagen,
        'imageAlt' => 'Espacio reservado para la fotografía de '.$title.'.',
        'icon' => '🔬',
    ];
};

return [
    [
        'id' => 'for_hero',
        'type' => 'hero',
        'color' => '#ffffff',
        'title' => 'Formación y Entrenamiento Científico',
        'content' => '',
        'subtitle' => 'Ponemos a disposición de instituciones de educación superior, residentes médicos e investigadores nacionales e internacionales 9 escenarios especializados de aprendizaje teórico-práctico en medicina transfusional, bancos biológicos, ingeniería tisular, genómica y terapias avanzadas.',
        'buttonText' => 'Solicitar pasantía o estancia',
        'buttonUrl' => $correo,
        'fullBleed' => true,
        'minHeight' => '320px',
        'padding' => '4.5rem 1.5rem 3.5rem',
        'textAlign' => 'center',
        'blockLabel' => 'Encabezado',
        'borderRadius' => '1px',
        'backgroundColor' => 'linear-gradient(135deg, #0b4f6c 0%, #005674 55%, #008996 100%)',
        'backgroundImage' => '',
    ],
    [
        'id' => 'for_modalidades',
        'type' => 'idcbis-links',
        'color' => '#0B4F6C',
        'links' => [
            [
                'id' => 'for_mod_1',
                'url' => $correo,
                'icon' => '🎓',
                'label' => 'Prácticas y Rotaciones Clínicas (Docencia-Servicio)',
                'description' => 'Para estudiantes de pregrado y residentes médicos de IES con convenio Docencia-Servicio vigente.',
            ],
            [
                'id' => 'for_mod_2',
                'url' => $correo,
                'icon' => '🔬',
                'label' => 'Pasantías Nacionales e Internacionales',
                'description' => 'Entrenamiento intensivo en técnicas especializadas de laboratorio y biotecnología en salud.',
            ],
            [
                'id' => 'for_mod_3',
                'url' => $correo,
                'icon' => '📘',
                'label' => 'Estancias de Investigación y Posdoctorales',
                'description' => 'Desarrollo de tesis de maestría, doctorado o proyectos conjuntos junto a investigadores del grupo GIMTTyC.',
            ],
        ],
        'fullBleed' => true,
        'blockLabel' => 'Modalidades académicas',
        'cardBorder' => '1px solid rgba(11, 79, 108, 0.14)',
        'sectionTitle' => 'Modalidades',
        'cardTextColor' => '#1a1a1a',
        'cardBackground' => '#ffffff',
        'cardTitleColor' => '#0B4F6C',
        'highlightColor' => '#008996',
        'backgroundColor' => '#ffffff',
        'sectionSubtitle' => 'Tres modalidades académicas para instituciones de educación superior, residentes e investigadores.',
        'cardBorderRadius' => '20px',
        'sectionHighlight' => 'académicas',
    ],
    [
        'id' => 'for_escenarios',
        'type' => 'idcbis-links',
        'layout' => 'media',
        'fullBleed' => true,
        'blockLabel' => 'Escenarios especializados',
        'sectionTitle' => 'Catálogo de',
        'sectionHighlight' => '9 escenarios',
        'sectionSubtitle' => 'Escenarios especializados de aprendizaje teórico-práctico. Cada tarjeta reserva el espacio de la fotografía y el detalle del escenario.',
        'color' => '#0B4F6C',
        'cardTextColor' => '#1a1a1a',
        'cardBackground' => '#ffffff',
        'cardTitleColor' => '#0B4F6C',
        'highlightColor' => '#008996',
        'backgroundColor' => '#f8f9fa',
        'cardBorder' => '1px solid rgba(11, 79, 108, 0.14)',
        'cardBorderRadius' => '20px',
        'links' => [
            $escenario('for_esc_1', 'Banco Distrital de Sangre y Aféresis'),
            $escenario('for_esc_2', 'Laboratorio de Inmunohematología Avanzada'),
            $escenario('for_esc_3', 'Banco Distrital de Tejidos Humanos'),
            $escenario('for_esc_4', 'Banco Público de Sangre de Cordón Umbilical'),
            $escenario('for_esc_5', 'Laboratorio de Inmunogenética y Tipificación HLA'),
            $escenario('for_esc_6', 'Unidad de Terapias Avanzadas (GMP)'),
            $escenario('for_esc_7', 'Unidad de Ingeniería Tisular y Medicina Regenerativa'),
            $escenario('for_esc_8', 'Plataforma de Ciencias Ómicas y Bioinformática'),
            $escenario('for_esc_9', 'Gestión Científica, Innovación y Apropiación Social'),
        ],
    ],
    [
        'id' => 'for_innovatour',
        'type' => 'idcbis-about',
        'fullBleed' => true,
        'blockLabel' => 'Programa InnovaTour IDCBIS',
        'title' => 'Programa InnovaTour IDCBIS',
        'content' => 'Recorridos académicos guiados por las plataformas científicas del Instituto.',
        'contentSize' => '1.125rem',
        'image' => $imagen,
        'imageAlt' => 'Espacio reservado para la fotografía institucional del programa InnovaTour IDCBIS.',
        'buttonText' => 'Solicitar visita InnovaTour',
        'buttonUrl' => $correo,
    ],
    [
        'id' => 'for_pagos',
        'type' => 'idcbis-about',
        'fullBleed' => true,
        'blockLabel' => 'Pagos en línea · Formación',
        'title' => 'Pagos en Línea · Formación',
        'content' => 'Espacio reservado para la imagen oficial de Pagos en Línea IDCBIS. El botón abre el micrositio oficial de pagos.',
        'contentSize' => '1.125rem',
        'image' => $imagen,
        'imageAlt' => 'Espacio reservado para la imagen oficial de Pagos en Línea IDCBIS.',
        'buttonText' => 'Ir a Pagos en Línea',
        'buttonUrl' => $pagos,
    ],
    [
        'id' => 'for_contacto',
        'type' => 'cta-banner',
        'title' => 'Pasantías, prácticas y estancias',
        'subtitle' => 'Este canal está dirigido a personas interesadas en pasantías, prácticas formativas o estancias de investigación. Escríbanos a gestiondelainvestigacion@idcbis.org.co. Cra. 32 # 12 - 81 · Bogotá D.C., Colombia.',
        'buttons' => [
            [
                'id' => 'for_cta_mail',
                'url' => $correo,
                'label' => 'Solicitar pasantía o estancia',
                'variant' => 'primary',
            ],
            [
                'id' => 'for_cta_innova',
                'url' => $correo,
                'label' => 'Solicitar visita InnovaTour',
                'variant' => 'outline',
            ],
        ],
        'fullBleed' => true,
        'blockLabel' => 'Canales de atención · Formación',
        'backgroundColor' => 'linear-gradient(135deg, #005674 0%, #008996 100%)',
    ],
];
