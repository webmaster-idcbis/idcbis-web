<?php

/**
 * /investigacion-clinica-asuntos-regulatorios
 * Presentación de la línea. El detalle de proyectos se completará después.
 */

return [
    [
        'id' => 'icr_hero',
        'type' => 'hero',
        'color' => '#ffffff',
        'title' => 'Investigación clínica y asuntos regulatorios',
        'content' => '',
        'subtitle' => 'Línea de investigación del IDCBIS',
        'fullBleed' => true,
        'minHeight' => '280px',
        'padding' => '4.5rem 1.5rem 3.5rem',
        'textAlign' => 'center',
        'blockLabel' => 'Encabezado',
        'borderRadius' => '1px',
        'backgroundColor' => 'linear-gradient(135deg, #0b4f6c 0%, #005674 55%, #008996 100%)',
        'backgroundImage' => '',
    ],
    [
        'id' => 'icr_intro',
        'gap' => '16px',
        'type' => 'container',
        'border' => 'none',
        'display' => 'flex',
        'padding' => '4.5rem 2rem',
        'children' => [
            [
                'id' => 'icr_h',
                'type' => 'heading',
                'level' => 'h2',
                'content' => 'Del laboratorio al estudio clínico',
                'variant' => 'section',
            ],
            [
                'id' => 'icr_p',
                'type' => 'text',
                'color' => '#334155',
                'content' => 'Esta línea articula los estudios clínicos y los requisitos regulatorios para que los desarrollos del instituto puedan avanzar hacia su uso en pacientes. El detalle de los proyectos se publicará en esta página.',
                'fontSize' => '1.125rem',
                'textAlign' => 'center',
            ],
        ],
        'maxWidth' => '900px',
        'fullBleed' => true,
        'sectionBoxed' => true,
        'flexDirection' => 'column',
        'backgroundColor' => '#ffffff',
    ],
];
