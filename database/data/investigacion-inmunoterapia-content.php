<?php

require_once __DIR__.'/investigacion-linea-bloques.php';

/**
 * /investigacion-inmunoterapia
 * Misma estructura de las líneas de investigación.
 * Cada proyecto de cáncer abre su propia página.
 */

$imagen = '/img/inmunoterapia/espacio-hero.svg';

return investigacionLineaPagina([
    'prefix' => 'inm',
    'title' => 'Inmunoterapias avanzadas',
    'heroDescription' => 'Unidad de Terapias Avanzadas. Inmunoterapia antiviral, inmunoterapia del cáncer y modelos preclínicos.',
    'image' => $imagen,
    'infoImage' => '/img/inmunoterapia/espacio.svg',
    'infoImageAlt' => 'Espacio reservado para la imagen del Grupo de Investigación en Inmunoterapias.',
    'plainImage' => true,
    'infoContent' => "El Grupo de Investigación en Inmunoterapias de la Unidad de Terapias Avanzadas (UTA) del IDCBIS es una plataforma científica concebida para el desarrollo traslacional de terapias biotecnológicas de última generación. A través de sus tres divisiones —Inmunoterapia Antiviral, Inmunoterapia del Cáncer y Modelos Preclínicos— el grupo articula la investigación básica con la aplicabilidad en modelos murinos como base para el desarrollo de ensayos clínicos con pacientes.\n\nNuestro trabajo científico abarca el diseño, ingeniería y expansión de linfocitos (TIL, TCR-T y células T específicas) para combatir infecciones virales refractarias y tumores sólidos complejos, su validación en el laboratorio y traslación a modelos estandarizados.\n\nEl objetivo es generar la evidencia funcional, de seguridad preclínica y los bioprocesos escalables necesarios para llevar estas terapias de avanzada (ATMP) desde el laboratorio hacia la producción bajo Buenas Prácticas de Manufactura (BPM) y su aplicación en seres humanos.",
    'projectsId' => 'inm_proyectos',
    'projectsSubtitle' => 'Elija un proyecto para abrir su ficha.',
    'projects' => [
        [
            'id' => 'inm_card_til',
            'kicker' => 'Proyecto',
            'title' => 'TIL en melanoma',
            'description' => 'Linfocitos infiltrantes de tumor para melanoma avanzado.',
            'linkText' => 'Abrir proyecto',
            'url' => '/investigacion-inmunoterapia-til-melanoma',
            'image' => '/img/inmunoterapia/espacio.svg',
            'accent' => '#003C5F',
        ],
        [
            'id' => 'inm_card_tcr',
            'kicker' => 'Proyecto',
            'title' => 'TCR-T y VPH',
            'description' => 'Receptor de célula T modificado para cáncer asociado al virus del papiloma humano.',
            'linkText' => 'Abrir proyecto',
            'url' => '/investigacion-inmunoterapia-tcr-vph',
            'image' => '/img/inmunoterapia/espacio.svg',
            'accent' => '#005674',
        ],
        [
            'id' => 'inm_card_cmtn',
            'kicker' => 'Proyecto',
            'title' => 'Mama triple negativo',
            'description' => 'Caracterización de linfocitos T para una inmunoterapia personalizada.',
            'linkText' => 'Abrir proyecto',
            'url' => '/investigacion-inmunoterapia-mama-triple-negativo',
            'image' => '/img/inmunoterapia/espacio.svg',
            'accent' => '#0B4F6C',
        ],
    ],
    'ctaButtons' => [
        [
            'id' => 'inm_cta_lineas',
            'url' => '/lineas-de-investigacion',
            'icon' => '←',
            'label' => 'Volver a las líneas',
            'variant' => 'primary',
        ],
        [
            'id' => 'inm_cta_back',
            'url' => '/investigacion-terapias-avanzadas',
            'icon' => '←',
            'label' => 'Volver a la unidad',
            'variant' => 'outline',
        ],
    ],
]);
