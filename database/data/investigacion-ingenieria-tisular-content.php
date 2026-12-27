<?php

require_once __DIR__.'/investigacion-ingenieria-tisular-bloques.php';
require_once __DIR__.'/investigacion-linea-bloques.php';

/**
 * /investigacion-ingenieria-tisular
 * Línea UIT con el orden común: información general, integrantes, proyectos, publicaciones y tesis.
 */

$imagen = ingenieriaTisularImagen();

return investigacionLineaPagina([
    'prefix' => 'it',
    'title' => 'Ingeniería de tejidos',
    'heroDescription' => 'Unidad de Ingeniería Tisular. Biomateriales y estructuras para reparar hueso, piel, cartílago y otros tejidos.',
    'image' => $imagen,
    'infoImage' => $imagen,
    'infoImageAlt' => 'Espacio reservado para la fotografía de la Unidad de Ingeniería Tisular.',
    'plainImage' => true,
    'infoContent' => "La Unidad de Ingeniería Tisular (UIT) del IDCBIS desarrolla biomateriales y estructuras para reparar hueso, piel, cartílago y otros tejidos.\n\nEl trabajo combina impresión tridimensional, electrohilado, matrices biológicas y evaluación experimental, con el propósito de llevar estos desarrollos hacia aplicaciones en salud.\n\nDesde esta página se recorre la información general de la unidad, sus integrantes, los proyectos, las publicaciones y las tesis.",
    'membersId' => 'it_equipo',
    'membersSubtitle' => 'Equipo multidisciplinar que integra diversas áreas del conocimiento para impulsar la investigación y el desarrollo en ingeniería de tejidos.',
    'members' => [
        [
            'id' => 'it_m1',
            'name' => 'Ingrid Silva',
            'role' => 'Líder en investigación de ingeniería de tejidos',
            'credentials' => 'Bacterióloga. MSc. Ph.D.',
            'email' => 'izsilva@idcbis.org.co',
            'image' => '',
            'photoSlug' => '',
        ],
        [
            'id' => 'it_m2',
            'name' => 'Adriana Lorena Lara Bertrand',
            'role' => 'Investigadora',
            'credentials' => 'Diseñadora industrial. Esp. MSc.',
            'email' => 'alara@idcbis.org.co',
            'image' => '',
            'photoSlug' => '',
        ],
        [
            'id' => 'it_m3',
            'name' => 'Leonardo Prieto',
            'role' => 'Investigador',
            'credentials' => 'Ingeniero químico, M. Eng.',
            'email' => 'lprieto@idcbis.org.co',
            'image' => '',
            'photoSlug' => '',
        ],
        [
            'id' => 'it_m4',
            'name' => 'Víctor M. Duarte',
            'role' => 'Investigador',
            'credentials' => 'Microbiólogo industrial, MSc.',
            'email' => '',
            'image' => '',
            'photoSlug' => '',
        ],
        [
            'id' => 'it_m5',
            'name' => 'Andrea Lizarazo',
            'role' => 'Investigadora',
            'credentials' => 'Química, MSc.',
            'email' => 'alizarazo@idcbis.org.co',
            'image' => '',
            'photoSlug' => '',
        ],
        [
            'id' => 'it_m6',
            'name' => 'William Cárdenas',
            'role' => 'Investigador',
            'credentials' => 'Químico, M. Eng.',
            'email' => 'wcardenas@idcbis.org.co',
            'image' => '',
            'photoSlug' => '',
        ],
        [
            'id' => 'it_m7',
            'name' => 'Laura Paipa Zambrano',
            'role' => 'Investigadora',
            'credentials' => 'Ingeniera industrial',
            'email' => 'lipaipa@idcbis.org.co',
            'image' => '',
            'photoSlug' => '',
        ],
    ],
    'projectsId' => 'it_lineas',
    'projectsSubtitle' => 'Elija un proyecto de la unidad. En pantalla grande se ven cuatro tarjetas.',
    'projects' => [
        [
            'id' => 'it_hueso',
            'kicker' => 'Proyecto',
            'title' => 'Hueso',
            'description' => 'Desarrollo y evaluación de biomateriales y estructuras tridimensionales para aplicaciones en reparación de defectos óseos.',
            'linkText' => 'Abrir hueso',
            'url' => '/investigacion-ingenieria-tisular-hueso',
            'image' => $imagen,
            'accent' => '#003C5F',
        ],
        [
            'id' => 'it_piel',
            'kicker' => 'Proyecto',
            'title' => 'Piel',
            'description' => 'Investigación y desarrollo de sustitutos cutáneos mediante diferentes biomateriales y estrategias de fabricación para el tratamiento de lesiones de la piel.',
            'linkText' => 'Abrir piel',
            'url' => '/investigacion-ingenieria-tisular-piel',
            'image' => $imagen,
            'accent' => '#005674',
        ],
        [
            'id' => 'it_cartilago',
            'kicker' => 'Proyecto',
            'title' => 'Cartílago',
            'description' => 'Desarrollo de alternativas para la reparación de tejidos cartilaginosos y osteocondrales mediante el uso de biomateriales y diversas técnicas de fabricación.',
            'linkText' => 'Abrir cartílago',
            'url' => '/investigacion-ingenieria-tisular-cartilago',
            'image' => $imagen,
            'accent' => '#0B4F6C',
        ],
        [
            'id' => 'it_otras',
            'kicker' => 'Proyecto',
            'title' => 'Otras líneas de investigación',
            'description' => 'Exploramos nuevas líneas de investigación orientadas al desarrollo de biomateriales, matrices biológicas y soluciones innovadoras para diversas aplicaciones biomédicas y cosméticas.',
            'linkText' => 'Abrir otras líneas',
            'url' => '/investigacion-ingenieria-tisular-otras',
            'image' => $imagen,
            'accent' => '#008996',
        ],
    ],
    'publicationsId' => 'it_reconocimientos',
    'publicationsSubtitle' => 'Reconocimientos de la unidad. El año se muestra cuando el documento lo indica.',
    'publications' => [
        [
            'id' => 'it_r1',
            'title' => 'Premio ANDI',
            'description' => 'Invenciones que transforman la salud en dispositivos médicos. 2026.',
        ],
        [
            'id' => 'it_r2',
            'title' => '2600 Campus',
            'description' => 'Reconocimiento 2025.',
        ],
        [
            'id' => 'it_r3',
            'title' => 'Crearlo no es suficiente',
            'description' => 'Reconocimiento 2022.',
        ],
        [
            'id' => 'it_r4',
            'title' => 'Negocios verdes',
            'description' => 'Reconocimiento de la unidad.',
        ],
        [
            'id' => 'it_r5',
            'title' => 'Sácale jugo a tu patente',
            'description' => 'Reconocimiento de la unidad.',
        ],
        [
            'id' => 'it_r6',
            'title' => 'Mención de honor en el SID 13',
            'description' => 'México, 2021.',
        ],
    ],
    'ctaButtons' => [
        [
            'id' => 'it_cta_lineas',
            'url' => '/lineas-de-investigacion',
            'icon' => '←',
            'label' => 'Volver a las líneas',
            'variant' => 'primary',
        ],
        [
            'id' => 'it_cta_back',
            'url' => '/investigacion-terapias-avanzadas',
            'icon' => '←',
            'label' => 'Volver a la unidad',
            'variant' => 'outline',
        ],
    ],
]);
