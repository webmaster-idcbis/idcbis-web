<?php

/**
 * /lineas-de-investigacion
 * Tarjetas con el mismo bloque del inicio (Nuestros servicios).
 * Cada línea abre su página.
 */

return [
    [
        'id' => 'lin_hero',
        'type' => 'hero',
        'color' => '#ffffff',
        'title' => 'Líneas de investigación',
        'content' => '',
        'subtitle' => 'Siete líneas del IDCBIS en ingeniería de tejidos, biofarmacéutica, inmunoterapia, cordón umbilical, neurociencias y regulación.',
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
        'id' => 'lin_lineas',
        'type' => 'idcbis-services',
        'cards' => [
            [
                'id' => 'lin_uit',
                'tag' => '#UIT',
                'url' => '/investigacion-ingenieria-tisular',
                'image' => '/img/Servicios%20Home/BT-1200x800.png',
                'imageAlt' => 'Fragmento de tejido humano sostenido con pinzas.',
                'title' => 'UIT',
                'description' => 'Unidad de Ingeniería Tisular. Desarrolla biomateriales y estructuras para reparar hueso, piel, cartílago y otros tejidos.',
            ],
            [
                'id' => 'lin_biofarma',
                'tag' => '#BIOFARMA',
                'url' => '/innovacion-biofarmaceutica',
                'image' => '/img/Servicios%20Home/TE-AV-1200x800.png',
                'imageAlt' => 'Objetivos de un microscopio de laboratorio.',
                'title' => 'Innovación biofarmacéutica',
                'description' => 'Desarrollo de productos biofarmacéuticos y biodispositivos con aplicación en salud.',
            ],
            [
                'id' => 'lin_inmuno',
                'tag' => '#INMUNOTERAPIA',
                'url' => '/investigacion-inmunoterapia',
                'image' => '/img/neurociencias/grupo.jpg',
                'imageAlt' => 'Muestra histológica vista al microscopio.',
                'title' => 'Inmunoterapias avanzadas',
                'description' => 'Inmunoterapia celular y génica, incluidas células CAR-T y modelos de enfermedad.',
            ],
            [
                'id' => 'lin_cordon',
                'tag' => '#CORDON',
                'url' => '/banco-publico-sangre-cordon-umbilical',
                'image' => '/img/Servicios%20Home/B-Cordon-1200x800.png',
                'imageAlt' => 'Profesional del banco de cordón umbilical retira unidades criopreservadas de un tanque de nitrógeno líquido.',
                'title' => 'Banco de sangre de cordón umbilical',
                'description' => 'Banqueo y trasplante de células progenitoras hematopoyéticas obtenidas de cordón umbilical.',
            ],
            [
                'id' => 'lin_neuro',
                'tag' => '#NEUROCIENCIAS',
                'url' => '/investigacion-neurociencias',
                'image' => '/img/neurociencias/hero.jpg',
                'imageAlt' => 'Neurona vista al microscopio.',
                'title' => 'Neurociencias',
                'description' => 'Enfermedades neurodegenerativas y el uso de terapia celular en el trauma raquimedular.',
            ],
            [
                'id' => 'lin_tejidos',
                'tag' => '#TEJIDOS',
                'url' => '/innovacion-en-tejidos-humanos',
                'image' => '/img/Servicios%20Home/BT-1200x800.png',
                'imageAlt' => 'Fragmento de tejido humano sostenido con pinzas.',
                'title' => 'Innovación en tejidos humanos',
                'description' => 'Procesos para seleccionar, preservar y disponer tejidos humanos destinados a trasplantes e implantes.',
            ],
            [
                'id' => 'lin_clinica',
                'tag' => '#CLINICA',
                'url' => '/investigacion-clinica-asuntos-regulatorios',
                'image' => '/img/Servicios%20Home/TE-AV-1200x800.png',
                'imageAlt' => 'Objetivos de un microscopio de laboratorio.',
                'title' => 'Investigación clínica y asuntos regulatorios',
                'description' => 'Estudios clínicos y requisitos regulatorios para que los desarrollos del instituto avancen hacia su uso en pacientes.',
            ],
        ],
        'color' => '#000000',
        'content' => '',
        'fontSize' => '16px',
        'fullBleed' => true,
        'blockLabel' => 'Líneas de investigación',
        'sectionTitle' => 'Nuestras',
        'sectionSubtitle' => 'Elija una línea para conocer su trabajo.',
        'sectionHighlight' => 'líneas',
    ],
];
