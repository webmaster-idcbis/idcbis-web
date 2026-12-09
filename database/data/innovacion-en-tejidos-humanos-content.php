<?php

/**
 * /innovacion-en-tejidos-humanos
 * Presentación de la línea. El detalle de proyectos se completará después.
 */

return [
    [
        'id' => 'ith_hero',
        'type' => 'hero',
        'color' => '#ffffff',
        'title' => 'Innovación en tejidos humanos',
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
        'id' => 'ith_intro',
        'gap' => '16px',
        'type' => 'container',
        'border' => 'none',
        'display' => 'flex',
        'padding' => '4.5rem 2rem',
        'children' => [
            [
                'id' => 'ith_h',
                'type' => 'heading',
                'level' => 'h2',
                'content' => 'Tejidos humanos para uso terapéutico',
                'variant' => 'section',
            ],
            [
                'id' => 'ith_p',
                'type' => 'text',
                'color' => '#334155',
                'content' => 'Esta línea trabaja en los procesos para seleccionar, preservar y disponer tejidos humanos destinados a trasplantes e implantes. El detalle de los proyectos se publicará en esta página.',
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
